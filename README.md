# Personal Blog

A Laravel-based personal blog application for creating and managing posts, categories, and users. Includes authentication, admin controls, database migrations, and frontend assets built with Vite + Tailwind.

## Tech Stack

- Framework: Laravel (PHP)
- Languages: PHP, Blade (views), JavaScript, CSS
- Build: Vite, Tailwind CSS
- Testing: Pest / PHPUnit

## Key Features

- Authentication: Registration, login, password reset, and profile management.
- Authorization: Admin users via `is_admin` column for gated actions.
- Content: CRUD posts and category management.
- Media: Public storage for uploaded assets (`php artisan storage:link`).
- Migrations & Seeders: Database schema and initial data included.

## Requirements

- PHP 8.1+ (confirm with `composer.json`)
- Composer
- Node.js + npm (or yarn)
- Database: MySQL, MariaDB, or SQLite
- (Local dev) Laragon, Valet, Homestead, or Docker recommended

## Quick Setup

1. Clone and enter project:

   ```bash
   git clone <repo-url> personal-blog
   cd personal-blog
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Install JS dependencies:

   ```bash
   npm install
   ```

4. Copy environment file:

   - Unix/macOS:

     ```bash
     cp .env.example .env
     ```

   - Windows (PowerShell):

     ```powershell
     Copy-Item .env.example .env
     ```

5. Generate app key:

   ```bash
   php artisan key:generate
   ```

6. Configure database in `.env`.
7. Run migrations and seeders:

   ```bash
   php artisan migrate --seed
   ```

8. Create storage symlink:

   ```bash
   php artisan storage:link
   ```

9. Build assets (dev):

   ```bash
   npm run dev
   ```

   Build assets (production):

   ```bash
   npm run build
   ```

10. Serve the app:

    ```bash
    php artisan serve
    ```

    Or use Laragon / Valet / Docker as preferred.

## Environment Variables

Essential keys:

- `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_URL`
- `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- Mail and third-party credentials as needed.

Example DB snippet:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=personal_blog
DB_USERNAME=root
DB_PASSWORD=
```

## Database & Migrations

- Migrations included for users, cache, jobs, categories, posts, and adding `is_admin`.
- Models: `User`, `Post`, `Category` in `app/Models/`.

## Routes & Views

- Routes: [routes/web.php](routes/web.php) and [routes/auth.php](routes/auth.php)
- Blade views and components: [resources/views](resources/views)
- Frontend entry: [resources/js/app.js](resources/js/app.js)
- Tailwind config: `tailwind.config.js`

## Testing

Run tests:

```bash
php artisan test
# or
./vendor/bin/pest
```

## Common Artisan Commands

- `php artisan migrate`
- `php artisan migrate:rollback`
- `php artisan db:seed`
- `php artisan cache:clear`
- `php artisan queue:work`

## Project Structure (high level)

- `app/` — Controllers, Models, Middleware
- `config/` — Config files
- `database/` — Migrations, Factories, Seeders
- `public/` — Web root
- `resources/` — Views, CSS, JS
- `routes/` — Route definitions
- `tests/` — Automated tests

## Development Notes

- Auth scaffolding and routes live in [routes/auth.php](routes/auth.php).
- Seed a user with `is_admin = 1` to create an admin account.
- Ensure `storage/` and `bootstrap/cache` are writable.

## Contributing

- Fork the repo, create a feature branch, run tests, and submit a PR.
- Follow PSR and Laravel conventions.

## License

- MIT (see repository LICENSE or adapt as required).

## Maintainers / Contact

- Open issues in the repository for questions or feature requests.


