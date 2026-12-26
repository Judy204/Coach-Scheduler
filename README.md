# 🎯 Coach Scheduler

A small full-stack web app for managing coaches and classes at a sports/training facility — add classes and coaches, assign a coach to a class, browse a coach's schedule, and manage class rosters. Built with vanilla PHP (custom MVC pattern) and MySQL via PDO.

![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-PDO-4479A1?logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green)

## Features

- **Class management** — add classes (ID, name, day, time), view all classes in a paginated table, delete classes
- **Coach management** — add coaches (ID, name, phone, email)
- **Assignment** — assign an available (unassigned) coach to a class; view all classes taught by a given coach; unassign a class from a coach
- **Reassignment** — change or remove the coach on an already-assigned class
- Server-side validation (required fields, duplicate ID checks) and user feedback messages on every form
- All output escaped with `htmlspecialchars()`; all queries use parameterized PDO statements — no string-concatenated SQL anywhere in the app

## Architecture

The app follows a lightweight MVC split:

```
coach-scheduler/
├── model/
│   └── model.php          # All PDO/database access — the only file that talks to MySQL
├── controller/
│   ├── controller.php     # Domain objects (Classe, Coach) + Controller class wrapping model calls
│   └── initSession.php    # Bootstraps a single Controller instance per request
├── views/
│   ├── index.php           # Main menu
│   ├── addClass.php
│   ├── addCoach.php
│   ├── assignCoach.php
│   ├── classesByCoach.php
│   ├── allClasses.php
│   ├── deleteClass.php
│   ├── modifyCoach.php
│   └── partials/           # Shared header/footer
├── assets/
│   └── style.css
├── schema.sql              # Database + sample data
└── README.md
```

**Data flow:** View → Controller method → Model function → MySQL. Views never query the database directly, and the model layer never touches `$_POST`/`$_GET` or emits HTML — a strict separation of concerns.

## Getting started

Requirements include PHP 7.4+ with PDO MySQL and MySQL.

1. Create the database with an administrative account.
   ```bash
   mysql -u root -p < schema.sql
   ```
2. Create a dedicated MySQL application account with SELECT, INSERT, UPDATE and DELETE privileges on `coach_scheduler.*`. Do not use the root account. Set `COACH_DB_USER` and `COACH_DB_PASSWORD` in the web server environment. Optional `COACH_DB_HOST` and `COACH_DB_PORT` default to `localhost` and `3308`.
3. Generate a password hash using PHP's `password_hash` with `PASSWORD_DEFAULT`, and set the resulting hash as `COACH_ADMIN_PASSWORD_HASH` in the web server environment. Keep the password and configuration out of source control.
4. From the repository root, start the local development server.
   ```bash
   php -S localhost:8000 -t views
   ```
5. Open `http://localhost:8000/login.php` and sign in with the administrator password.

For deployment, use HTTPS and configure the web server to rate-limit sign-in attempts. Ensure the PHP process receives the environment variables through protected server configuration. The application refuses to connect without a non-root database account and password.

## Why this project

This started as a university project on the mini-MVC pattern and and then I rebuilt it into a standalone project to demonstrate:
- Clean separation between presentation, business logic, and data access
- Safe database access with prepared statements throughout
- Practical relational modeling (a nullable foreign key models the "a class may or may not have a coach" relationship, replacing an in-memory array-of-arrays approach)

## Possible next steps

- Add class search/filter by day or coach
- Add unit tests for the model layer
- Migrate the front end to a lightweight component framework
