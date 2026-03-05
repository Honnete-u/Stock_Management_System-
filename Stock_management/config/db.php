<?php
// config/db.php
$host = 'localhost';
$db_name = 'school_stock_db';
$username = 'root'; // Change this appropriately
$password = ''; // Change this appropriately

try {
    $pdo = new PDO("mysql:host=" . $host . ";dbname=" . $db_name . ";charset=utf8", $username, $password);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $exception) {
    die("Connection error: " . $exception->getMessage());
}
?>
