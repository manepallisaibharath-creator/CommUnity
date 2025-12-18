<?php
$host = 'localhost';
$dbname = 'student_portal';
$username = 'root';  // Default XAMPP user
$password = '';      // Default empty

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>