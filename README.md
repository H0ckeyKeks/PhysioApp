# PhysioApp

PhysioApp is a web application for managing physiotherapy appointments, patient records, and treatment schedules. Built with Symfony and designed for physiotherapy practices.

## Features

### Core Functionality
* **User Management** - Multi-role system (Admin, Therapist, Assistant)
* **Appointment Scheduling** - Interactive calendar with FullCalendar.js
* **Therapist Management** - Appointment scheduling and availability tracking
* **Room Management** - Treatment room booking and conflict prevention
* **Treatment Types** - Configurable therapy services (Kinesiotaping, Fango, etc.)

### Calendar Features
* Weekly/monthly/daily views
* Drag-and-drop appointment creation
* Color-coded appointment status
* German localization
* Responsive design
* Performance optimized with caching (5 min TTL, tag-based invalidation)

### Development Status
⚠️ **Note:** The current calendar implementation is a **prototype** using FullCalendar.js.
Depending on project timeline, this may be replaced with a modern frontend framework for better integration and maintainability.

**Current Implementation:**
- Backend: Symfony 7.3.6 + Doctrine ORM
- Frontend: FullCalendar.js (tattali/calendar-bundle)
- Cache: Symfony TagAwareCache (Filesystem Adapter)

**Potential Future Improvements:**
- Replace FullCalendar.js with modern frontend framework (compatible with Vue.js)

**Decision pending:**
Framework and architecture choice will depend on project scope, timeline and specific feature requirements.

## Tech Stack

* **Framework:** Symfony 7.3.6
* **Database:** PostgreSQL/MySQL
* **Frontend:** Bootstrap 5, FullCalendar.js
* **Assets:** Symfony AssetMapper
* **Authentication:** Symfony Security
* **Cache:** Symfony Cache (TagAwareCache with Filesystem Adapter)

## Installation

### Prerequisites
* PHP 8.4
* Composer
* Symfony CLI (recommended)
* PostgreSQL or MySQL

### Setup Steps

1. **Clone the repository:**
```bash
   git clone 
   cd PhysioApp
```

2. **Install PHP dependencies:**
```bash
   composer install
```
This will automatically install all required bundles (see Dependencies section below)

3. **Configure environment:**
```bash
   cp .env .env.local
   # Edit .env.local with your database credentials
```

4. **Create database and run migrations:**
```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
```

5. **Load fixtures (optional - for development):**
```bash
   php bin/console doctrine:fixtures:load
```

6. **Clear cache:**
```bash
   php bin/console cache:clear
```

7. **Start development server:**
```bash
   symfony serve
   # or
   php -S localhost:8000 -t public
```

8. **Access the application:**
   Open `http://localhost:8000` in your browser

## Dependencies

This project uses the following key Symfony bundles (automatically installed via `composer install`):

* **tattali/calendar-bundle** - Calendar integration
* **symfony/orm-pack** - Doctrine ORM
* **symfony/form** - Form handling
* **symfony/security-bundle** - Authentication & Authorization
* **symfony/asset-mapper** - Asset management
* **symfony/stimulus-bundle** - Stimulus framework
* **symfony/cache** - Performance optimization with tagged cache

For a complete list, see `composer.json`


## Project Structure
```
PhysioApp/
├── assets/                 # Frontend assets (JS, CSS)
│   ├── controllers/        # Stimulus controllers
│   ├── javascript/         # JavaScript files (calendar.js)
│   ├── styles/            # CSS files (app.css, calendar.css)
│   └── vendor/            # Vendor assets (stimulus, etc.)
├── bin/                   # Console executable
├── config/                # Configuration files
├── migrations/            # Database migrations
├── public/                # Web root
│   ├── css/              # Public CSS files (calendar-fix.css)
│   └── index.php         # Entry point
├── src/
│   ├── Controller/       # Controllers (AppointmentController, etc.)
│   ├── DataFixtures/     # Test/demo data
│   ├── Entity/           # Doctrine entities (Appointment, Patient, etc.)
│   ├── EventSubscriber/  # Event subscribers (CalendarSubscriber)
│   ├── Form/             # Form types (AppointmentType, etc.)
│   ├── Repository/       # Database repositories
│   └── Security/         # Security components
├── templates/            # Twig templates
│   ├── appointment/      # Appointment views
│   ├── calendar/         # Calendar views (index.html.twig)
│   ├── dashboard/        # Dashboard views
│   ├── login/           # Login views
│   └── base.html.twig   # Base template
├── tests/                # Unit/functional tests
├── translations/         # Translation files
├── var/                  # Cache, logs
│   ├── cache/
│   └── log/
└── vendor/               # Composer dependencies
```

## Configuration

### Calendar Settings

Calendar behavior can be customized in `assets/javascript/calendar.js`:
- Time format (24h)
- Business hours (8:00 - 18:00)
- Slot duration (default: 10 minutes)
- German localization

### Custom Styling

Calendar styling can be customized in `public/css/calendar-fix.css`

## Development

### Database Migrations

Create a new migration:
```bash
php bin/console make:migration
```

Run migrations:
```bash
php bin/console doctrine:migrations:migrate
```

### Clear Cache
```bash
php bin/console cache:clear
```

### Asset Management

Assets are managed with Symfony AssetMapper. After modifying assets:
```bash
rm -rf public/assets
php bin/console cache:clear
```

## User Roles

* **ROLE_ADMIN** - Full system access
* **ROLE_ASSISTANT** - Appointment and patient management
* **ROLE_THERAPIST** - View and manage own appointments

## Performance & Caching

### Cache Implementation

The application uses Symfony's cache system to optimize calendar event loading:

**Configuration:** `config/packages/cache.yaml`
- **Adapter:** Filesystem (Development)
- **Strategy:** Tagged cache with automatic invalidation
- **TTL:** 5 minutes (backup mechanism)
- **Storage:** `var/cache/dev/pools/app`
