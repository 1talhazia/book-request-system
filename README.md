# Book Request Management System

This is a multi-role Book Request Management System built using PHP, MySQL, and Bootstrap.

## Features
- **3 User Roles:** User, Admin, Super Admin.
- **Google Books API Integration:** Fetches books dynamically based on selected categories.
- **Security:** Uses `password_hash()` and `password_verify()`. All database interactions use PDO prepared statements to prevent SQL injection.
- **Rate Limiting:** Users can only fetch books from the API a maximum of 5 times per 24 hours.

## Setup Instructions

1. **Install XAMPP/WAMP:** Ensure you have a local server environment running Apache and MySQL.
2. **Move to Server Directory:** Place this `book-request-system` folder inside your server's root directory (`htdocs` for XAMPP, `www` for WAMP).
3. **Database Setup:**
   - Open phpMyAdmin (usually `http://localhost/phpmyadmin`).
   - Create a new database named `book_request_system`.
   - Import the provided `database.sql` file into this database.
4. **Configuration:**
   - If your database username/password is different from the default (root / empty), edit `config/db.php` and update the `$username` and `$password` variables.
5. **Run the Project:**
   - Open your browser and navigate to `http://localhost/book-request-system/`.

## Default Credentials

### Super Admin
- **Username:** superadmin
- **Password:** password

*(Note: Admins and regular users must be created through the respective registration/management panels).*

## Folder Structure
- `/config` - Database connection
- `/includes` - Shared files (header, footer, auth helper)
- `/user` - User registration, login, dashboard, request form
- `/admin` - Admin login, stats dashboard
- `/superadmin` - Super Admin login, dashboard, management tools
- `/api` - Google Books API handler
- `/` - Entry point and routing files
