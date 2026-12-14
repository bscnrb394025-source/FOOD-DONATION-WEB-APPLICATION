# XAMPP setup

1. Install XAMPP with Apache and MySQL.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Use phpMyAdmin to create `food_donation`, or run `CREATE DATABASE food_donation;`.
4. Install Composer and make sure `php` and `composer` work in VS Code Terminal.
5. Create the Laravel project with:
   composer create-project laravel/laravel food-donation-app
6. Copy this package's `app`, `database`, `resources`, `routes` and `docs` folders into the Laravel project.
7. Add the `role` middleware alias according to `bootstrap/app-role-note.txt`.
8. Configure `.env`.
9. Run:
   php artisan migrate:fresh --seed
10. Run:
   php artisan serve
