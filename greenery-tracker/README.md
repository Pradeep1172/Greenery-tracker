# Greenery Tracker

**Tree Plantation and Greenery Tracker for Communities** — a Laravel (Blade-only) web application connecting community leaders, environmental organizations, and citizens for tree plantation initiatives.

## Features

- **User registration** with roles: Proposer (Community Leader / Environmental Organization) or Citizen (Volunteer)
- **Admin validation** — new accounts stay pending until an administrator approves or rejects them
- **Plantation events** — approved proposers create and manage tree planting drives
- **Event discovery** — approved citizens browse and filter events by city, state, tree type, and planting date range
- **Volunteer signup** — citizens join events with optional notes and capacity limits
- **Professional UI** — Bootstrap 5, custom green theme, no React/Vue (Blade templates only)

## Requirements

- PHP 8.2+
- Composer
- MySQL (XAMPP/WAMP/Laragon with **phpMyAdmin**)
- Apache/Nginx (or `php artisan serve`)

## Setup (phpMyAdmin + Laravel)

### 1. Create the database

1. Open **phpMyAdmin** (e.g. `http://localhost/phpmyadmin`).
2. Create a database named `greenery_tracker` (collation: `utf8mb4_unicode_ci`).

### 2. Install dependencies

```bash
cd greenery-tracker
composer install
copy .env.example .env
php artisan key:generate
```

### 3. Configure `.env`

```env
DB_DATABASE=greenery_tracker
DB_USERNAME=root
DB_PASSWORD=
```

Adjust `DB_PASSWORD` if your MySQL user has a password.

### 4. Run migrations and seed demo data

```bash
php artisan migrate --seed
```

### 5. Start the application

```bash
php artisan serve
```

Visit: **http://127.0.0.1:8000**

For XAMPP, point the document root to `greenery-tracker/public` instead.

## Demo accounts (after seeding)

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@greenerytracker.com | password |
| Proposer (Community) | leader@greenvalley.org | password |
| Proposer (Environmental) | contact@ecoroots.org | password |
| Citizen | priya@example.com | password |
| Pending (for admin demo) | pending@example.com | password |

## Project structure

```
app/Http/Controllers/     # Auth, events, dashboard, admin
app/Http/Middleware/      # Approved, proposer, admin guards
app/Models/               # User, PlantationEvent, EventParticipation
database/migrations/      # MySQL schema
resources/views/          # Blade templates (layouts, events, admin)
routes/web.php            # All routes
public/css/greenery.css   # Custom theme
```

## User flows

1. **Register** → wait for admin approval → log in after approval.
2. **Proposer** → Dashboard → My Events → create/edit plantation events.
3. **Citizen** → Events → filter by location/type/dates → join as volunteer.
4. **Admin** → Admin panel → approve/reject users → view all events.

## License

MIT — for educational and community use.
