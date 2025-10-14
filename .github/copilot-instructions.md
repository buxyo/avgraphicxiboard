# Copilot Instructions for the avgraphicx/iboard Codebase

## Overview
This codebase is a Laravel-based web application designed for managing and visualizing data. It integrates WordPress components and custom Laravel features to provide a robust platform for data-driven applications. The project structure follows Laravel conventions but includes additional integrations and customizations.

## Architecture
- **Laravel Framework**: The core of the application, handling routing, middleware, and database interactions.
  - Key directories: `app/Http/Controllers`, `app/Models`, `routes/`
- **WordPress Integration**: Located in `public/red/`, this section includes WordPress files for additional CMS capabilities.
- **Frontend Assets**: Managed using Vite, with source files in `resources/assets/` and `resources/js/`.
- **Database**: Migrations and seeders are in `database/migrations/` and `database/seeders/`.

## Developer Workflows
### Build
- Use Vite for asset bundling:
  ```bash
  npm run dev
  ```
- For production builds:
  ```bash
  npm run build
  ```

### Testing
- Run PHPUnit tests:
  ```bash
  ./vendor/bin/phpunit
  ```
- Feature and unit tests are located in `tests/Feature/` and `tests/Unit/`.

### Debugging
- Use Laravel's built-in debugging tools like `dd()` and `dump()`.
- Logs are stored in `storage/logs/`.

## Project-Specific Conventions
- **Controller Organization**: Controllers are grouped by feature in `app/Http/Controllers/`.
- **Custom Middleware**: Middleware for request handling is in `app/Http/Middleware/`.
- **Database Factories**: Factories for generating test data are in `database/factories/`.

## Integration Points
- **External Libraries**: Managed via Composer (`composer.json`) and NPM (`package.json`).
- **WordPress**: The `public/red/` directory contains WordPress files, including plugins and themes.
- **APIs**: Any API integrations should be documented in the respective service classes in `app/Services/` (if applicable).

## Examples
- **Routing**: Defined in `routes/web.php` for web routes and `routes/console.php` for CLI commands.
- **Model Usage**: Example in `app/Models/User.php`.
- **Seeding Data**: Example in `database/seeders/DriversTableSeeder.php`.

## Notes
- Follow Laravel's [official documentation](https://laravel.com/docs) for framework-specific questions.
- Ensure compatibility with the WordPress components in `public/red/` when making changes.

## Contribution Guidelines
- Adhere to the Laravel coding standards.
- Test all changes thoroughly using PHPUnit.
- Document any new features or changes in this file.

---

Feel free to update this file as the project evolves.