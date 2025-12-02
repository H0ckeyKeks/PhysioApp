# PhysioApp

PhysioApp is a web application for managing physiotherapy appointments, patient records, and treatment schedules. Built with Symfony and designed for physiotherapy practices.

## Features

### Core Functionality
* **User Management** 
  - Multi-role system (Admin, Therapist, Assistant)
  - Admin panel for user registration
  - Password policy enforcement (min 14 characters)
  - Forced password change on first login
  - Role-based access control

* **Password change workflow:**
  - LoginSuccessHandler checks `mustChangePassword` flag after login
  - Automatic redirect to `\change-password` if required
  - Current password validation before allowing change
  - Role-based redirect after successful password update

* **Patient Management:**
  * Complete CRUD operations (Create, Read, Update, Delete)
  * Duplicate detection (nae + date of birth)
  * CSRF-protected delete operations

* **Invoice Management**
  * Complete billing system
  * Automatic invoice number generation (format: RE-YYYY-NNN)
  * AJAX-based prescription filtering by selected patient
  * Amount calculation from prescription costs
  * Status tracking (offen, gemahnt, bezahlt) with color-coded badges
  * Invoice details with prescription information
  * Status change workflow without modifying invoice data (GoBD-Compliance)

* **Therapy Report Management**
  * Comprehensive therapy documentation
  * AJAX-based patient and treatment selection
  * Documentation (treatment process, goals, findings)
  * Therapist notes and recommendations

* **Appointment Scheduling**
  * Interactive calendar with FullCalendar.js
  * Therapist assignment
  * Room booking
  * Treatment type selection
  * Conflict detection
  * 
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

### Admin Features 
* **User Management Dashboard**
    - Overview table with ID, username, role, last login, password status
    - Color-coded role badges (Admin, Therapist, Assistant)
    - CRUD operations (Create, Read, Update, Delete)
    - Confirmation modal before user deletion
    - CSRF-protected delete operations
* **User Registration** - Create new users with role assignment
* **User Editing** - Modify user details and roles
* **Form Validation** - Username (min 5 chars), password requirements
* **Automatic Setup** - Practice assignment, password hashing
* **Flash Messages** - User feedback for all actions

### Invoice Features
* **Dynamic Prescription Filtering** - AJAX-based filtering shows only prescriptions for selected patient
* **Automatic Invoice Numbers** - Sequential numbering (RE-2025-001, RE-2025-002, etc.)
* **Status Management** - Dropdown for status changes (offen → gemahnt → bezahlt)
* **Color-Coded Status Badges** - Visual status indicators (orange/red/green)
* **Prescription Integration** - Link invoices to prescriptions with automatic cost calculation
* **Invoice Details View** - Complete overview with patient, prescription, and payment information
* **Compliance-Friendly** - Invoices immutable after creation, only status changeable
* **PDF Generation** - Professional, printable invoices with:
  * Practice header with contact information
  * Recipient address
  * Patient and insurance details
  * Prescription details (diagnosis, treatment type, costs)
  * Notes section
  * Total amount highlighted
  * Automatic footer on every page
  * wkhtmltopdf rendering

### Therapy Report Features
* **Patient Selection** - AJAX-based patient dropdown
* **Treatment Selection** - dynamic filtering of treatment by selected patient
* **CRUD-Operations** - Create, view, edit, delete therapy reports
* **PDF Generation** - Professional, printable therapy reports with:
* Practice header with contact information
* Patient details
* Treatment and Prescription details (type, prescription date, prescription type)
* Report section
* Automatic footer on every page
* wkhtmltopdf rendering

### Development Status
⚠️ **Note:** The current calendar implementation is a **prototype** using FullCalendar.js.
Depending on project timeline, this may be replaced with a modern frontend framework for better integration and maintainability.

**Current Implementation:**
- Backend: Symfony 7.3.6 + Doctrine ORM
- Frontend: Bootstrap 5, Twig templates
- Calendar: FullCalendar.js (tattali/calendar-bundle)
- Cache: Symfony TagAwareCache (Filesystem Adapter)
- Forms: Symfony Form Component
- AJAX: Fetch API for asynchronous communication

**Potential Future Improvements:**
- Replace FullCalendar.js with modern frontend framework (compatible with Vue.js)
- PDF generation for therapy reports
- When creating appointments, check whether the maximum number of appointments per prescription has been exceeded / reached

**Decision pending:**
Framework and architecture choice will depend on project scope, timeline and specific feature requirements.

## Tech Stack

* **Framework:** Symfony 7.3.6
* **Database:** PostgreSQL/MySQL
* **Frontend:** Bootstrap 5, Twig, FullCalendar.js, Fetch API for AJAX requests
* **Planned:** Vue.js integration (symfony/ux-vue)
* **Assets:** Symfony AssetMapper, Webpack Encore (for Vue)
* **Authentication:** Symfony Security with password hashing
* **Cache:** Symfony Cache (TagAwareCache with Filesystem Adapter)
* **ORM Pattern:** Rich Domain Model with constructor validation

## Installation

### Prerequisites
* PHP 8.4
* Composer
* Node.js & npm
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

3. **Install wkhtmltopdf:**
* Ubuntu/Debian:
```bash
  sudo apt-get update
  sudo apt-get install wkhtmltopdf
```
* macOS:
```bash
  brew install wkhtmltopdf 
```
*Windows:
- Download from: https://wkhtmltopdf.org/downloads.html
- Install to `C:\Program Files\wkhtmltopdf`

4. **Configure wkhtmltopdf path:
* Edit `config/packages/knp_snappy.yaml`:
* ```yaml
  knp_snappy:
    pdf:
        enabled: true
        binary: 'wkhtmltopdf' # or full path 'C:/Program Files/wkhtmltopdf/bin/wkhtmltopdf.exe'
* ```

5. **Install JavaScript dependencies:**
```bash
   npm install
```

6. **Configure environment:**
```bash
   cp .env .env.local
   # Edit .env.local with your database credentials
```

7. **Create database and run migrations:**
```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
```

8. **Load fixtures (optional - for development):**
```bash
   php bin/console doctrine:fixtures:load
```
**Default test users:**
- Admin: Michael Bauer / administrator
- Therapists: T. Hoffmann / 123456789 (and 3 more)
- Assistants: P. Meyer / password123 (and 3 more)

9. **Compile assets:**
```bash
   npm run dev
   # or for watching changes:
   npm run watch
```

10. **Clear cache:**
```bash
   php bin/console cache:clear
```

11. **Start development server:**
```bash
   symfony serve
   # or
   php -S localhost:8000 -t public
```

12. **Access the application:**
    Open `http://localhost:8000` in your browser

## Dependencies

This project uses the following key Symfony bundles (automatically installed via `composer install`):

* **tattali/calendar-bundle** - Calendar integration
* **symfony/orm-pack** - Doctrine ORM
* **symfony/form** - Form handling
* **symfony/security-bundle** - Authentication & Authorization
* **symfony/asset-mapper** - Asset management
* **symfony/webpack-encore-bundle** - Asset compilation
* **symfony/ux-vue** - Vue.js integration (planned)
* **symfony/stimulus-bundle** - Stimulus framework
* **symfony/cache** - Performance optimization with tagged cache
* **symfony/validator** - Form validation
* **symfony/password-hasher** - Secure password hashing
* **knplabs/knp-snappy-bundle** - PDF generation (requires wkhtmltopdf)

### JavaScript Dependencies (npm)
* **@symfony/webpack-encore** - Asset bundler
* **bootstrap** - CSS framework
* **fullcalendar** - Calendar library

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
│   └── packages/          # Bundle configurations (security.yaml, cache.yaml)
├── migrations/            # Database migrations
├── public/                # Web root
│   ├── css/              # Public CSS files (calendar-fix.css)
│   └── index.php         # Entry point
├── src/
│   ├── Controller/       # Controllers
│   │   ├── Admin/        # Admin controllers (UserController)
│   │   ├── AppointmentController.php
│   │   └── ...
│   ├── DataFixtures/     # Test/demo data
│   ├── Entity/           # Doctrine entities
│   │   ├── User.php      # User entity (with mustChangePassword field)
│   │   ├── Role.php      # Role entity
│   │   ├── Appointment.php
│   │   └── ...
│   ├── EventSubscriber/  # Event subscribers (CalendarSubscriber)
│   ├── Form/             # Form types
│   │   ├── UserType.php  # User registration form
│   │   ├── AppointmentType.php
│   │   └── ...
│   ├── Repository/       # Database repositories
│   └── Security/         # Security components
├── templates/            # Twig templates
│   ├── admin/            # Admin area templates
│   │   └── user/         # User management
│   │       └── new.html.twig  # User registration form
│   ├── patient/            # Patient management views
│   │   └── list.html.twig  # Patient overview
│   │   └── new.html.twig   # Create patient form
│   │   └── ...
│   ├── appointment/      # Appointment views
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

### Security Settings
Security configuration in `config/packages/security.yaml`:
- Password hashing: bcrypt algorithm
- Role hierarchy: ROLE_ADMIN > ROLE_THERAPIST > ROLE_ASSISTANT
- Access control: Route-based role restrictions
- Login: Form-based authentication

### Invoice Settings
Invoice behavior can be customized in `src/Controller/InvoiceController.php`:
- Invoice number format (default: RE-YYYY-NNN)
- Status options (offen, gemahnt, bezahlt)

### PDF Generation Settings
PDF configuration in `config/packages/knp_snappy.yaml`:
- Binary path configuration
- Page margins and formatting
- Footer options (automatic, HTML based)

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

### Creating New Forms

Generate a form type:
```bash
php bin/console make:form
```

### Clear Cache
```bash
php bin/console cache:clear
```

### Asset Management

Assets are compiled with Webpack Encore:
```bash
# Development build
npm run dev

# Watch for changes
npm run watch

# Production build
npm run build
```

After modifying assets:
```bash
php bin/console cache:clear
```

### Available Routes

View all routes:
```bash
php bin/console debug:router
```

Key routes:
- `/login` - User login
- `/overview`- User dashboard
- `/change-password` - Forced password change (new users)
- `/admin` - Admin dashboard with user management
- `/admin/users/new` - User registration (Admin only)
- `/admin/users/{id}/edit` - Edit user
- `/admin/users/{id}/delete` - Delete user (with CSRF protection)
- `/calendar` - Calendar view
- `/patients` - Patient list
- `/patients/new` - Create a new patient
- `/patients/{id}` - View patient details
- `/patients/{id}/edit` - Edit patient
- `/patients/{id}/delete` - Delete patient
- `/invoice` - Invoice list
- `/invoice/new` - Create new invoice
- `/invoice/{id}` - View invoice details
- `/invoice/{id}/status/{status}` - Change invoice status
- `/invoice/prescriptions/{patientId}` - AJAX endpoint for prescription filtering
- `/invoice/{id}/pdf` - Create and print PDF version of invoices
- `/report` - Therapy report list
- `/report/new` - Create new therapy report
- `/report/{id}` - View therapy report details
- `/report/{id}/edit` - Edit therapy report
- `/report/treatments/{patientId}` - AJAX endpoint for treatment filtering
- `/report/{id}/pdf` - Create and print PDF version of therapy reports


## User Roles & Permissions

### ROLE_ADMIN
- Full system access
- User management (create, edit, delete)
- All appointment and patient operations
- Invoice and report management

### ROLE_THERAPIST
- View and manage own appointments
- Limited calendar access
- Invoice and report management

### ROLE_ASSISTANT
- Appointment scheduling
- Calendar view access and managing appointments
- Invoice management

### Security Features
- **Password Policy:** Minimum 14 characters
- **First Login:** Forced password change for new users
- **Password Hashing:** Secure bcrypt algorithm
- **CSRF Protection:** All forms protected
- **Role-Based Access:** Route-level authorization
- **Password Validation:** Current password verification before allowing changes
- **LoginSuccessHandler:** Custom Authentication flow with password checks
- **Modal Confirmations:** Dangerous operations require explicit confirmation

## Performance & Caching

### Cache Implementation

The application uses Symfony's cache system to optimize calendar event loading:

**Configuration:** `config/packages/cache.yaml`
- **Adapter:** Filesystem (Development)
- **Strategy:** Tagged cache with automatic invalidation
- **TTL:** 5 minutes (backup mechanism)
- **Storage:** `var/cache/dev/pools/app`

### Cache Tags
- `appointments` - Calendar events
- Automatic invalidation on create/update/delete operations


## Testing

### Test Users (from fixtures)

**Admin:**
- Username: Michael Bauer
- Password: administrator

**Therapists:**
- T. Hoffmann / 123456789
- M. Weber / ChangeMyPassword
- C. Schulz / OneTwoThree4Five
- L. Fischer / ThisIsN0tAG00dPassword

**Assistants:**
- P. Meyer / password123
- S. Müller / testpassword
- J. Schmidt / testing
- A. Bauer / example

**Note:** All fixture users have `mustChangePassword` set to `false` for easier testing.


## Known Issues & Design Decisions

### Calendar Implementation
The current calendar uses FullCalendar.js via tattali/calendar-bundle. Known limitations:
- Dynamic row height adjustment not possible (workaround: hover effect for time display)
- Simultaneous appointments display overlapping instead of side-by-side
- CSS customization requires JavaScript overrides

These limitations may be addressed by replacing the bundle with a modern frontend framework in future iterations.

### PDF Generation
**Implementation:** Uses wkhtmltopdf via KnpSnappy Bundle for PDF rendering
- modern CSS features (Flexbox, Grid) have limited support
- Table-based layouts recommended for reliability
- requires wkhtmltopdf binary installation

**Alternative considered:**
dompdf was initially considered but replaced due to better CSS support and rendering quality in wkhtmltopdf.


### Password Reset
**Intentional Design Decision:** No self-service password reset implemented.

**Reason:** A password reset without verification (email/SMS) would pose a security risk, as anyone could reset passwords by knowing usernames.

**Solution:** Administrators can reset passwords via the admin dashboard after personal identity verification. This approach is appropriate for small team environments and maintains security through human verification.

**Future Enhancement:** Email-based password reset with token verification can be implemented if SMTP server access becomes available.

### Form Handling - Rich Domain Model
**Design decision:** Patient and Appointment entities use constructor validation with required parameters.

**Implementation:**
- Construct parameters ensure data integrity of each entity
- No `data_class`in FormTypes
- Manual form data extraction: `$form->get('field')->getData()`
- Manual entity creation and updates in controller

**Advantages:**
- Type safety: Entities are always in a valid state
- Database constraints match PHP types (-> no nullable properties)

**Trade-offs:**
- More controller code compared to Symfony form binding
- Manual data conversion needed (for example: DateTime to string for dateofBirth)


### AJAX Implementation
Dynamic form updates use Fetch API for:
- Prescription filtering by patient in invoice creation
- Treatment filtering by patient in report creation

This approach provides a smooth user experience without page reloads


## Contributing
This is an educational project for vocational training (Ausbildung zum Fachinformatiker für Anwendungsentwicklung).