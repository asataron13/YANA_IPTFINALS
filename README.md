# Facility Reservation & Gate Pass System

Mini-capstone project built with Laravel, Blade, MySQL, Mailtrap-ready email flow, PDF-ready templates, and QR verification support.

## Recommended Setup Commands

```bash
composer install
composer require laravel/breeze barryvdh/laravel-dompdf simplesoftwareio/simple-qrcode
php artisan breeze:install blade
php artisan storage:link
php artisan migrate:fresh --seed
php artisan serve
```

If you use XAMPP or Laragon, create a MySQL database named `facility_reservation` first.

## Demo Accounts

- Admin: `admin@facility.test` / `password`
- Staff: `staff@facility.test` / `password`
- Residents: seeded with password `password`

## Mailtrap Example

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="no-reply@facility.test"
MAIL_FROM_NAME="${APP_NAME}"
```

## Important Note About Packages

The workspace used to generate this project could not reach Packagist on April 22, 2026, so the codebase includes fallback PDF and QR handling. Once internet access and the required PHP extensions are available, run the Composer command above to enable:

- Laravel Breeze for the official Blade auth scaffolding
- DomPDF for true PDF download/stream output
- Simple QrCode for real QR image generation

The current code already points to those integrations and will start using them automatically after installation.

## Main Modules

- Authentication with login, register, and forgot/reset password pages
- Admin dashboard, user management, facility management, and reports
- Staff reservation review, approval/rejection, PDF previews, and verification page
- Resident dashboard, reservation request form, upload flow, history, and gate pass download

## Core Business Rules Implemented

- Role-based access using middleware and gates
- Reservation overlap prevention
- End-time validation
- Automatic gate pass creation when status changes to `approved`
- Activity logging through the reservation observer
- Email notifications for approval, rejection, and gate-pass-ready status
- Report queries for totals, peak dates, top users, approval time, and facility usage

## Key File Paths

- Routes: `routes/web.php`
- Models: `app/Models`
- Controllers: `app/Http/Controllers`
- Requests: `app/Http/Requests`
- Observer: `app/Observers/ReservationObserver.php`
- Services: `app/Services`
- Views: `resources/views`
- Seeders: `database/seeders`
- Migrations: `database/migrations`
