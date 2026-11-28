# GABAY: A Digital Student Information and Case Management System for the DLSAU School Guidance Office

**Status: draft (work in progress).** Built with Laravel 13, PHP 8.3+, MySQL, Blade, and Dompdf.

## What is in this draft
- **Login** with Admin / User (staff) roles, throttled sign-in attempts, and an audit log
- **Home** with summary cards, a monthly program calendar, and a bulletin board
- **Student records (SPIF)**: personal information, family background, current conditions, career information, date visited, diagnosis/concern, General or Confidential type (confidential records are visible only to admins and the assigned staff member)
- **Diagnosis filtering and search**
- **Referral tracking**: Pending, Ongoing, Closed
- **Appointments**: a public request form for students, teachers/professors, and parents, plus a staff list to confirm or close requests
- **Mental health resources**: directory of professionals and institutes
- **PDF export** of a student record (Dompdf)
- **Admin only**: staff accounts and roles, password resets, dropdown option management, audit log, database view and CSV export, calendar and bulletin management

## Not done yet
- Case analytics and reports beyond the home summary cards
- File attachments, email notifications, password-reset-by-email
- Automated backups (use phpMyAdmin or `mysqldump` for now)
- More tests (only two basic ones exist)

## Setup (Windows 11 + XAMPP)
1. Install XAMPP (check that it includes **PHP 8.3 or higher**), [Composer](https://getcomposer.org), and Git.
2. Start **Apache** and **MySQL** in the XAMPP control panel. In phpMyAdmin, create an empty database named `gabay`.
3. In this folder, run:
   ```
   composer install
   composer require barryvdh/laravel-dompdf
   copy .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
4. Open http://127.0.0.1:8000

If your MySQL root user has a password, set `DB_PASSWORD` in `.env`.

## Sample accounts (development only)
| Role | Email | Password |
|---|---|---|
| Admin | admin@gabay.test | ChangeMe-Admin1 |
| User | staff@gabay.test | ChangeMe-Staff1 |

**Change or delete these before deploying.** The sample courses and diagnosis options are placeholders; the admin edits them under Dropdown Options.

## Project map
- `routes/web.php`: all pages and which roles can open them
- `app/Http/Controllers/`: page logic (`Admin/` is admin only)
- `app/Http/Middleware/EnsureRole.php`: the role check
- `app/Policies/StudentPolicy.php`: who can open confidential records
- `app/Models/`, `database/migrations/`: data structure
- `resources/views/`: Blade pages; `public/css/gabay.css`: styles

## Push to GitHub
```
git init
git add .
git commit -m "Initial GABAY draft"
git branch -M main
git remote add origin <your repository URL>
git push -u origin main
```
The `.gitignore` already keeps `vendor/` and `.env` out of the repository, so passwords are not uploaded.

## Security notes
- Passwords are hashed by Laravel, forms use CSRF tokens, and queries go through Eloquent (prepared statements).
- Never commit `.env`. Serve the site over HTTPS and point the web server at the `public/` folder when deployed.
- Follow the Data Privacy Act and DLSAU policy before using real student data.

## Members
- Aaron Lavela
- Ysabelle S. Sison
