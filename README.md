# My Wedding Planner

A simple wedding planning web application built with PHP and MySQL, designed to manage users, bookings, services, and ratings.

## Features

- User profiles
- Wedding service packages
- Booking management
- Service ratings and feedback

## Requirements

- XAMPP (Apache + MySQL)
- PHP (via XAMPP)
- Web browser

## Database Setup

1. Start **Apache** and **MySQL** in XAMPP.
2. Open **phpMyAdmin** in your browser (usually `http://localhost/phpmyadmin`).
3. Import the `database.sql` file:
   - Click **Import**.
   - Choose `database.sql` from `c:/xampp/htdocs/My_Wedding_Planner/`.
   - Click **Go** to run the script.
4. This will create the `wedding_planner` database with the following tables:
   - `users`
   - `bookings`
   - `services`
   - `ratings`

## Project Structure

- `weddingplanner.sql` – original database schema script
- `database.sql` – database import script for phpMyAdmin
- `README.md` – project documentation
- Other PHP / frontend files – application logic and UI

## Running the App

1. Place the project folder inside `c:/xampp/htdocs/` (already done if you are reading this here).
2. Ensure the database is created by importing `database.sql`.
3. In your browser, go to something like:
   - `http://localhost/My_Wedding_Planner/`
4. Use the app to register users, create bookings, manage services, and leave ratings.

## Notes

- Update database credentials in your PHP config file (if needed) to match your local MySQL username/password (default: `root` with no password in XAMPP).
- Extend the schema and code as needed (e.g., more tables for venues, vendors, payments, etc.).
