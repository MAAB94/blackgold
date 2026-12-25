# Black Gold Consultants: website (Laravel)

The new home page for blackgoldconsultants.com, built in Laravel 13 (PHP 8.3+).

## What's included

- **Home page** (`resources/views/home.blade.php`): hero with Hire Manpower / Find a Job, highlights strip, About and Why Choose Us, Services, Industries, 5-step Process, Latest Jobs, Markets (Qatar, Iraq, Libya, Pakistan), New HSE Horizon alliance, employer and candidate forms, FAQ, call to action.
- **Layout** (`resources/views/layouts/app.blade.php`): top bar with contacts, sticky header with dropdown menu, mobile menu, footer with fraud notice, floating WhatsApp button (Pakistan and Qatar).
- **Request Manpower form**: saved to the `manpower_requests` table.
- **Submit CV form**: PDF/Word upload (max 5 MB) saved privately in `storage/app/private/cvs`, consent checkbox, saved to `cv_submissions`. "Apply Now" on a job pre-fills the form.
- **Latest Jobs**: read from the `job_openings` table (only active, not-yet-closed jobs).
- **SEO basics**: page title, meta description, canonical, Open Graph tags, EmploymentAgency JSON-LD schema.
- Spam protection on both forms (honeypot field and rate limit of 10 per minute).
- Plain CSS and JS in `public/css/site.css` and `public/js/site.js`, so no npm build step is needed.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed      # creates tables and SAMPLE job openings
php artisan serve               # http://127.0.0.1:8000
```

## Before going live (CONFIRM items)

1. Edit `config/blackgold.php` or set these in `.env`:
   `BG_PHONE_PK`, `BG_WHATSAPP_PK`, `BG_PHONE_QA`, `BG_WHATSAPP_QA`, `BG_EMAIL`, `BG_OEP_LICENCE`,
   `BG_LINKEDIN`, `BG_FACEBOOK`, `BG_INSTAGRAM`, `BG_YOUTUBE`.
   The Qatar number, the email and the OEP licence number are placeholders until confirmed.
2. Replace the **sample jobs** in `database/seeders/JobOpeningSeeder.php` with real openings (or add an admin panel).
3. Add the real logo as `public/images/logo.png` (it replaces the "BG" text logo automatically) and a 1200x630 `public/images/og-image.jpg` for social sharing.
4. Add real photos of crews, rigs and the office where you want them (hero, About, Alliance).
5. Get written permission from New HSE Horizon before publishing the alliance section.
6. Set up mail in `.env` and add notification emails in the two controllers (marked `TODO`).

## Next pages to build

About, Services (Manpower, Training, Consultancy, Audit & ISO), Markets pages per country, Alliance, Jobs list and detail, Blog, Contact, and an admin area for jobs, enquiries and CVs.
