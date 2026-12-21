# UniConnect – Modular PHP Version (UUM-inspired design)

This version keeps the existing Student Consultation Booking System features but separates the PHP pages into manageable files.

## Structure
- `index.php` – main entry point and page router
- `config.php` – database connection and session startup
- `includes/functions.php` – shared helpers, layout, notifications and table rendering
- `auth/process.php` – student registration and login processing
- `auth/form.php` – login and registration screens
- `pages/dashboard.php` – role-based dashboard
- `pages/student/` – available slots, booking, my bookings and calendar
- `pages/lecturer/` – manage slots, booking requests and upcoming consultations
- `pages/notifications.php` – notifications for both roles
- `assets/style.css` – UUM-inspired navy, gold and white interface
- `database.sql` – original database schema and demo accounts

## Setup
1. Extract this folder into `C:\xampp\htdocs\uniconnect_modular`.
2. Start Apache and MySQL in XAMPP.
3. Keep using your existing `uniconnect_scb` database. Do not re-import `database.sql` if you already have data and working accounts.
4. Check `config.php` uses your local MySQL settings.
5. Open `http://localhost/uniconnect_modular/`.

## Demo login
- Student: `student@demo.com` / `password`
- Lecturer: `lecturer@demo.com` / `password`

Lecturer account access is role-restricted. New public registrations create Student accounts only.
