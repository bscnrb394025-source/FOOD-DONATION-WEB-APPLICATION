CREATE DATABASE IF NOT EXISTS food_donation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE food_donation;

-- For Laravel, prefer: php artisan migrate --seed
-- This SQL mirrors the project's database design:
-- users -> donors/recipients -> donations -> requests -> matches
-- users -> notifications
