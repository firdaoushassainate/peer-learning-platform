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
| Local database | MySQL (for the current migration scripts) |
| Testing | PHPUnit, Laravel feature and unit test scaffolding |

## Architecture

The application uses Laravel's Model–View–Controller (MVC) architecture:

- **Models** define the data entities and their relationships through Eloquent.
- **Controllers** process requests, validate inputs, and coordinate business operations.
- **Views** render the student and administrator interfaces using Blade.
- **Routes and middleware** determine available actions and differentiate student and administrator access.
- **Migrations** define the relational database schema.

The core data model includes users, subjects (`matieres`), revision sessions (`seances`), help requests (`demandes`), and subject-linked video resources (`liens_videos`). A user can propose sessions and submit requests, while each session and video resource is associated with a subject.

## Getting started

### Prerequisites

- PHP 8.2 or newer, with the required Laravel PHP extensions and MySQL PDO driver
- Composer
- Node.js 20.19+ (20.x) or 22.12+ and npm, compatible with the locked Vite version
- A local MySQL server

### Local installation

Clone the repository and install the dependencies:

```bash
git clone https://github.com/firdaoushassainate/peer-learning-platform.git
cd peer-learning-platform
composer install
npm ci
```

Create a local environment file and generate an application key:

```bash
cp .env.example .env
php artisan key:generate
```

Create a new, empty MySQL database locally. Configure the database connection in your private `.env` file to match your local MySQL instance. For example:

```dotenv
APP_NAME="Peer Learning Platform"
APP_ENV=local
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=peer_learning
DB_USERNAME=your_local_username
DB_PASSWORD=your_local_password
```

Use your own local credentials and never commit the resulting environment file or database contents.

Apply the migrations and build the frontend assets:

```bash
php artisan migrate
npm run build
php artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000) to access the application. Register a new student using fictitious demonstration details. Administrative access and demo records should be configured locally using dedicated test accounts, not shared credentials.

> The current subject migrations use MySQL-specific SQL. Use a clean MySQL database rather than an existing SQLite file. The setup steps have been prepared from the repository configuration and still require an end-to-end local verification.

### Testing

The repository contains PHPUnit-based feature and unit test scaffolding. Tests can be run using:

```bash
php artisan test
```

The test configuration currently uses SQLite in memory, which needs reconciliation with the MySQL-specific migrations. A complete passing test suite has not yet been verified.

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

This is a collaborative web development prototype focused on peer-to-peer academic support. Further work includes improving automated test coverage, validating authorization across all user workflows, and polishing the local demonstration setup.

## Authors

Developed collaboratively by:

- [Firdaous Hassainate](https://github.com/firdaoushassainate) — Co-developer
- [Nour Dou-Tayeb](https://github.com/nur0106) — Co-developer

