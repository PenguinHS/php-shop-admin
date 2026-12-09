# PHP Shop with Admin Panel

A small online-shop website with a back end, built with **PHP, MySQL and Bootstrap 5** using the **MVC pattern** (models, views, controllers).

## Features
- Public home page with a product carousel
- Admin area to **create, read, update and delete** products and categories
- User registration form and a users list
- Separate `models/`, `views/` and `controllers/` folders

## Run it locally
1. Install a local server stack (MAMP, XAMPP or similar) with PHP and MySQL
2. Create a database named `hrant_safaryan` and import `database.sql`
3. Put the project in the server's web root and open `index.php`
4. Database settings (host, user, password) are in the files in `models/`. Change them to match your setup

## Known limitations (what I would fix next)
This was a course project from May 2024, so security was not the focus. Things I know should be improved:
- SQL queries are built from strings. They should use **prepared statements** to prevent SQL injection
- Passwords are stored as plain text. They should be hashed with `password_hash()`
- Database credentials are hard-coded in every model. They should live in one config file outside version control
- There is no login or access control on the admin pages

## Project info
Built in May 2024 as the final project of the TUMO "Web with back end" course.

Author: Hrant Safaryan
