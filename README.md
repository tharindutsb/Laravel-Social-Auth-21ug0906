# Laravel Social Auth with Google - CCS4360 Assignment

## Overview

This project is a Laravel 12 web application demonstrating Google Social Authentication and integration with Google Calendar, Gmail, and Google Tasks APIs. Users can log in using their Google account and view:

- Latest calendar events  
- Recent emails (with snippets)  
- Google Tasks  

Pagination is implemented for all tables, allowing users to navigate easily through the data.

---
## Features

1. Google Login using Laravel Socialite  
2. Fetch Calendar Events (read-only)  
3. Fetch Gmail Messages (latest 50 emails with snippets)  
4. Fetch Google Tasks (read-only)  
5. Pagination for Calendar, Emails, and Tasks tables  
6. User creation and authentication in Laravel  

---

## Tech Stack

- PHP 8.3.x  
- Laravel 12.x  
- MySQL or SQLite (for simplicity in local setup)  
- Laravel Socialite  
- Google APIs Client for PHP  
- Blade templating for views  

---

## Installation

### 1. Clone the repository

git clone https://github.com/tharindutsb/Laravel-for-Social-Auth-21ug0906.git
cd Laravel-for-Social-Auth-21ug0906

### 2. Install dependencies

composer install
npm install
npm run dev

### 3. Set up environment variables

Copy `.env.example` to `.env` and configure:

APP_NAME=SocialAuth
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite

GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback

### 4. Generate application key

php artisan key:generate

### 5. Run migrations

php artisan migrate

### 6. Start Laravel server

php artisan serve

---

## Routes

| Route                   | Description                         |
| ----------------------- | ----------------------------------- |
| `/`                     | Home page                            |
| `/auth/google`          | Redirects to Google login            |
| `/auth/google/callback` | Google OAuth callback                |
| `/calendar`             | Display user Google Calendar events  |
| `/emails`               | Display user Gmail messages          |
| `/todos`                | Display user Google Tasks            |

---

## Usage

1. Visit `http://localhost:8000` in your browser.  
2. Click **Login with Google**.  
3. After login, you will be redirected to the **Calendar page**.  
4. Navigate to **Emails** and **Todos** pages using the navigation bar.  
5. Use pagination links to scroll through your events, emails, and tasks.  

---

## Lessons Learnt

- How to integrate Google OAuth 2.0 in Laravel using Socialite.  
- How to fetch data from Google APIs (Calendar, Gmail, Tasks) using Google Client for PHP.  
- Implementing pagination in Blade views for arrays.  
- Handling API tokens securely with sessions.  
- Structuring a Laravel project for authentication and third-party integrations.  
- Debugging common issues like InvalidStateException or missing snippets from Gmail API.  

---

## Author

- Name: T.S. Balasooriya.
- Index: 21UG0906  
- Module: CCS4360 Techniques in Social Media
