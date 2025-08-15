<!DOCTYPE html>
<html>
<head>
    <title>Google Social Auth</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        header { background-color: #4285F4; color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center; }
        nav { background-color: #f2f2f2; padding: 10px; text-align: center; }
        nav a { margin: 0 15px; text-decoration: none; color: #333; font-weight: bold; }
        nav a:hover { color: #4285F4; }
        main { padding: 20px; }
        table { border-collapse: collapse; width: 80%; margin: auto; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .user-info { font-size: 14px; }
        .logout-button { background-color: #f44336; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px; }
        .logout-button:hover { background-color: #d32f2f; }
    </style>
</head>
<body>
    <header>
        <h1 style="color:white">Google Account Data</h1>
        @auth
        <div class="user-info">
            {{ Auth::user()->name }} ({{ Auth::user()->email }}) 
            <a href="{{ route('logout') }}">
                <button class="logout-button">Logout</button>
            </a>
        </div>
        @endauth
    </header>
    <nav>
    <a href="{{ url('/calendar') }}" @if(request()->is('calendar')) style="color:#4285F4;" @endif>Calendar</a>
    <a href="{{ url('/emails') }}" @if(request()->is('emails')) style="color:#4285F4;" @endif>Emails</a>
    <a href="{{ url('/todos') }}" @if(request()->is('todos')) style="color:#4285F4;" @endif>ToDos</a>
</nav>

    <main>
        @yield('content')
    </main>
</body>
<footer style="text-align:center; padding:10px; background:#f2f2f2; margin-top:20px;">
    CCS4360 – T.S. Balasooriya
</footer>
</html>
