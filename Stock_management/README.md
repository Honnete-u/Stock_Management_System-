# School Stock Management System

A sleek, responsive, and easy-to-use web application built with PHP, MySQL, and Tailwind CSS for managing school inventory, tracking stock inflows, and recording issued items.

## Technologies Used
* **Backend**: PHP 8+ (Procedural / PDO)
* **Frontend**: HTML5, Tailwind CSS (CDN), FontAwesome (CDN)
* **Database**: MySQL / MariaDB

## Setup Instructions

### 1. Database Setup
1. Ensure you have a local web server environment running (e.g., **XAMPP**, **WAMP**, or standard PHP/MySQL).
2. Open your MySQL interface (e.g., phpMyAdmin or terminal).
3. Import the `database.sql` file provided in the root folder of this project. This will create the database (`school_stock_db`), the required tables, and insert a default admin user.

### 2. Configuration
If your MySQL root username or password is not `root` with a blank password (common for XAMPP), please update the credentials in `config/db.php`:
```php
$host = 'localhost';
$db_name = 'school_stock_db';
$username = 'root'; // Change if needed
$password = ''; // Change if needed
```

### 3. Run the Application
If you are using XAMPP/WAMP, place the `Stock_management` folder inside `htdocs` (or `www`) and access it via:
`http://localhost/Stock_management/login.php`

Alternatively, you can use PHP's built-in server from the terminal via PowerShell (within the folder):
```powershell
php -S localhost:8000
```
Then visit: `http://localhost:8000/login.php`

### 4. Admin Login Credentials
* **Username**: `admin`
* **Password**: `password`

## Features
* **Dashboard**: Key metrics (Total items, low stock alerts) and recent transaction history.
* **Categories Management**: Add, edit, and categorize your items.
* **Inventory Items**: Track SKUs, current quantities, and receive low stock alerts.
* **Stock Inwards**: Record newly purchased or delivered stock and increase inventory.
* **Stock Issue/Outwards**: Issue stock to school staff or departments and track the records without deleting the item histories.
* **Transaction History**: Searchable and filterable history of all incoming and outgoing inventory traffic.
