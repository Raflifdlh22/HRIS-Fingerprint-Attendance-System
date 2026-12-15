# HRIS & Fingerprint Attendance System

A web-based Human Resource Information System (HRIS) built with Laravel and Filament for managing employees and attendance records. The system centralizes employee data, tracks daily check-in/check-out activity, and supports fingerprint-based attendance synchronization through a configurable external bridge/device integration.

This project was built to solve a common operational problem: attendance data is often scattered across fingerprint devices and manual records, making it hard for admins to monitor presence, calculate work hours, and produce reports reliably.

## Key Features

- **Admin dashboard (Filament panel)** with attendance widgets:
  - real-time clock widget
  - attendance statistics (present / late / leave / absent)
  - today's attendance table
- **Employee management**: create, view, update, and delete employee records (employee ID, name, email, department/position, fingerprint ID, status).
- **Attendance management**: record and review attendance with check-in/check-out time, status, work hours, notes, and data source.
- **Fingerprint attendance sync**:
  - sync employees and attendance logs from a fingerprint data source via an Artisan command (`app:sync-fingerprint`)
  - configurable integration (fingerprint API/bridge URL, optional JSON feed fallback, direct ZKTeco device IP/port)
  - fallback log reading from a local JSON file (`storage/fingerprint/logs.json`) when the remote source is unavailable
- **Realtime fingerprint log page** in the admin panel (pulls logs from the configured fingerprint API endpoint).
- **Monthly attendance PDF export** (per-month report) using DOMPDF.
- **Role-aware access structure**:
  - Admin panel (`/admin`)
  - Employee panel (`/pegawai`) scaffold for employee-facing access
- **Scheduled sync**: the fingerprint sync command is scheduled to run every minute (Laravel scheduler).
- **Safe configuration**: environment-based configuration via `.env` / `config/services.php` (no credentials hardcoded in application code).

## Tech Stack

**Backend**
- PHP 8.2+
- Laravel 12
- Filament 5 (admin panel)
- Laravel Scheduler / Artisan Console Commands

**Frontend / Build**
- Blade templates
- Tailwind CSS 4
- Vite 6
- Laravel Vite Plugin

**Data & Storage**
- Database via Laravel migrations (supports MySQL and other Laravel-supported drivers; SQLite also supported)
- Eloquent ORM

**Libraries / Packages (used in code)**
- `barryvdh/laravel-dompdf` — PDF report generation
- `mehedijaman/laravel-zkteco` — ZKTeco device connectivity (device test/connection)
- `coding-libs/zkteco-php`, `rats/zkteco` — ZKTeco-related packages included in the project dependencies

**Development Tools**
- PHPUnit (testing)
- Laravel Pint (code style)
- Laravel Sail / Pail (optional dev tooling)

## Screenshots / Live Demo

> Add your screenshots or demo link here.

- **Live Demo:** _[add link here]_
- **Demo Video:** _[add link here]_

### Screenshots
| Dashboard | Employee Management | Attendance |
|---|---|---|
| _![Dashboard](docs/screenshots/dashboard.png)_ | _![Employees](docs/screenshots/employees.png)_ | _![Attendance](docs/screenshots/attendance.png)_ |

| Fingerprint Sync / Realtime Logs | PDF Report |
|---|---|
| _![Fingerprint Logs](docs/screenshots/fingerprint-logs.png)_ | _![PDF Report](docs/screenshots/pdf-report.png)_ |

## Getting Started (Local Setup)

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & npm
- A database (MySQL/MariaDB recommended) or SQLite

### 1. Clone the repository
```bash
git clone <your-repository-url>
cd Project_Hris_system
```

### 2. Install dependencies
```bash
composer install
npm install
```

### 3. Configure environment
```bash
cp .env.example .env
php artisan key:generate
```

Update the `.env` file with your local configuration (database, app URL, etc.). Example database settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hris_system
DB_USERNAME=root
DB_PASSWORD=
```

If you want to use fingerprint integration, also configure:

```env
FINGERPRINT_API_URL=http://127.0.0.1:8001
FINGERPRINT_JSON_URL=
FINGERPRINT_DEVICE_IP=127.0.0.1
FINGERPRINT_DEVICE_PORT=4370
```

> Note: Keep real credentials/device addresses only in `.env`. Do not commit `.env`.

### 4. Run migrations and seeders
```bash
php artisan migrate
php artisan db:seed
```

The default seeder creates a local admin account (see `database/seeders/DatabaseSeeder.php`):
- Email: `admin@gmail.com`
- Password: `admin123`

> Change these credentials for any shared or deployed environment.

### 5. Build assets / run the app
For development:
```bash
npm run dev
php artisan serve
```

The application will be available at the URL shown by Artisan (usually `http://127.0.0.1:8000`).

- Admin panel: `/admin`
- Employee panel: `/pegawai`

### 6. (Optional) Run fingerprint sync manually
```bash
php artisan app:sync-fingerprint
```

### 7. (Optional) Run the scheduler
The sync command is scheduled every minute (`routes/console.php`). To run the scheduler locally:

```bash
php artisan schedule:work
```

## Architecture / Technical Decisions

- **Laravel + Filament resource-driven admin**: CRUD features are implemented with Filament Resources (`app/Filament/Admin/Resources`) for fast, consistent admin workflows (forms, tables, filtering, and actions).
- **Panel separation**: the app registers separate Filament panels (`Admin` and `Pegawai`) via panel providers, allowing different entry points and future role-specific experiences.
- **Service layer for integration logic**: fingerprint synchronization logic is encapsulated in `App\Services\FingerprintService` (fetch logs, deduplicate, sync users, compute attendance/check-in/out/work hours) to keep controllers/commands thin.
- **Config over hardcoded values**: external endpoints/device settings are read from `config/services.php` using environment variables, making deployments safer and easier to configure.
- **Command + scheduler for automation**: sync is exposed as an Artisan command and scheduled with Laravel's scheduler, enabling both manual and automated runs.
- **Resilient data source handling**: the sync service can read logs from a remote JSON source and fall back to a local JSON file (`storage/fingerprint/logs.example.json` is provided as a sample format; real local data files are ignored by Git).
- **Reporting**: monthly attendance export is generated as a PDF using a Blade view (`resources/views/pdf/attendance-report.blade.php`) and DOMPDF.
- **Eloquent domain model**: core entities include `Employee`, `Attendance`, `FingerprintDevice`, and `User`, with relationships used for attendance reporting and dashboard widgets.

## Project Structure (Highlights)

```text
app/
  Console/Commands/          # Fingerprint sync command
  Filament/Admin/            # Admin panel resources, pages, widgets
  Filament/Pegawai/          # Employee panel (scaffold)
  Http/Controllers/          # Attendance import/export & fingerprint endpoints
  Models/                    # Eloquent models (Employee, Attendance, etc.)
  Services/                  # Fingerprint integration/sync service
config/services.php          # External service configuration (fingerprint)
routes/web.php               # Auth-protected sync/import/export endpoints
routes/console.php           # Scheduler registration
database/migrations/         # Database schema
resources/views/pdf/         # PDF report template
```

## Security Notes

- Do not commit `.env` or real credentials.
- Fingerprint sync/import endpoints are protected with `auth` middleware.
- Local fingerprint log/user JSON data is excluded from Git tracking (example files are provided).

## License

This project is for portfolio/demo purposes. Add a license if you plan to distribute it.
