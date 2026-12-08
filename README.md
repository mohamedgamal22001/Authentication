# Laravel Authentication Application

A Laravel 12 web application demonstrating account registration, sign-in, account verification, password recovery, social sign-in, profile updates, and session management.

## Features

- Register and sign in with email or phone number
- Verify an account by email or phone OTP
- Request a password reset and change a password
- Request a passwordless magic sign-in link by email
- Social sign-in through Google, GitHub, or Facebook using Laravel Socialite
- Edit a user profile and manage active sessions
- Assign users to roles through the application's role-management screens
- Store roles and permissions using the app's own Eloquent models and relationships

The role and permission relationships are implemented in application code. This project does not use Laravel Sanctum or Spatie's roles-and-permissions package.

## Tech stack

- Laravel 12
- PHP 8.2+
- MySQL or another Laravel-supported database
- Laravel Socialite

## Setup

```bash
git clone https://github.com/mohamedgamal22001/Authentication.git
cd Authentication
composer install
cp .env.example .env
php artisan key:generate
```

Configure the database and mail settings in `.env`, then run:

```bash
php artisan migrate
npm install
npm run build
php artisan serve
```

## Web application routes

This is a web application. The routes below are registered in `routes/web.php`; they are not API endpoints.

| Route | Purpose |
|---|---|
| `GET/POST /register` | Show and submit registration |
| `GET/POST /login` | Show and submit sign-in |
| `POST /logout` | Sign out |
| `GET/POST /forget-password` | Request a password reset |
| `POST /reset-password` | Submit a password reset |
| `GET /verify-account/{identifier}` | Show account verification page |
| `POST /verify-account` | Submit verification OTP |
| `GET /reset-password/{token}` | Show password reset page |
| `POST /reset-password` | Submit a new password |
| `GET/POST /magic-login` | Request a magic link |
| `GET /magic-login/{user}` | Handle a signed magic link |
| `GET /auth/{driver}/redirect` | Start supported social sign-in |
| `GET /auth/{driver}/callback` | Handle social sign-in callback |
| `GET /profile` | View profile (authenticated) |
| `PUT /profile` | Update profile (authenticated) |
| `POST /change-password` | Change password (authenticated) |
| `GET /roles` | View roles |
| `POST /roles` | Create a role |
| `PUT/PATCH /roles/{role}` | Update a role |
| `DELETE /roles/{role}` | Delete a role |
| `GET /users` | View users |
| `GET /users/{user}/change-role` | Assign roles to a user |

## Role data

The application defines `User`, `Role`, and `Permission` models with many-to-many relationships. The app includes role-management routes and user-role assignment. It does not rely on Sanctum or Spatie for these features.
