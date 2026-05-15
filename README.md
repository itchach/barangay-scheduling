# 🏛️ BarangayHub — Scheduling System

A fully functional Barangay Facility Scheduling System built with a clean **MVC architecture** and a **Minimalist Comics Theme**.

---

## 📁 Project Structure

```
MVC-barangay-scheduling-system/
├── app/
│   ├── controllers/         ← Request handling & business logic
│   ├── models/              ← Database logic only
│   ├── views/               ← UI (Minimalist Comics Theme)
│   │   ├── auth/
│   │   ├── dashboard/
│   │   ├── facilities/
│   │   ├── reservations/
│   │   ├── admin/
│   │   └── layouts/
│   ├── core/                ← Framework core (Router, DB, Model, Controller, Session)
│   ├── config/              ← App & DB config
│   └── helpers/             ← url_helper, auth_helper
├── public/
│   ├── index.php            ← Front controller (entry point)
│   ├── assets/css/style.css ← Minimalist Comics Theme
│   ├── assets/js/app.js     ← AJAX, modals, toasts
│   └── uploads/             ← Uploaded facility images
├── routes/web.php           ← All application routes
├── database/seed.sql        ← Sample data
└── .htaccess
```

---

## ⚙️ Requirements

- PHP 8.1+
- MySQL 5.7+ / MariaDB 10.4+
- Apache with `mod_rewrite` enabled
- XAMPP / WAMP / Laragon (recommended)

---

## 🚀 Setup Instructions

### 1. Clone / Copy the project

Place the project folder inside your web server root:
```
C:/xampp/htdocs/barangay-system/
```

### 2. Create the database

Open **phpMyAdmin** or your MySQL client and run:

```sql
SOURCE /path/to/barangay-system/database/schema.sql;
SOURCE /path/to/barangay-system/database/seed.sql;
```

Or use the schema from the project specification (provided separately) then run the seed:
```
database/seed.sql
```

### 3. Configure the app

Edit `app/config/config.php`:

```php
define('BASE_URL', 'http://localhost/barangay-system/public');
define('DB_HOST',  'localhost');
define('DB_NAME',  'barangay_scheduling_db');
define('DB_USER',  'root');
define('DB_PASS',  '');         // your MySQL password
```

### 4. Enable mod_rewrite (Apache)

In `httpd.conf`, ensure:
```apache
AllowOverride All
```
is set for your `htdocs` directory and that `mod_rewrite` is loaded.

### 5. Create uploads directory

Ensure the uploads folder is writable:
```bash
chmod 755 public/uploads/facility_images/
```
On Windows (XAMPP), this folder is created automatically.

### 6. Access the system

Open your browser:
```
http://localhost/barangay-system/public/
```

---

## 🔐 Default Login Credentials

| Role     | Email                         | Password    |
|----------|-------------------------------|-------------|
| Admin    | admin@barangay.gov.ph         | password123 |
| Staff    | staff@barangay.gov.ph         | password123 |
| Resident | maria.santos@gmail.com        | password123 |
| Resident | juan.delacruz@gmail.com       | password123 |
| Resident | ana.reyes@gmail.com           | password123 |

---

## 🎨 Theme Overview

**Minimalist Comics Theme** design principles:
- Clean white/soft-gray background (`#f5f5f0`)
- Dark ink outline borders (`#1a1a2e`)
- Comic-panel card layout with hard drop shadows
- Speech-bubble alerts and notification tips
- Minimal color palette: blue, yellow, black
- Smooth `Bangers` display font + `Nunito` body font
- Fully responsive (mobile + desktop)

---

## ✅ Features

### User (Resident)
- Register & login
- Browse facilities with status badges
- View facility details & gallery
- Submit reservation requests
- Real-time availability checker
- Interactive booking calendar
- View & cancel reservations
- Full reservation history
- Speech-bubble notifications

### Admin / Staff
- Full admin dashboard with analytics
- Add / Edit / Delete facilities
- Upload facility images & rules
- Approve or reject reservations with remarks
- Manage user roles
- Reports with charts (Chart.js)
- Audit log viewer

---

## 🛡️ Security

- PDO prepared statements (no SQL injection)
- `password_hash()` + `password_verify()` (bcrypt)
- CSRF token on all forms
- Session regeneration on login
- Role-based access control (admin / staff / resident)
- `htmlspecialchars()` on all output (`e()` helper)
- `.htaccess` blocks direct access to sensitive files

---

## 📦 Dependencies

All loaded via CDN (no npm/composer required):
- [Google Fonts](https://fonts.google.com) — Bangers, Nunito
- [Chart.js 4.4](https://www.chartjs.org) — Dashboard charts

---

## 📝 Notes

- The system does **not** use any framework — pure PHP MVC
- No Composer dependencies
- All AJAX calls use native `fetch()`
- Images are stored in `public/uploads/facility_images/`
- The `database/seed.sql` file creates 7 sample facilities and demo users
