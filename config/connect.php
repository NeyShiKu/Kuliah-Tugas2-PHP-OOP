<?php

require_once "load_env.php";
loadEnv('./config/.env');

$host = "localhost";
$user = getenv('DB_USER');
$pass = getenv('DB_PASSWORD');
$dbname = getenv('DB_NAMA');

try {
    $conn = mysqli_connect($host, $user, $pass, $dbname);
    $message = "KONEKSI DATABASE BERHASIL";
    echo "<script>console.log('" . $message . "');</script>";
} catch (mysqli_sql_exception $e) {
    die("Gagal melakukan konkesi ke Server Database: " . $e->getMessage());
}
