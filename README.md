# Portfolio Website

Personal portfolio and blog for Rao Moeen Khan, built with PHP, MySQL, HTML, CSS and JavaScript.

## Features

- Home, skills, education and portfolio pages
- Blog with filtering by month
- Login-protected page for writing, previewing and publishing posts
- Separate mobile stylesheets

## Requirements

- PHP 7.4 or later with the `mysqli` and `pdo_mysql` extensions
- MySQL or MariaDB

## Setup

1. Create the database tables:

   ```sh
   mysql -u root -p < database/schema.sql
   ```

2. Create your local settings file, then edit it if your database details differ:

   ```sh
   cp config.example.php config.php
   ```

3. Add an admin account (see the comment at the end of `database/schema.sql`).

4. Start the server from the project folder:

   ```sh
   php -S localhost:8000
   ```

5. Open <http://localhost:8000/index.php>.

## Project structure

| Path | Contents |
| --- | --- |
| `*.php` | Pages and form handlers |
| `addEntry.js` | Validation for the new post form |
| `css/` | Desktop and mobile stylesheets |
| `images/` | Site images |
| `database/schema.sql` | Database tables |

## Known limitations

- Passwords are stored and compared as plain text. Use this login for local development only until it uses `password_hash()` and `password_verify()`.
- The forms have no CSRF protection.
- The contact form on the home page does not send messages yet.
