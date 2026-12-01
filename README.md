<div align="center">

# 🎒 Lost & Found Campus Portal

### Helping campus belongings find their way home.

A campus community portal for reporting lost items, sharing found belongings, browsing reports, and managing claim requests.

![PHP](https://img.shields.io/badge/PHP-MongoDB%20driver-777BB4?logo=php&logoColor=white)
![Database](https://img.shields.io/badge/Database-MongoDB-47A248?logo=mongodb&logoColor=white)
![Frontend](https://img.shields.io/badge/UI-React%20%2B%20Vite-61DAFB?logo=react&logoColor=20232A)
![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)

</div>

---

## ✨ What it does

Lost & Found brings the campus recovery process into one place:

- **Report a loss or a find** with a description, category, date, location, and optional photo.
- **Browse and search reports** to spot a possible match.
- **Request a claim** and follow its review status.
- **Manage student activity** through a dashboard with reports, claims, and recent items.
- **Give administrators oversight** of users, reports, and claim decisions.

## 🖼️ At a glance

![Lost & Found portal data flow diagram](assets/images/DFD_image.png)

## 🧰 Built with

- **PHP** for the portal and server-side workflows
- **MongoDB** for users, lost and found reports, and claims
- **React + Vite** for the student dashboard interface
- **Composer** for the MongoDB PHP library

## 🚀 Run it locally

### Requirements

- PHP with the MongoDB extension enabled
- [Composer](https://getcomposer.org/)
- MongoDB running locally, or a MongoDB connection URI

### 1. Get the project and dependencies

```bash
git clone https://github.com/shreyamishra-2025/LostAndFound.git
cd LostAndFound
composer install
```

### 2. Add your local database connection

The private database configuration is intentionally excluded from Git. Create `config/database.php` with your own MongoDB connection:

```php
<?php

require_once __DIR__ . '/../vendor/autoload.php';

$uri = getenv('MONGODB_URI') ?: 'mongodb://127.0.0.1:27017';
$client = new MongoDB\Client($uri);
$db = $client->LostAndFound;
```

For a local MongoDB server, the defaults above use the `LostAndFound` database on port `27017`. Set `MONGODB_URI` if your MongoDB server uses another address or credentials. Keep credentials out of committed files.

### 3. Start the PHP server

From the project root, run:

```bash
php -S localhost:8000
```

Open [http://localhost:8000](http://localhost:8000) and create a student account. The administrator sign-in page is at `/admin/login.php`.

## 🗂️ Project map

```text
├── admin/           Admin pages for users, reports, and claims
├── api/             Dashboard and item data endpoints
├── assets/          Stylesheets, built frontend assets, and diagrams
├── config/          Local authentication and database configuration
├── includes/        Shared page layout
├── react-app/       React + Vite dashboard source
├── student/         Student registration, reports, browsing, and claims
├── uploads/         Runtime item photos (kept out of Git)
├── composer.json    PHP dependencies
└── index.php        Public landing page
```

## 📄 License`r`n`r`nThis project is licensed under the MIT License. See [LICENSE](LICENSE) for details.`r`n`r`n## 🔐 Local files and privacy

`config/database.php`, `.env` files, dependencies, and runtime uploads are ignored by Git. Create your own database configuration locally and never commit database credentials or personal data.

---

<div align="center">

Made for campus communities, one found item at a time. 💚

</div>

