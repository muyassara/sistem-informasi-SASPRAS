<?php
$host     = getenv("MYSQLHOST") ?: "localhost";
$username = getenv("MYSQLUSER") ?: "root";
$password = getenv("MYSQLPASSWORD") ?: "";
$database = getenv("MYSQLDATABASE") ?: "db_pertaniann";
$port     = (int)(getenv("MYSQLPORT") ?: 3306);

$conn = mysqli_connect($host, $username, $password, $database, $port);

if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

require_once __DIR__ . '/schema.php';
init_schema($conn);
?>
