# LabApp

Laboratory management application developed in PHP with MVC architecture.

## Prerequisites

- PHP 7.4 or higher
- phpMyAdmin
- Composer (dependency manager)
- Web server (Apache/Nginx) or PHP built-in server

## Installation

### 1. Clone the project

```bash
git clone https://github.com/YOUR_USERNAME/LabApp.git
cd LabApp
```

### 2. Install dependencies

```bash
composer install
```

### 3. Database configuration

1. Copy the example configuration file:

   ```bash
   cp config/config.example.php config/config.php
   ```

2. Edit `config/config.php` with your database credentials:

   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'your_database_name');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   ```

3. Create the database (if it doesn't exist yet)
   ```sql
   CREATE DATABASE your_database_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

### 4. Run the application

**Option 1: PHP built-in server**

```bash
php -S localhost:8000 -t public
```

**Option 2: With XAMPP/WAMP**

- Place the project in the `htdocs` or `www` folder
- Access `http://localhost/LabApp/public`

## Project structure

```
LabApp/
├── App/
│   ├── controllers/     # Application controllers
│   ├── models/          # Data models
│   ├── views/           # Views and templates
│   └── services/        # Business services
├── config/
│   ├── config.php       # Configuration (not versioned)
│   ├── config.example.php # Configuration template
│   └── database.php     # Database configuration
├── public/
│   ├── index.php        # Entry point
│   └── assets/          # Static files (CSS, JS, images)
├── src/
│   └── Router.php       # Routing system
├── vendor/              # Composer dependencies
├── .gitignore
├── composer.json
└── README.md
```

## Security

**IMPORTANT**: Never push the `config/config.php` file to GitHub as it contains sensitive information.

The following files are excluded from version control:

- `config/config.php`
- `.env` and `.env.local`
- `vendor/`
- `public/assets/uploads/`
- `public/assets/backups/`

## Features

- News management
- Event management
- Equipment and reservation management
- Project management
- Publication management
- Member and team management
- Notification system
- Admin dashboard
- PDF report generation

## Technologies used

- **Backend**: PHP (MVC Architecture)
- **Database**: phpMyAdmin
- **Frontend**: HTML, CSS, JavaScript
- **PDF**: DomPDF
- **Dependencies**: Composer

## Contributing

Contributions are welcome! Feel free to open an issue or pull request.

## Contact

For any questions, contact:mi_khiali@esi.dz

---

**Developed for laboratory management**
