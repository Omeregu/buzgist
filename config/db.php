<?php
// Database configuration
$host = 'localhost';
$dbname = 'biznews_db';
$username = 'root'; // Default XAMPP username
$password = ''; // Default XAMPP password (empty)

// Create PDO connection
$pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>