# Training Institute Management

A Week 1 Laravel application for managing students and courses. The resources are
independent for now; course enrollment and authentication are future workshop work.

## Requirements

- PHP 8.2 or newer with PDO MySQL
- Composer
- MySQL

## Local setup

1. Install PHP dependencies:

   ```sh
   composer install
   ```

2. Create your local environment file and application key:

   ```sh
   cp .env.example .env
   php artisan key:generate
   ```

3. Create a MySQL database named `WorkshopDB`, then set `DB_HOST`, `DB_PORT`,
   `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.

4. Create the tables and start the application:

   ```sh
   php artisan migrate
   php artisan serve
   ```

5. Visit <http://127.0.0.1:8000>. Students are at `/students`; courses are at
   `/courses`.

## Features

- Full student and course CRUD using Laravel resource routes, Eloquent, Blade,
  CSRF-protected forms, and server-side validation
- Unique student email addresses, nullable address/date of birth, and course
  difficulty/availability validation
- Search, course filters, and 10-record pagination
- Responsive layouts and validation/flash feedback

This workshop deliberately keeps students and courses independent. Enrollment
relationships, authentication, API endpoints, asynchronous UI updates, and device
APIs are outside this first CRUD milestone.

The application targets Laravel 12. Install dependencies and run the test suite
with a PHP 8.2+ CLI:

```sh
php artisan test
```
