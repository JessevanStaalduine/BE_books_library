<?php

$host = "localhost";
$user = "your_username";
$pass = "your_password";
$dbname = "your_database_name";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed.");
}

mysqli_set_charset($conn, "utf8mb4");