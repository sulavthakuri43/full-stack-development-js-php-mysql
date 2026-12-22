<?php
// Database settings. This file is in .gitignore
if (PHP_SAPI === 'cli-server') {
    // php -S on your computer: through the SSH tunnel
    $host = '127.0.0.1;port=3307';
} else {
    // on the server
    $host = 'localhost';
}

$db   = 'YOUR_USERNAME';   // your username
$user = 'YOUR_USERNAME';
$pass = 'your_password';   // from your login email

$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
