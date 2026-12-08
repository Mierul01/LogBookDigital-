# Digital LogBook+

A weekly project logbook for UKM students and their supervisors, built with **Laravel 12**, Blade, and Tailwind CSS 4.

**Live demo:** https://logbook-ukm.onrender.com (sample data, press **View demo** and switch between the student, supervisor and Ketua Program views; saving is turned off. The free server sleeps when nobody visits, so the first visit can take up to a minute.)

![Student dashboard](docs/images/dashboard.png)

**Students**
- Write one signed entry per week: progress, current status, problems, next week's task, and the meeting with the supervisor (face to face, online or none; time, length, place).
- Attach evidence files (PDF, images, Word, PowerPoint, Excel; up to 5 per entry).
- See each week's due date. Late entries are tagged, and missing weeks show as overdue.
- Enter the project title and stage (FYP 1 / FYP 2) for the semester.

**Supervisors**
- Read each entry and either **approve and sign** it or **send it back** with a comment; the student fixes and resends it.
- See who is falling behind, and export their students' progress to Excel.

**Ketua Program (KP)**
- Creates every account (there is no public sign-up), assigns students to supervisors, and imports many users at once from a CSV file.
- Sets up semesters (start date, days allowed to submit) and picks the current one.
- Sees every logbook, plus reports per supervisor and per student with Excel export.

**For everyone**
- Signed entries are locked, and every entry keeps a full change history (who changed what, and the old text).
- Notifications in the top bar and by email, a daily reminder on each week's due date, and a Monday summary for supervisors.
- The **full logbook** shows all 14 weeks with both signatures, ready to print or save as PDF.
- Forgot password by email.

## Running it locally

You need PHP 8.2+, Composer, and Node.js 18+.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Then open http://127.0.0.1:8000.

By default it uses SQLite (`database/database.sqlite`). To use MySQL instead, set `DB_CONNECTION=mysql` and the `DB_*` values in `.env`, then run `php artisan migrate --seed` again.

While you're changing the UI, run `npm run dev` alongside `php artisan serve` so CSS and JS reload as you edit.

### Demo accounts (from the seeder)

| Role               | Username    | Password   |
|--------------------|-------------|------------|
| Ketua Program (KP) | `kp` | `password` |
| Supervisor  | `dr.aisyah`   | `password` |
| Student     | `A192910`     | `password` |
| Student     | `A192911`     | `password` |

## Running it on a server

- **Email:** set the `MAIL_*` values in `.env` (for example the UKM SMTP server) and `MAIL_FROM_ADDRESS`. Locally, `MAIL_MAILER=log` writes emails to `storage/logs/laravel.log` instead of sending them.
- **Reminders:** add the Laravel scheduler to cron so `logbook:remind` runs every morning at 8:00:
  `* * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1`
  You can also run `php artisan logbook:remind` by hand (`--digest` sends the supervisor summary on any day).
- **Files:** attachments are stored privately in `storage/app/private/attachments`; include that folder in backups.
- **First semester:** log in as the Ketua Program (`kp`), open **Semesters**, and add the current semester before students start writing.

## Tests

```bash
php artisan test
```

## Project structure

| Path | What's in it |
|------|--------------|
| `app/Models/User.php` | Students and supervisors share one table, split by `role`. A student belongs to a supervisor through `supervisor_id`. |
| `app/Models/Logbook.php` | One weekly entry. `reviewed_at` is set when the supervisor signs it. |
| `app/Policies/LogbookPolicy.php` | Who can view, edit, delete, and review each entry. |
| `app/Http/Controllers/` | `LogbookController`, `StudentController` (supervisors only), `ProfileController`, `DashboardController`, `Auth/*` |
| `app/Http/Requests/` | Form validation, including the one-entry-per-week rule. |
| `resources/views/` | Blade views. The layouts and shared UI pieces are in `components/`. |
| `resources/js/app.js` | Signature pad, delete confirmations, and the mobile menu. |

## Changes from the original PHP version

- Passwords are hashed with bcrypt instead of unsalted SHA-1, and the student list no longer shows password hashes.
- Every form has CSRF protection, and deletes use `DELETE` requests instead of GET links.
- Access checks now happen on the server for every action. For example, a supervisor can only see and sign their own students' entries.
- Blade escapes every value it prints, which closes the XSS holes in the old pages.
- Anyone could self-register as a supervisor before. Public sign-up is now closed: the Ketua Program creates accounts, and supervisors can still add their own students.

## Live demo (the real Laravel app)

The live site runs the Laravel app itself in **demo mode** (`DEMO_MODE=true`):

- the landing page has a **View demo** button, and after **View demo** a demo bar on every page switches between the student, supervisor and Ketua Program (KP) accounts;
- the login page lists the sample accounts (password `password`);
- account, semester and password changes and file uploads are turned off, everything else works (writing, signing, approving, sending back);
- the sample data (`DemoSeeder`) is rebuilt every time the server starts.

It is packaged with the `Dockerfile` and deployed on [Render](https://render.com) (free plan):

1. Sign in to Render with GitHub and choose **New > Blueprint**.
2. Pick this repository. Render reads `render.yaml` and builds the `Dockerfile`.
3. When the build finishes, the site is at https://logbook-ukm.onrender.com.

The free plan sleeps after 15 minutes without visitors, so the first visit after that takes about a minute to wake up, and the sample data is reset.

To try the same image locally: `docker build -t logbook-demo .` then `docker run -p 8180:8080 logbook-demo` and open http://127.0.0.1:8180.

Never set `DEMO_MODE=true` on the real faculty server.

### Static copy (GitHub Pages)

An older static copy of the demo is on GitHub Pages. It is exported from the same pages and sample data:

```bash
npm run build
DEMO_OUT=../demo-site php vendor/bin/phpunit tests/Demo/DemoExportTest.php
cp -r public/build public/images public/favicon.ico tests/Demo/site/* ../demo-site/
```

Then commit the contents of `../demo-site` to the `gh-pages` branch. The export is not part of `php artisan test`.
