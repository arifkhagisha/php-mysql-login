# PHP MySQL Login System

A simple login and registration system built with PHP and MySQL.

## Features

- User registration with validation
- Secure login with password hashing (bcrypt)
- Session-based authentication
- Protected dashboard page
- Logout functionality
- Responsive design with clean CSS

## Requirements

- PHP 7.4+
- MySQL 5.7+ or MariaDB 10.3+
- Apache/Nginx with mod_rewrite

## Setup

1. Import the database schema:
   ```sql
   mysql -u root -p < database/schema.sql
   ```

2. Update database credentials in `config/database.php`.

3. Start your PHP server:
   ```bash
   php -S localhost:8000
   ```

4. Open `http://localhost:8000` in your browser.

## Project Structure

```
├── config/
│   └── database.php       # Database connection
├── database/
│   └── schema.sql         # Database schema
├── includes/
│   └── auth.php           # Authentication functions
├── assets/
│   └── style.css          # Stylesheet
├── index.php              # Login page
├── register.php           # Registration page
├── dashboard.php          # Protected dashboard
├── logout.php             # Logout handler
└── README.md
```

## License

MIT
