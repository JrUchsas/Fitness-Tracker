# Fitness Tracker — Indoor Exercise, Biometrics & Progression App

An indoor training log, biometric benchmark calculator, and progression tracker built with **Laravel 12**, **Alpine.js**, **Tailwind CSS v4**, **Chart.js**, and **Flatpickr**. Styled in a quiet dark graphite interface (`Inter` + `JetBrains Mono`) with calibrated `tabular-nums` telemetry and a single signal-amber accent.

**Live Demo:** [https://fitness-tracker-6nm7.onrender.com/](https://fitness-tracker-6nm7.onrender.com/)

---

## Features Overview

### Workout Logging & Dynamic Inputs
- **Supported Disciplines**: Indoor Cycling, Treadmill, Heavyweight Training, Jump Rope, Yoga, and Other.
- **Discipline-Specific Fields**:
  - *Indoor Cycling & Treadmill*: Distance (`km`) and speed (`km/h`).
  - *Heavyweight Training*: Weight lifted (`kg`), sets, and reps per set.
  - *Jump Rope*: Total jump count.
- **Date & Time Picker**: Integrated Flatpickr date-time picker (`DD/MM/YYYY HH:MM`).
- **Recent Workouts Log**: Scrollable dashboard table (`max-h-[520px]`) with sticky headers, discipline dots, inline edit/delete actions, and dark graphite pagination.

---

### Workout History (`/workouts`)
- **Full History View**: Browse every logged session with date, discipline, duration, distance, calories, and full session notes.
- **Discipline & Keyword Filters**: Filter by workout type and search across session notes or activity names.
- **Summary Telemetry**: Totals for sessions, active hours, calories burned, and distance logged.

---

### Health Biometrics & Target Weight Engine
- **Body Mass Index (BMI)**: Numeric BMI with status classification (*Underweight*, *Normal Weight*, *Overweight*, *Obese*) and a 4-zone gauge bar.
- **Resting BMR**: Baseline resting energy expenditure via the **Mifflin-St Jeor equation**.
- **Daily Maintenance TDEE**: Caloric maintenance estimate across 5 activity levels (*Sedentary* through *Extra Active*).
- **Healthy Weight Span**: Target weight range (`18.5–24.9` BMI) and optimal midpoint based on height.
- **Body Weight Log**: Quick modal weigh-in logger on the dashboard that records historical `WeightLog` entries and updates your current profile weight.

---

### Performance Analytics & Progression (`/analytics`)
- **Time Range Filter**: Inspect trends over **7, 14, 30, 60, 90, 180, or 365 days**, or **All Time** (auto-selecting `All Time` when only older historical entries exist).
- **Visual Charts (Chart.js)**:
  - Primary full-width Daily Calories Burned bar chart (amber).
  - Daily Distance Logged area/line chart (sage green).
  - Activity Type Distribution doughnut breakdown.
  - Daily Active Duration bar chart (steel blue).
  - Body Weight Progression chart (sky cyan) with net weight change and an explicit empty state when a shorter window has no weigh-ins.
- **Month-over-Month Comparison**: Compares active time, calories burned, distance, and completed sessions against the previous calendar month with 2px comparison bars and zero-baseline-safe deltas (no misleading `+100%` or `-100%`).

---

### Weekly Targets, Streaks & Personal Records
- **Active Daily Streak**: Tracks consecutive workout days in the dashboard header.
- **Weekly Goals**: Editable weekly targets for active minutes, calories burned, and workout sessions.
- **Personal Records**: All-time peak marks for Max Weight, Max Distance, Max Calories, and Max Duration.

---

### Database Backup & Account Management
- **One-Click SQLite Export**: Download your live `.sqlite` database file anytime from `/profile` (`/export-db`).
- **Account Deletion Modal**: Teleported confirmation modal requiring current password verification.

---

## Technology Stack

| Layer | Technology |
|---|---|
| **Backend Framework** | [Laravel 12](https://laravel.com/) (PHP 8.2+) |
| **Testing Suite** | [Pest PHP 3](https://pestphp.com/) (47 Tests, 138 Assertions) |
| **Code Formatter** | [Laravel Pint](https://laravel.com/docs/pint) |
| **Database** | SQLite (with automatic persistent volume detection) |
| **Frontend Reactive Logic** | [Alpine.js](https://alpinejs.dev/) |
| **Styling** | [Tailwind CSS v4](https://tailwindcss.com/) |
| **Charts** | [Chart.js](https://www.chartjs.org/) |
| **Date-Time Picker** | [Flatpickr](https://flatpickr.js.org/) |

---

## Local Development Setup

### Prerequisites
- **PHP** >= 8.2 with `pdo_sqlite`, `zip`, and `curl` extensions
- **Composer**
- **Node.js** >= 18.x & **npm**

### Installation Steps

1. **Clone the Repository**:
   ```bash
   git clone https://github.com/JrUchsas/Fitness-Tracker.git
   cd Fitness-Tracker
   ```

2. **Install PHP Dependencies**:
   ```bash
   composer install
   ```

3. **Install Frontend Dependencies & Build**:
   ```bash
   npm install
   npm run build
   ```

4. **Environment Configuration**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Run Migrations & Seeders**:
   ```bash
   php artisan migrate --seed
   ```

6. **Start Local Development Server**:
   ```bash
   php artisan serve
   ```
   Access the app at `http://127.0.0.1:8000`.

---

## Deployment & Docker Persistence

This application is container-ready for deployment on **Render**, **Railway**, **Fly.io**, or **Laravel Cloud**.

- **Persistent Disk**: Mount your cloud persistent volume at `/var/data`.
- **Automatic Fallback**: [`config/database.php`](config/database.php) automatically detects `/var/data` and uses `/var/data/database.sqlite`.
- **Safe Boot Strategy ([`Dockerfile`](Dockerfile))**:
  ```sh
  mkdir -p /var/data && (test -f /var/data/database.sqlite || (test -f database/database.sqlite && cp database/database.sqlite /var/data/database.sqlite) || touch /var/data/database.sqlite) && php artisan migrate --force && php -S 0.0.0.0:${PORT:-8000} -t public/
  ```
  On first boot, it initializes `/var/data/database.sqlite`. On subsequent restarts or redeployments, it preserves your saved workouts.

---

## Testing & Quality Assurance

### Run Pest Test Suite
```bash
php artisan test --compact
```
*(47 tests passing with 138 assertions across Auth, Workouts, Biometrics, Goals, Streaks, History, Analytics, Database Export, and Profile).*

### Run Code Formatter
```bash
vendor/bin/pint --format agent
```

---

## License

This application is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
