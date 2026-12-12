# eDoc – Hospital Management System

A doctor-appointment / hospital management web app with three roles:

- **Admin** – manages doctors, sessions (schedules), appointments and patients
- **Doctor** – sees their sessions, appointments and patients; edits their profile
- **Patient** – signs up, browses doctors and sessions, books and cancels appointments

**Stack:** plain PHP (no framework) + MySQL/MariaDB, HTML/CSS. No Composer or npm packages are needed.

## Requirements

- [XAMPP](https://www.apachefriends.org/) (tested with PHP 8.2 and MariaDB 10.4), or any PHP 7.4+ with the `mysqli` extension plus MySQL/MariaDB

## 1. Set up the database

1. Open the **XAMPP Control Panel** and start **MySQL** (and **Apache** if you use option A below).
2. Open phpMyAdmin at <http://localhost/phpmyadmin>.
3. Create a database named **`edoc`**.
4. Select `edoc` → **Import** → choose `SQL_Database_edoc.sql` → **Go**.

Or from a terminal:

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS edoc"
```
```powershell
cmd /c "C:\xampp\mysql\bin\mysql.exe -u root edoc < SQL_Database_edoc.sql"
```

> ⚠️ The SQL file starts each table with `DROP TABLE IF EXISTS`. Importing it again **erases** any data already in the `edoc` database.

## 2. Check `connection.php`

```php
$servername = "localhost";
$username = "root";   // XAMPP default user
$password = "";       // XAMPP default: no password
$dbname = "edoc";
```

If your MySQL user or password is different, change them here. Don't commit a real password to a public repository.

## 3. Run the app

### Option A – XAMPP Apache

1. Copy the project folder into `C:\xampp\htdocs\` and rename it to something without spaces, for example `C:\xampp\htdocs\edoc`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open <http://localhost/edoc/>

### Option B – PHP's built-in server (no Apache needed)

With MySQL running, open a terminal in the project folder and run:

```powershell
C:\xampp\php\php.exe -S 127.0.0.1:8000 -t .
```

Then open <http://127.0.0.1:8000/>. Press `Ctrl+C` to stop the server.

## Test logins

These come from `SQL_Database_edoc.sql` (demo data only):

| Role    | Email              | Password |
|---------|--------------------|----------|
| Admin   | `admin@edoc.com`   | `123`    |
| Doctor  | `doctor@edoc.com`  | `123`    |
| Patient | `patient@edoc.com` | `123`    |

New patients can register from the **Register** link on the home page.

## Project layout

```
index.html            landing page
login.php, signup.php, create-account.php, logout.php
connection.php        database connection settings
admin/  doctor/  patient/   pages for each role
css/  img/            styles, fonts and images
SQL_Database_edoc.sql database schema + demo data
Screenshots/          screenshots of the app
```

## Known limitations

- Passwords are stored as plain text (demo project). Use `password_hash()` before any real use.
- The doctor *Settings → Delete account* link points to `doctor/delete-doctor.php`, which does not exist.
- `patient/patient.php` is a leftover copy of the doctor page and is not linked from the patient menu.
