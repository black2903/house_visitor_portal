
# 🏠 House Visitor Portal

A web-based House Visitor Portal developed using Core PHP, MySQL, HTML, CSS, and JavaScript. The system allows visitors to register their details and upload photos, while administrators manage visitor records and photo displays.

## 📌 Project Overview

The House Visitor Portal is designed for a residential house with three floors. Visitors can enter their details, upload an individual or family photo, and view the photo in a live slideshow. Administrators can manage visitor photos and control slideshow settings through a separate admin dashboard.

**Project Type:** MCA Academic Project  
**Project Status:** Under Development  
**Application Type:** Web Application

## 🎯 Objectives

- Simplify visitor registration and photo submission.
- Recognize returning visitors using their name and phone number.
- Display uploaded photos on TVs across all three floors.
- Provide a separate, protected administrator dashboard.
- Allow administrators to manage photos and slideshow settings.
- Maintain visitor information in a MySQL database.

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8.1+ | Server-side development |
| MySQL 8 | Database management |
| HTML5 | Web page structure |
| CSS3 | Styling and responsive layouts |
| JavaScript | Dynamic interactions and live updates |
| XAMPP | Local development environment |
| GitHub | Source code hosting and version control |

## ✨ Key Features

### 1. Visitor Registration
- Enter visitor name and mobile number.
- Select Guest or Family.
- Recognize returning visitors.
- Upload a new photo or reuse a previous photo where supported.

### 2. Photo Upload
- Upload photos from a device.
- Support individual and family photos.
- Add a message or caption.
- Record the selected floor for administrative reference.

### 3. Live TV Slideshow
- Display visitor photos on TVs for Floors 1, 2, and 3.
- Automatically check for newly uploaded photos.
- Show the house name, floor label, and photo caption.
- Display the same live slideshow on the visitor success page and admin dashboard.

### 4. Admin Dashboard
- Separate administrator login.
- View visitor photo records.
- Manage and delete photo entries.
- Enable or disable floor slideshow settings.
- Configure slideshow timing.

### 5. Security Measures
- Hashed administrator passwords.
- Prepared SQL statements.
- CSRF protection for supported forms.
- Image upload validation and file renaming.
- PHP execution blocked inside the uploads directory.
Separate visitor and administrator access areas with role-based access checks.

## 👥 System Users

**Visitor**
- Registers visitor details.
- Uploads or reuses a photo.
- Views the submission confirmation.

**Administrator**
- Logs in through the admin login page.
- Manages visitor photo records.
- Controls slideshow settings.

**TV Display**
- Displays the live photo slideshow for the selected floor.

## 🗄️ Database Design

The application uses MySQL with the following main tables:

| Table | Purpose |
|---|---|
| `admins` | Stores administrator account information |
| `visitors` | Stores visitor details |
| `photos` | Stores photo records and related information |
| `tv_settings` | Stores slideshow settings for each floor |

Database files included:
- `database.sql` — Initial database setup.
- `migration.sql` — Schema migration for an earlier database version.

## ⚙️ Installation and Setup

### Requirements
- PHP 8.1 or later
- MySQL 8
- XAMPP or another PHP-compatible local server
- A modern web browser

### Step 1: Download the Project

Clone the repository or download the ZIP file from GitHub:

https://github.com/black2903/house_visitor_portal

Extract the project into your web server's document root.

For XAMPP, use:

`C:\xampp\htdocs\house_visitor_portal`


### Step 2: Configure the Database

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`.
3. Import `database.sql` using the Import option, or run the SQL file through a MySQL client.
4. The SQL file creates the `student` database and its required tables. It does not create a MySQL user.
5. Create or select a MySQL user with the necessary permissions for the `student` database.
6. Configure the database connection in `config.php` or the supported local `.env` file. Set `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS` to match your MySQL setup.

**Important:** The database username and password must be configured separately. Use strong credentials on a production server and never commit your actual `.env` file to GitHub.

### Step 3: Configure Uploads

Ensure the `uploads/` directory exists and is writable by PHP. Keep its `.htaccess` protection file in place when using Apache.

### Step 4: Create an Administrator

1. Open `http://localhost/house_visitor_portal/setup_admin.php`.
2. Create an administrator username and password.
3. Delete `setup_admin.php` after the administrator has been created.

Do not leave the administrator setup page accessible on a deployed server.

### Step 5: Open the Application

| Page | Local URL |
|---|---|
| Visitor welcome page | `http://localhost/house_visitor_portal/index.php` |
| Admin login | `http://localhost/house_visitor_portal/admin_login.php` |
| Floor 1 TV | `http://localhost/house_visitor_portal/tv.php?floor=1` |
| Floor 2 TV | `http://localhost/house_visitor_portal/tv.php?floor=2` |
| Floor 3 TV | `http://localhost/house_visitor_portal/tv.php?floor=3` |

Use the visitor welcome page as the starting point for the visitor registration flow.

**Database note:** If you are upgrading an older database, review `migration.sql` before running it. Do not run migration scripts unnecessarily on a fresh installation.

## 🧪 Testing Checklist

Test the following functions in the local environment:

- [ ] Visitor registration and input validation.
- [ ] Returning visitor recognition.
- [ ] Photo upload and success confirmation.
- [ ] Administrator login and access restrictions.
- [ ] Viewing and deleting photo records.
- [ ] Live slideshow updates on all three floors.
- [ ] Enabling, disabling, and configuring slideshow timing.

## 🔐 Security and Privacy

- Never commit a real `.env` file, database passwords for production, or private visitor photos.
- Use strong database and administrator credentials.
- Keep the upload directory protected against script execution.
- Use HTTPS when deploying the application publicly.
- Remove the one-time administrator setup script after use.
- Use test data when demonstrating the project.

## 🚀 Future Enhancements

- Improved reporting and visitor analytics.
- More detailed administrator activity logs.
- Enhanced input validation and error reporting.
- Automated testing and deployment improvements.

## 👩‍💻 Project Information

**Project Name:** House Visitor Portal  
**Repository:** https://github.com/black2903/house_visitor_portal  
**Purpose:** Academic project for learning and demonstrating web application development using PHP and MySQL.

---

*This project is intended for academic and learning purposes. Features and deployment readiness should be verified in the target environment.*

