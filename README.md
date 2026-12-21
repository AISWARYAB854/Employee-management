# Employee Management System

Laravel 13 / PHP 8.3+ application with administrator login/logout, employee CRUD, profile photos, department CRUD, search and pagination. Uses Blade views and local CSS; Node.js is not required.

## Setup (Windows / XAMPP)

Open PowerShell in the extracted project directory. Ensure PHP 8.3+, Composer, PDO SQLite and the GD extension are enabled (GD is used by photo tests).

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item database/database.sqlite -ItemType File -Force
```

In `.env`, set `ADMIN_EMAIL` and a strong `ADMIN_PASSWORD`. SQLite is configured by default. Then run:

```powershell
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open the address printed by Artisan and sign in using the ADMIN_EMAIL and ADMIN_PASSWORD you configured. The seed creates four departments and 23 sample employees. Re-running the seed does not reset an existing administrator password. Photos are optional, restricted to JPG/PNG/WebP up to 2 MB, and stored in storage/app/public/profiles.

## MySQL alternative

Create an empty database named `employee_management` in phpMyAdmin. Set these values in `.env` before migrating:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_management
DB_USERNAME=root
DB_PASSWORD=
```

Use the actual credentials of your local database. Run `php artisan config:clear` and `php artisan migrate --seed`. Migrations create the schema, including the foreign key from employees.department_id to departments.id. Departments with assigned employees cannot be deleted.

For Apache, point a virtual host's DocumentRoot at this project's `public` directory, enable mod_rewrite, and allow .htaccess overrides. Avoid serving the project root. For production set APP_DEBUG=false, configure HTTPS and a production database, and provision administrator accounts securely.

## Tests

```powershell
php artisan test --compact
```

Tests use a separate in-memory SQLite database. Coverage includes login/logout, guest protection, CRUD, image replacement/deletion, invalid data, duplicate email, department deletion protection, searching, pagination and escaped output.

## Structure

- app/Models: User (administrators only), Employee, Department
- app/Http/Controllers: authentication and employee/department operations
- resources/views: login, employees, departments, shared layout and pagination
- database/migrations: users, sessions, departments and employees
- database/seeders/DatabaseSeeder.php: administrator and sample data
- routes/web.php: login throttling and authenticated management routes

There is no public account registration. All provisioned User accounts are administrators. Employee records are separate from login accounts. Search matches name, email, phone and department; lists display ten records per page. Age is calculated from date of birth.

The ZIP includes project source, composer.lock, migrations and seeders. Dependencies, local secrets, uploaded images and the local database are excluded; install dependencies and seed your database using the steps above.

This project was generated with AI assistance. It does not satisfy an assignment rule prohibiting AI tools.
