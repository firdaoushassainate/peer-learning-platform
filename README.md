# Peer Learning Platform

A Laravel-based web application that connects students and makes academic collaboration easier through student-led revision sessions, requests for academic support, and shared learning resources.

## Overview

Students often have complementary strengths: one student may understand a topic that another is struggling with. This platform provides a structured way for students to offer revision sessions, request help with specific topics, and discover useful learning resources organized by academic subject. Administrators oversee the catalog, sessions, requests, and video resources.

The application supports separate student and administrator experiences. Its current interface is primarily in French.

## Project motivation

At ENSIAS (École Nationale Supérieure d'Informatique et d'Analyse des Systèmes), the Association des Élèves Ingénieurs (ADEI) organizes peer-led revision sessions in which students help one another understand academic concepts and prepare for exams.

Inspired by this real-world initiative, the Peer Learning Platform was designed to simplify the organization of revision sessions, centralize learning resources, and make academic support more accessible. It translates an existing student-led practice into a structured digital solution while promoting a collaborative learning culture.

## Features

### Student experience

- Register, sign in, and manage account information.
- View upcoming revision sessions and available subjects from a personalized dashboard.
- Browse subjects and filter them by academic program and year.
- Propose a peer-led revision session with a subject, date, time, duration, location, and description.
- Discover sessions and filter them by subject, status, or date.
- Submit requests for help with a topic and track their review status.
- Access video-learning resources associated with individual subjects.

### Administrator experience

- Monitor student, session, subject, and pending-request counts from a dedicated dashboard.
- Create, edit, and remove academic subjects.
- Review sessions, update their status, and remove them when necessary.
- Accept or decline student help requests.
- Manage subject-linked video resources.

## Technology stack

| Layer | Technologies |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12 |
| Frontend | Blade templates, Tailwind CSS, Alpine.js |
| Build tooling | Vite, npm |
| Authentication | Laravel authentication scaffolding |
| Data access | Eloquent ORM, relational database migrations |
| Local database | SQLite for local use and tests |
| Testing | PHPUnit and Laravel feature tests |

## Architecture

The application uses Laravel's Model–View–Controller (MVC) architecture:

- **Models** define the data entities and their relationships through Eloquent.
- **Controllers** process requests, validate inputs, and coordinate business operations.
- **Views** render the student and administrator interfaces using Blade.
- **Routes and middleware** determine available actions and differentiate student and administrator access.
- **Migrations** define the relational database schema.

The core data model includes users, subjects (`matieres`), revision sessions (`seances`), help requests (`demandes`), and subject-linked video resources (`liens_videos`). A user can propose sessions and submit requests, while each session and video resource is associated with a subject.

## Screenshots

These views show the running application with fictional demo records.

### Student dashboard

![Student dashboard with upcoming sessions and subject shortcuts](docs/screenshots/student-dashboard.png)

| Subject catalog | Revision sessions |
| --- | --- |
| ![Subjects by program and year](docs/screenshots/subjects.png) | ![Revision sessions with dates and venues](docs/screenshots/revision-sessions.png) |

### Help requests

![Student help requests and review status](docs/screenshots/help-requests.png)

### Administrator dashboard

![Administrator dashboard with activity counts and moderation links](docs/screenshots/administrator-dashboard.png)

## Getting started

### Prerequisites

Use PHP 8.2 or newer with Laravel's required extensions and PDO SQLite, Composer 2, Node.js 22.12+ and npm. The local setup was checked with PHP 8.2.12 and Node.js 24.17.0.

### Local installation

Start in the project root with a fresh checkout. Keep an existing private environment file if you already have one.

```bash
composer install
npm ci
npm run build -- --configLoader native
php -r "file_exists('.env') || copy('.env.example', '.env');"
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate
```

The example configuration uses SQLite and Laravel's default database path. Leave DB_DATABASE unset. Fresh SQLite databases use the final program list at creation time. The two later MySQL column changes are skipped on SQLite. The MySQL path has not been verified.

### Optional demo

Before registering users, set DEMO_STUDENT_PASSWORD and DEMO_ADMIN_PASSWORD in your private .env to distinct, randomly generated values of 16–64 ASCII characters. Keep APP_ENV set to local. Run the following once on an empty migrated database.

```bash
php artisan config:clear
php artisan db:seed
```

Sign in as `student@example.test` or `admin@example.test` using the corresponding local value. The seeder creates six students, one administrator, six subjects, six sessions and five requests. It refuses to overwrite existing users or subjects.

### Run and test

```bash
php artisan test
php artisan serve
```

Open [the sign-in page](http://127.0.0.1:8000/login). The tests use an in-memory SQLite database. Build the frontend first so the Blade views can load Vite's manifest.

## Project structure

```text
app/
  Http/Controllers/    # Request handling and application logic
  Http/Middleware/    # Access control
  Models/             # Eloquent data models
  Policies/           # Authorization rules
database/
  factories/          # Test data factories
  migrations/         # Database schema
  seeders/            # Local development data setup
resources/
  views/              # Blade interfaces
  css/                # Styles
  js/                 # Frontend assets
routes/               # Application and authentication routes
tests/                # Feature and unit tests
```

## Development status

This is a collaborative web development prototype focused on peer-to-peer academic support. Further work includes broader browser testing and verification on MySQL.

## Authors

Developed collaboratively by:

- [Firdaous Hassainate](https://github.com/firdaoushassainate) — Co-developer
- [Nour Dou-Tayeb](https://github.com/nur0106) — Co-developer

