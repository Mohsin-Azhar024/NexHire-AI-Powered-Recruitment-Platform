# NexHire – Recruitment Platform

![NexHire recruitment platform](Gemini_Generated_Image_d0900777e15409f1.jpeg)

A web platform that connects employers and candidates: structured candidate profiles, employer accounts with paid plans, and interview meetings in one place. Built with Laravel.

## Features

**Candidates**
- Registration and login
- Profile with personal details, qualifications, certificates, skills and work experience
- Separate edit pages for every profile section

**Employers**
- Organisation accounts and candidate search
- Interview scheduling and Zoom meeting creation
- Subscription plans with Stripe payment

**Administration**
- Protected admin area with dashboard
- Overview of users and employers

**Platform**
- One-time password (OTP) endpoint
- Organisation notifications
- Contact form

## Architecture

| Component | Responsibility |
|---|---|
| `RecruitersController` | Accounts, candidate profiles, meetings, notifications |
| `StripePaymentController` | Plan checkout and payment |
| `ZoomController` | Zoom meeting creation |
| `ContactController` | Contact requests |
| `Admin/AuthController` | Admin login and logout |
| `Admin/UserController` | Dashboard, users and employers |

## Tech stack

PHP, Laravel, Blade, CSS, Vite, Stripe, Zoom

## Getting started

```bash
git clone https://github.com/Mohsin-Azhar024/NexHire-AI-Powered-Recruitment-Platform.git
cd NexHire-AI-Powered-Recruitment-Platform
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

Add your own database, Stripe and Zoom credentials to `.env` first.

## Author

**Malik Mohsin Azhar**
M.Sc. Digital Sciences, TH Köln
[LinkedIn](https://www.linkedin.com/in/malikmohsinazhar) · [GitHub](https://github.com/Mohsin-Azhar024)
