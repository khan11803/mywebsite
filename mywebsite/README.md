# Aamir Muhammad — Developer Portfolio

A PHP portfolio site showcasing two hands-on projects. Its visual style keeps
the existing Bootswatch Flatly palette: deep navy, teal accents and clean,
responsive Bootstrap components.

## What’s here

- **Portfolio homepage** — introduction, project-based skills and selected work.
- **Account Management Demo** — PHP/MySQL registration, authentication and
  profile workflows, separated from the portfolio landing page.
- **AI Job-Match Automator** — a separate Python/Flask project for offline
  resume-to-job matching and evidence-based resume tailoring.

## Run locally with XAMPP

This repository has the PHP site inside the `mywebsite/` subfolder.

1. Put or clone the repository at `C:\xampp\htdocs\mywebsite`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. In phpMyAdmin, import `C:\xampp\htdocs\mywebsite\mywebsite\database\mywebsite_db.sql`.
4. Open the portfolio at <http://localhost/mywebsite/mywebsite/>.
5. To try the account demo, create a test account from the **PHP Demo** page.

The portfolio homepage renders without a database connection. The registration,
login, dashboard and profile pages require MySQL.

## Database configuration

The account demo reads `DB_HOST`, `DB_USER`, `DB_PASS` and `DB_NAME` from the
PHP environment. For a default local XAMPP installation, the development
fallbacks are `localhost`, `root`, an empty password and `mywebsite_db`.
Configure environment variables for your server; do not use the local defaults
on a public deployment. The database connection error shown to visitors does
not include connection details.

## Project structure

```
mywebsite/
├── index.php                 Portfolio homepage
├── app.php                   Account demo overview
├── register.php              Registration and server-side validation
├── login.php                 Sign-in and session management
├── dashboard.php             Private, per-account dashboard
├── profile.php               Profile, password and account management
├── logout.php                CSRF-protected sign-out
├── includes/
│   ├── config.php            Environment-based database connection
│   ├── auth.php              Session, CSRF, flash and escaping helpers
│   ├── header.php            Shared page head and navigation
│   └── footer.php            Shared footer and scripts
├── assets/
│   ├── css/bootstrap.min.css Local Bootstrap/Flatly theme
│   ├── css/style.css         Navy/teal portfolio styling
│   └── js/                   Bootstrap bundle and form validation
└── database/
    └── mywebsite_db.sql      Database and users-table schema
```

## Account demo details

- Passwords are hashed with PHP's `password_hash()` and checked with
  `password_verify()`. New passwords must be 12-72 bytes to avoid bcrypt
  truncation.
- Database queries use prepared statements; forms validate on the server and
  use CSRF tokens.
- Session cookies are HttpOnly and SameSite=Lax, and use the Secure flag on
  HTTPS requests.
- The dashboard only shows the signed-in user's own account details.
- There is no seeded demo account. Create a test account in your local
  development database.

Use HTTPS, a dedicated least-privilege database account and strong environment
credentials before deploying the account demo publicly. This project is a
portfolio demonstration, not a production-ready identity service.
