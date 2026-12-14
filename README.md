# Food Donation Web Application

Laravel + MySQL + Blade + Bootstrap implementation based on the supplied project design.

## Main modules
- User registration/login with roles: donor, recipient, NGO, administrator
- Donor dashboard and donation CRUD
- Recipient/NGO browsing and requesting donations
- Automatic donor-recipient matching by food type, location, quantity and urgency
- Donation tracking: pledged -> matched -> in_transit -> delivered -> confirmed
- Notifications
- Administrator dashboard and reports
- Role-based authorization
- CSRF protection and Laravel password hashing

## Requirements
- PHP 8.2+
- Composer
- MySQL 8+
- Node.js/npm (only if you want to compile assets)
- XAMPP Apache + MySQL for local development
- VS Code

## Setup
1. Create a Laravel project:
   composer create-project laravel/laravel food-donation-app
2. Copy the files in this package into the matching Laravel project folders.
3. Create a MySQL database named `food_donation`.
4. Copy `.env.example` to `.env` and set:
   DB_DATABASE=food_donation
   DB_USERNAME=root
   DB_PASSWORD=
5. Run:
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
6. Open http://127.0.0.1:8000

## Demo accounts
- Admin: admin@example.com / password
- Donor: donor@example.com / password
- Recipient: recipient@example.com / password
- NGO: ngo@example.com / password

For a real deployment, immediately change these passwords.


## Important Laravel middleware registration
Recent Laravel versions register middleware aliases in `bootstrap/app.php`. Add the `role` alias there:
```php
->withMiddleware(function ($middleware) {
    $middleware->alias([
        'role' => \App\Http\Middleware\RoleMiddleware::class,
    ]);
})
```
Do not overwrite the generated bootstrap/app.php; merge this into it.

## Notes
The supplied report describes users as the parent table and donors/recipients as one-to-one extensions, with donations, requests, matches and notifications as the main data tables. This implementation follows that structure. 
