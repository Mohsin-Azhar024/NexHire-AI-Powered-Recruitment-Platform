# NexHire – Recruitment Platform

![NexHire recruitment platform](Gemini_Generated_Image_d0900777e15409f1.jpeg)

A web platform that connects employers and candidates: structured candidate profiles, employer accounts with paid plans, and interview meetings in one place. Built with Laravel.

## Features

**Candidates**
- Registration and login
- Profile with personal details, qualifications, certificates, skills and work experience
- Separate edit pages for every profile section
- Job recommendations based on the profile, best match first

**Employers**
- Organisation accounts and job posts
- Access to candidate profiles
- Interview scheduling and Zoom meeting creation
- Subscription plans with Stripe payment

**Administration**
- Protected admin area with dashboard
- Overview of users and employers

**Platform**
- One-time password (OTP) sent by email after registration
- Organisation notifications
- Contact form

## How the job matching works

1. Each job and the candidate profile become a vector: job title, skills, degree, experience and salary.
2. Text fields are one-hot encoded. Experience and salary are scaled to 0–1.
3. Cosine similarity compares the candidate with every job.
4. Jobs that score above 0.5 and pass a rule check are listed, best match first.

This is a similarity calculation, not a trained machine learning model.

## Architecture

| Component | Responsibility |
|---|---|
| `RecruitersController` | Accounts, OTP, candidate profiles, job matching, meetings, notifications |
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

## Tests

```bash
php artisan test
```

The tests cover registration, the emailed code, login and the job matching. They use a separate in-memory SQLite database.

## Known limitations

- Text fields only match when the wording is identical.
- The profile form does not ask for years of experience yet, so this value counts as 0 in the matching.
- Login does not check yet whether the emailed code was confirmed.
- Zoom and Stripe have no automated tests yet.

## Author

**Malik Mohsin Azhar**
M.Sc. Digital Sciences, TH Köln
[LinkedIn](https://www.linkedin.com/in/malikmohsinazhar) · [GitHub](https://github.com/Mohsin-Azhar024)
