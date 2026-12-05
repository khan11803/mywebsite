# Aamir Muhammad — Developer Portfolio

A recruiter-focused portfolio built with PHP, MySQL and Bootstrap 5, using the
site's original navy-and-teal Flatly theme. It presents work across junior web
development, PHP and front-end development.

## Featured projects

- **[Account Management Demo](mywebsite/)** — PHP/MySQL registration,
  authentication and self-service profile management. The dashboard only
  displays the signed-in user's account details.
- **[AI Job-Match Automator](https://github.com/khan11803/ai-job-match-automator)**
  — separate Python/Flask project for offline resume-to-job matching and
  evidence-based resume tailoring.

## Run the portfolio locally

1. Put or clone this repository into `C:\xampp\htdocs\mywebsite`.
2. Start Apache in XAMPP.
3. Open <http://localhost/mywebsite/mywebsite/>.

The portfolio homepage does not need MySQL. To run the account demo, start
MySQL, import `mywebsite/database/mywebsite_db.sql` in phpMyAdmin, then use the
PHP Demo link and create a local test account. See
[`mywebsite/README.md`](mywebsite/README.md) for database configuration and
security notes.
