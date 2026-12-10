# Training Center Platform

Live demo: http://courses-fr.xo.je

A training center website and management system built with Laravel and MySQL. It has a public site for visitors and a protected dashboard for admins.

## Features

- Public pages: home, courses, course details, about, contact
- Student registration and login
- Admin dashboard protected by a custom IsAdmin middleware
- Course management: create, edit, delete and search
- Student management: create, edit and delete
- Light and dark mode, with the choice saved in the browser
- Responsive layout that works on mobile

## Tech stack

- Laravel (PHP 8)
- MySQL
- Bootstrap 5
- Blade templates

## Getting started

git clone https://github.com/FilopaterRaafat/courses-fr.git
cd courses-fr
composer install
cp .env.example .env
php artisan key:generate

Then create a MySQL database, set the DB_ variables in .env, and run:

php artisan migrate --seed
php artisan serve

## Admin access

New accounts are normal students. To make an account an admin, set is_admin = 1 for that user in the users table.

## Author

Filopater Raafat
LinkedIn: https://www.linkedin.com/in/filopater-raafat-61664b20b
