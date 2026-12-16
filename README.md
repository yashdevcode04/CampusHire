# CampusHire — Student Placement & Recruitment Portal

A small, beginner-friendly PHP + MySQL project for XAMPP. It uses server-rendered PHP pages, PDO prepared statements, password hashing, session authentication, CSRF tokens and a responsive blue-and-white interface.

## Folder structure

```text
campushire/
├── index.php          # Home page and featured jobs
├── jobs.php           # Search jobs and apply
├── register.php       # Student registration
├── login.php          # Student/admin login
├── logout.php         # End the current session
├── dashboard.php      # Student applications and job suggestions
├── admin.php          # Admin job, student and application management
├── config.php         # Session and PDO database connection
├── functions.php      # Shared layout, escaping, auth and CSRF helpers
├── database.sql       # Database schema, admin and sample jobs
├── assets/
│   ├── style.css      # Responsive UI
│   └── app.js         # Browser-side validation and mobile navigation
└── README.md          # This guide
```

## Run with XAMPP

1. Install and open **XAMPP**. Start **Apache** and **MySQL** from the Control Panel.
2. Copy the complete `campushire` folder into XAMPP's web root:
   - Windows: `C:\xampp\htdocs\campushire`
   - macOS: `/Applications/XAMPP/htdocs/campushire`
   - Linux: `/opt/lampp/htdocs/campushire`
3. Open `http://localhost/phpmyadmin`.
4. Choose **Import**, select `campushire/database.sql`, and import it. This creates `campushire_db`, its tables, one demo administrator and four sample jobs.
5. Open `config.php`. The defaults target a standard local XAMPP MySQL setup (`127.0.0.1`, user `root`, blank password). If you set a MySQL password or custom port, change the constants there.
6. Visit **http://localhost/campushire/**.

## Demo administrator

- Email: `admin@campushire.test`
- Password: `admin123`

After signing in, add/edit/delete jobs, view registered students, review applications and update their status to **Pending**, **Selected** or **Rejected**. This seeded password is for a local class demonstration only; replace it before exposing the project to a network.

## Student demo

Register using the Register link. The student is saved in the `users` table with a `password_hash()` password and the student role. Sign in to browse/apply; see application records and status on the Dashboard. The unique student/job database constraint blocks duplicate applications.

## Security and project notes

- Database access uses PDO with exception mode and prepared statements for user-provided values.
- Passwords use PHP `password_hash()` and `password_verify()`; raw passwords are never stored.
- Session IDs are regenerated after successful login; admin-only pages check the session role.
- All POST forms include session CSRF tokens. Output is HTML-escaped.
- Job deletion cascades to its applications. The browser asks for confirmation before deletion.
- This is a teaching/demo starter. For production use, add HTTPS, secure cookie settings, rate limiting, stricter content policies and a protected admin provisioning process. `config.php` credentials are local defaults; do not publish real secrets.

## Troubleshooting

- **Database connection failed:** make sure MySQL is running, import the SQL file, then verify `DB_HOST`, `DB_NAME`, `DB_USER` and `DB_PASS` in `config.php`.
- **404 page:** confirm the folder is directly under the XAMPP web root and Apache is running.
- **PDO driver missing:** enable/install `pdo_mysql` in the PHP configuration used by XAMPP, then restart Apache.
