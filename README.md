# BloodLink — Blood Donor Directory & Request Portal

**Team 14 — Semester Project**

| Student | Registration number |
|---|---|
| Safi Ahmad | 24MDBCS717 |
| Muhammad Hasnain | 24MDBCS648 |
| Muhammad Maaz Khan | 24MDBCS665 |

BloodLink is a responsive, database-driven semester project for registering donors, searching by blood group and location, submitting blood requests, maintaining availability and moderating listings.

## Requirements

- Windows with XAMPP (PHP **8.1+**, Apache, MySQL or MariaDB), or an equivalent local PHP/MySQL environment.
- PDO MySQL extension (included in normal XAMPP installations).
- Internet access for Bootstrap 5.3.3 CSS, loaded from jsDelivr with integrity verification. The bundled custom stylesheet includes fallback form, button, grid, and table styles. jQuery 3.6.1 is bundled locally and native JavaScript works without internet.

## Install on Windows using XAMPP

1. Extract the ZIP. Put the **Blood-Donor-Portal** folder in `C:\xampp\htdocs\`.
2. Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open http://localhost/phpmyadmin/ in your browser.
4. Choose **Import**, select `Blood-Donor-Portal/database/schema.sql`, and click **Import** or **Go**. It creates the database and three tables.
5. (Optional) Import `database/sample_data.sql` the same way to view clearly marked, fictional classroom examples. These demo contacts are not usable, and demo donor passwords are disabled.
6. If your MySQL account or port differs from the XAMPP default, edit `config.php`. By default, it uses `127.0.0.1`, port 3306, user `root`, an empty password and database `blood_donor_portal`.
7. Open Command Prompt and create your admin account:

   ```cmd
   cd /d C:\xampp\htdocs\Blood-Donor-Portal
   C:\xampp\php\php.exe scripts\create_admin.php
   ```

   Enter your chosen admin email, a unique password of at least 12 characters, and confirm. Input is visible in the terminal; do not reuse a personal password. The script hashes it and creates an admin account. There are no hard-coded admin credentials.
8. Visit **http://localhost/Blood-Donor-Portal/**. Choose **Sign in** and use the admin credentials you created to access moderation. Register a separate donor account to demonstrate the donor dashboard.

If you installed XAMPP on D: or another disk, substitute that actual directory in the commands. For a non-default Apache port, include the correct port in the URL.

## Suggested demonstration

1. Register a donor with a fictional test name, phone and email. Observe the pending status.
2. Sign out. Sign in with your admin account and choose **Donor profiles**. Approve the donor.
3. Open **Find donors**. Filter by blood group, city, area, and availability. The approved profile appears.
4. Sign in as the donor. Change availability. Check the same directory with “Available donors only.”
5. Submit a blood request with a future date. It starts as pending.
6. Sign in as administrator. Review it under **Blood requests**, set it to approved, and save.
7. View the public request page. The request appears until fulfilled, rejected, or expired.
8. Admin can use **Matching profiles** to locate approved donors of that exact group and city, then coordinate contact manually. Mark the request fulfilled.
9. Open **About** to show the team and stack.

## Files

```
Blood-Donor-Portal/
├── index.php           Home page and database statistics
├── donors.php          Filtered and paginated public directory
├── register.php        Donor registration
├── login.php           Donor and admin authentication
├── logout.php          CSRF-protected sign out
├── dashboard.php       Donor availability, details, requests
├── request.php         Blood request submission
├── requests.php        Approved public requests
├── admin.php           Admin dashboard and moderation
├── about.php           Team and project details
├── config.php          Local database settings
├── includes/          Database/session helpers, UI templates
├── assets/            Responsive CSS, JavaScript, local jQuery
├── database/          Schema and optional fictional sample data
├── scripts/           CLI-only administrator creation
├── PROJECT_REPORT.md  Academic project report
└── TEST_PLAN.md       Manual functional and security checklist
```

## Important limitations

This is a **local academic demonstration**, not a live emergency response or clinical eligibility service. Public pages do not show full names, phone numbers, emails or private request notes (the fictional demo names are displayed with a Demo badge). Administrator coordination is manual. Donor-reported availability and an approved profile are not clinical verification. Only use fictional/non-sensitive data during presentation.

The project uses prepared statements, password hashing, session regeneration, CSRF tokens, role checks, output escaping and server-side validation. Session-based login throttling is a classroom safeguard, not a distributed rate limiter. Local XAMPP root credentials and HTTP are development-only. Before any deployment with genuine information, use HTTPS, a restricted database user, production infrastructure and rate limits, formal privacy/consent and deletion processes, backups, staff identity verification and a reviewed incident response plan. Do not collect patient medical information.

## Troubleshooting

- **Database unavailable**: ensure MySQL is started, the schema is imported, and credentials/port in config.php match.
- **Page not found**: confirm the extracted project folder is in htdocs and contains index.php directly.
- **Admin sign-in fails**: run the CLI creation script using the right PHP and database configuration. An email already registered as a donor cannot be reused for a new admin.
- **Pending donor does not show**: approve the profile in the admin dashboard.
- **Request does not show**: approve it and use a date that has not expired.
- **Bootstrap unavailable offline**: the custom stylesheet provides the portal's base styling; no Bootstrap JavaScript is required. Local jQuery remains available.
