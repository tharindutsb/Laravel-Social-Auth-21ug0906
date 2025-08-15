<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Google_Client;
use Google_Service_Calendar;
use Google_Service_Gmail;
use Google_Service_Tasks;
use Illuminate\Pagination\LengthAwarePaginator;

class GoogleController extends Controller
{
    // Helper function to paginate arrays
    private function paginateArray($items, $perPage = 5)
    {
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $collection = collect($items);
        $currentPageItems = $collection->slice(($currentPage - 1) * $perPage, $perPage)->all();
        return new LengthAwarePaginator(
            $currentPageItems,
            count($collection),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    // 1️⃣ Redirect to Google for login
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->scopes([
                'openid',
                'email',
                'profile',
                'https://www.googleapis.com/auth/calendar.readonly',
                'https://www.googleapis.com/auth/gmail.readonly',
                'https://www.googleapis.com/auth/tasks.readonly'
            ])
            ->redirect();
    }

    // 2️⃣ Handle Google callback
    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        // Create or update user in DB
        $user = User::updateOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName(),
                'password' => bcrypt('password') // default placeholder
            ]
        );

        Auth::login($user); // Log them in
        session(['google_token' => $googleUser->token,'google_refresh_token' => $googleUser->refreshToken ?? null]);

        return redirect('/calendar'); // Go to calendar page after login
    }

    // 3️⃣ Fetch Calendar events
    public function showCalendar()
    {
        $token = session('google_token');
        if (!$token) {
            return redirect('/login')->with('error', 'Google token not found.');
        }

        $client = new Google_Client();
        $client->setAccessToken($token);

        // Automatically refresh if expired
        if ($client->isAccessTokenExpired() && session('google_refresh_token')) {
            $client->fetchAccessTokenWithRefreshToken(session('google_refresh_token'));
            session(['google_token' => $client->getAccessToken()]);
        }

        $service = new Google_Service_Calendar($client);
        $events = $service->events->listEvents('primary')->getItems();

        $eventsPaginated = $this->paginateArray($events, 10);
        return view('calendar', ['events' => $eventsPaginated]);
    }

    // 4️⃣ Fetch Gmail messages with snippets
    public function showEmails()
    {
        $token = session('google_token');
        if (!$token) {
            return redirect('/login')->with('error', 'Google token not found.');
        }

        $client = new Google_Client();
        $client->setAccessToken($token);

        $service = new Google_Service_Gmail($client);

        // Get the list of messages (IDs)
        $messagesList = $service->users_messages->listUsersMessages('me', ['maxResults' => 50])->getMessages();

        $messages = [];
        if ($messagesList) {
            foreach ($messagesList as $msg) {
                $fullMessage = $service->users_messages->get('me', $msg->getId(), ['format' => 'full']);
                $snippet = $fullMessage->getSnippet();
                $messages[] = (object)[
                    'id' => $msg->getId(),
                    'snippet' => $snippet
                ];
            }
        }

        $messagesPaginated = $this->paginateArray($messages, 5);

        return view('emails', ['messages' => $messagesPaginated]);
    }

    // 5️⃣ Fetch Google Tasks
    public function showTodos()
    {
        $token = session('google_token');
        if (!$token) {
            return redirect('/login')->with('error', 'Google token not found.');
        }

        $client = new Google_Client();
        $client->setAccessToken($token);

        $service = new Google_Service_Tasks($client);
        $tasksList = $service->tasks->listTasks('@default')->getItems();

        $tasksPaginated = $this->paginateArray($tasksList, 5);
        return view('todos', ['tasksList' => $tasksPaginated]);
    }
}
