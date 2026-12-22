# CampusConnect — Smart Campus Complaint & Feedback Management System

CampusConnect is a modern, full-stack **Laravel + MySQL** web application designed to streamline campus complaint submission, automatic departmental routing, status tracking, administrative resolution, and real-time analytics.

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13
- **Database:** MySQL 8.x (Eloquent ORM, migrations, foreign keys, indexes, seeders)
- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5.3, Font Awesome 6
- **Charts:** Chart.js 4 (100% live MySQL database aggregates)
- **Security:** Laravel Authentication, bcrypt password hashing, CSRF protection, server-side Form Requests, role-based middleware, and `ComplaintPolicy` authorization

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
