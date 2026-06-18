# 🔐 Laravel Authentication Series

This repository contains the **step-by-step source code** for the **Laravel Authentication Series** on YouTube.

Each folder represents a specific lesson, allowing you to follow the project from basic authentication to advanced security features in a structured and progressive way.

---

## 📚 Project Purpose

The goal of this series is to build a **complete and production-ready authentication system** using Laravel, covering modern authentication techniques used in real-world applications.

---

## 🚀 Features Implemented

### 🔐 Authentication System
- Login using **Email or Phone**
- User Registration
- Logout & Logout from All Devices
- Password Reset & Change Password
- Secure Password Hashing
- Account Verification (Email / Phone OTP)
- Passwordless Authentication (Magic Link / OTP Login)
- User Profile Management
- Manage Active Sessions Across Devices

---

### 🌐 Social Authentication
- Google Login
- Facebook Login
- GitHub Login

---

### 🔒 Authorization & Access Control
- Role & Permission System
- Admin Dashboard for User Management
- Restrict Access Based on Roles
- Secure Middleware Protection

---

## 📁 Project Structure

Each folder represents a video lesson:

```
/episode-01-auth-basic
/episode-02-register-login
/episode-03-otp-verification
/episode-04-social-login
/episode-05-password-reset
...
```

This allows you to:
- Follow step-by-step progression
- Understand each feature independently
- Track development history easily

---

## 🛠 Tech Stack

- Laravel 11
- MySQL
- Laravel Sanctum
- Laravel Socialite
- OTP / Email Services
- Role & Permission Packages (Spatie)
- PHP 8+

---

## ⚙️ Installation

Clone the repository:

```bash
git clone https://github.com/USERNAME/laravel-authentication-series.git

cd laravel-authentication-series
```

Install dependencies:

```bash
composer install
```

Setup environment:

```bash
cp .env.example .env
php artisan key:generate
```

Run migrations:

```bash
php artisan migrate
```

Start development server:

```bash
php artisan serve
```

---

## 🔐 Authentication Flow

```
User Registration
        ↓
Email / Phone Verification
        ↓
Login (Token Generated)
        ↓
Access Protected Routes
        ↓
Role & Permission Check
```

---

## 📡 API Overview

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /api/register | Register new user |
| POST | /api/login | Login user |
| POST | /api/logout | Logout user |
| POST | /api/password/reset | Reset password |
| GET | /api/user | Get authenticated user |

---

## 🎯 Learning Outcomes

By completing this series, you will learn:

- How authentication works in Laravel
- How to build secure APIs
- How to implement OTP authentication
- How to integrate social login
- How to manage roles & permissions
- How to structure large Laravel projects

---

## 📌 Notes

- This project is designed for **learning and production-level understanding**
- Each episode builds on the previous one
- Best used alongside the YouTube tutorial series

---

## 🚀 Future Improvements

- Two-Factor Authentication (2FA)
- JWT Authentication
- Device Tracking & Security Logs
- API Rate Limiting Enhancements
- Real-time Notifications

---

## 👨‍💻 Author

Built as part of a Laravel Authentication educational series focused on real-world backend development practices.
