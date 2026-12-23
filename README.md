# CampusConnect — Smart Campus Complaint & Feedback Management System

CampusConnect is a modern, full-stack **Laravel + MySQL** web application designed to streamline campus complaint submission, automatic departmental routing, status tracking, administrative resolution, and real-time analytics.

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13
- **Database:** MySQL 8.x (Eloquent ORM, migrations, foreign keys, indexes, seeders)
- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5.3, Font Awesome 6
- **Charts:** Chart.js 4 (100% live MySQL database aggregates)
- **Security:** Laravel Authentication, bcrypt password hashing, CSRF protection, server-side Form Requests, role-based middleware, and `ComplaintPolicy` authorization

## Project Hierarchy

```text
WT-Project/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   └── ComplaintController.php          # Dept. admin dashboard, complaint management & analytics
│   │   │   ├── Student/
│   │   │   │   └── ComplaintController.php          # Student dashboard, submission (auto-routing) & tracking
│   │   │   ├── SuperAdmin/
│   │   │   │   └── DashboardController.php          # Super admin overview, all complaints, departments & analytics
│   │   │   ├── AttachmentController.php             # Authorized file preview & download
│   │   │   ├── AuthController.php                   # Login, student registration & logout
│   │   │   ├── Controller.php                       # Base controller (includes AuthorizesRequests)
│   │   │   ├── NotificationController.php           # Mark notifications read / read all
│   │   │   ├── PasswordResetController.php          # Forgot password & token-based password reset
│   │   │   └── ProfileController.php                # Profile info & password updates
│   │   ├── Middleware/
│   │   │   └── RoleMiddleware.php                   # Role-based access control middleware
│   │   └── Requests/
│   │       ├── StoreComplaintRequest.php            # Validation for new complaint & attachment
│   │       ├── StoreComplaintResponseRequest.php    # Validation for admin responses
│   │       └── UpdateComplaintStatusRequest.php     # Status validation & mandatory rejection reason
│   ├── Models/
│   │   ├── Complaint.php                            # Complaint model, tracking ID & relationships
│   │   ├── ComplaintCategory.php                    # Category model linked to Department
│   │   ├── ComplaintResponse.php                    # Admin response / remark model
│   │   ├── ComplaintStatusHistory.php               # Activity timeline entry model
│   │   ├── Department.php                           # Department model (4 campus departments)
│   │   └── User.php                                 # User model with roles & helpers
│   ├── Notifications/
│   │   └── ComplaintStatusUpdated.php               # Database notification for status & response updates
│   ├── Policies/
│   │   └── ComplaintPolicy.php                      # Ownership & department-level authorization policy
│   ├── Providers/
│   │   └── AppServiceProvider.php                   # Application bootstrap (Bootstrap 5 pagination)
│   └── Services/
│       └── AnalyticsService.php                     # Live MySQL aggregations for dashboards & Chart.js
├── bootstrap/
│   ├── cache/
│   ├── app.php                                      # Routing, middleware alias ('role') & exception config
│   └── providers.php
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── cache.php
│   ├── database.php
│   ├── filesystems.php
│   ├── logging.php
│   ├── mail.php
│   ├── queue.php
│   ├── services.php
│   └── session.php
├── database/
│   ├── factories/
│   │   └── UserFactory.php
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_12_22_000001_create_departments_table.php
│   │   ├── 2026_12_22_000002_add_role_and_department_to_users_table.php
│   │   ├── 2026_12_22_000003_create_complaint_categories_table.php
│   │   ├── 2026_12_22_000004_create_complaints_table.php
│   │   ├── 2026_12_22_000005_create_complaint_responses_table.php
│   │   ├── 2026_12_22_000006_create_complaint_status_histories_table.php
│   │   └── 2026_12_22_000007_create_notifications_table.php
│   ├── seeders/
│   │   ├── DatabaseSeeder.php                       # Runs all seeders in order
│   │   ├── DepartmentAndCategorySeeder.php          # Seeds 4 departments & 16 categories
│   │   ├── SampleComplaintSeeder.php                # Seeds realistic complaints, responses & timeline
│   │   └── UserSeeder.php                           # Seeds student, dept. admin & super admin accounts
│   └── database.sqlite
├── public/
│   ├── css/
│   │   └── campusconnect.css                        # Custom modern SaaS dashboard styles
│   ├── js/
│   │   └── campusconnect.js                         # Sidebar toggle, alerts & rejection reason logic
│   ├── storage/                                     # Symlink to storage/app/public
│   ├── .htaccess
│   ├── favicon.ico
│   ├── index.php
│   └── robots.txt
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       ├── admin/
│       │   ├── complaints/
│       │   │   ├── index.blade.php                  # Dept. complaints list with search/filter
│       │   │   └── show.blade.php                   # Complaint details, status update & response forms
│       │   ├── analytics.blade.php                  # Dept. Chart.js analytics
│       │   └── dashboard.blade.php                  # Dept. admin dashboard
│       ├── auth/
│       │   ├── forgot-password.blade.php            # Forgot password request view
│       │   ├── login.blade.php                      # Login view
│       │   ├── register.blade.php                   # Student registration view
│       │   └── reset-password.blade.php             # Password reset form view
│       ├── layouts/
│       │   ├── admin.blade.php                      # Departmental administrator layout
│       │   ├── auth.blade.php                       # Authentication layout
│       │   ├── student.blade.php                    # Student portal layout
│       │   └── superadmin.blade.php                 # Super administrator layout
│       ├── partials/
│       │   ├── alerts.blade.php                     # Success, error & validation alerts
│       │   ├── complaint-detail-body.blade.php      # Shared complaint info, attachment, responses & timeline
│       │   ├── stat-cards.blade.php                 # Reusable dashboard stat cards
│       │   ├── status-badge.blade.php               # Complaint status badge
│       │   └── topbar.blade.php                     # Top bar with notifications dropdown
│       ├── profile/
│       │   └── edit.blade.php                       # Profile & password settings
│       ├── student/
│       │   ├── complaints/
│       │   │   ├── create.blade.php                 # Submit complaint form with auto-route preview
│       │   │   ├── index.blade.php                  # Student complaint history
│       │   │   └── show.blade.php                   # Track complaint details & progress
│       │   └── dashboard.blade.php                  # Student dashboard
│       ├── superadmin/
│       │   ├── complaints/
│       │   │   ├── index.blade.php                  # All campus complaints with filters
│       │   │   └── show.blade.php                   # Super admin complaint detail & management
│       │   ├── departments/
│       │   │   └── index.blade.php                  # All departments overview & stats
│       │   ├── analytics.blade.php                  # System-wide Chart.js analytics
│       │   └── dashboard.blade.php                  # Centralized super admin dashboard
│       └── welcome.blade.php                        # Public landing page
├── routes/
│   ├── console.php
│   └── web.php                                      # All public, student, admin & super admin routes
├── storage/
│   ├── app/
│   │   ├── private/                                 # Private complaint attachments storage
│   │   └── public/
│   ├── framework/
│   └── logs/
├── tests/
│   ├── Feature/
│   │   ├── CampusConnectTest.php                    # End-to-end feature tests (RBAC, routing, analytics)
│   │   └── ExampleTest.php
│   ├── Unit/
│   │   └── ExampleTest.php
│   └── TestCase.php
├── .editorconfig
├── .env                                             # Local environment & MySQL config
├── .env.example
├── .gitattributes
├── .gitignore
├── .npmrc
├── AGENTS.md
├── artisan
├── CLAUDE.md
├── composer.json
├── composer.lock
├── package.json
├── phpunit.xml
├── README.md
└── vite.config.js
```

## Key Features

### 1. Three Role-Based Portals
- **Student Portal (`/student/*`)**
  - Public student registration, login, logout, and profile management
  - Submit complaints with optional supporting image/document attachment (JPG, PNG, WEBP, PDF, DOC, DOCX up to 5 MB)
  - Automatic department routing based on selected category (students cannot manually override the department)
  - Unique tracking ID generation (`CC-YYYY-XXXXXX`)
  - Search, filter by category/status, sort, pagination, status badges, response history, and activity timeline
  - Strict privacy: students can only view their own complaints and attachments
- **Departmental Administrator Portal (`/admin/*`)**
  - Dedicated dashboards for all four departments:
    1. Cafeteria Administration
    2. Library Administration
    3. Laboratory / IT Administration
    4. Teaching / Academic Administration
  - No public admin registration
  - Strict isolation: each administrator can only view, respond to, update, or download attachments for complaints routed to their assigned department (enforced server-side via middleware & policy)
  - Status management (`Pending`, `In Progress`, `Resolved`, `Rejected`) with mandatory rejection reason when rejecting
  - Department-specific Chart.js analytics
- **Super Administrator Portal (`/superadmin/*`)**
  - Centralized oversight across all four departments
  - Search & filter by department, category, status, and date range
  - Department performance comparison table with live resolution rates
  - System-wide interactive Chart.js analytics:
    - Bar chart: Complaints received by department
    - Doughnut chart: Complaint distribution by status
    - Line chart: Complaints received over time (last 6 months)
    - Bar chart: Department-wise resolved complaints

### 2. Automatic Complaint Routing
| Category Group | Automatically Assigned Department |
| --- | --- |
| Poor food quality/hygiene, High food prices, Limited food variety, Unprofessional staff behaviour | Cafeteria Administration |
| Outdated books, Librarian availability, Opening/closing hours, Insufficient seating | Library Administration |
| Non-functional computers, Internet connectivity, Projector issues, Missing software | Laboratory / IT Administration |
| Teachers arriving late, Missing lecture notes, Inadequate topic explanation, Classroom discipline | Teaching / Academic Administration |

### 3. Additional Features
- Forgot Password & token-based Password Reset (`/forgot-password`, `/reset-password/{token}`; reset links write to `storage/logs/laravel.log` when `MAIL_MAILER=log`)
- Database-backed in-app notifications when complaint status changes or new complaints/responses are posted
- Full complaint status activity timeline with timestamps and actor tracking
- Secure attachment storage on the private `local` disk with policy-authorized preview and download endpoints
- Responsive Bootstrap 5 SaaS interface for desktop, tablet, and mobile

## Installation Instructions

1. **Clone or open the project directory**
   ```bash
   cd C:\laragon\www\WT-Project
   ```

2. **Install PHP dependencies (if not already installed)**
   ```bash
   composer install
   ```

3. **Configure environment (`.env`)**
   Ensure MySQL settings point to your database:
   ```env
   APP_NAME=CampusConnect
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=wt-project
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate app key (if empty)**
   ```bash
   php artisan key:generate
   ```

5. **Run migrations & seeders**
   ```bash
   php artisan migrate --seed
   ```

6. **Create storage symlink**
   ```bash
   php artisan storage:link
   ```

7. **Start the local development server**
   ```bash
   php artisan serve
   ```
   Open [http://localhost:8000](http://localhost:8000) in your browser.

## Demo Accounts

> **Security Notice:** These credentials are for local development and demonstration only. Change all default passwords before deploying to production.

| Role | Email | Password |
| --- | --- | --- |
| Student | `student@campusconnect.com` | `password123` |
| Cafeteria Administrator | `cafeteria@campusconnect.com` | `password123` |
| Library Administrator | `library@campusconnect.com` | `password123` |
| Laboratory / IT Administrator | `lab@campusconnect.com` | `password123` |
| Teaching / Academic Administrator | `teaching@campusconnect.com` | `password123` |
| Super Administrator | `superadmin@campusconnect.com` | `password123` |

## Testing

Run the automated feature test suite:

```bash
php artisan test
```
