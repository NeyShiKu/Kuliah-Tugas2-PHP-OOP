<?php
session_start(); 

require_once "./config/connect.php";
require_once "Produk.php";
require_once "DatabaseProduk.php";

$produk = new Produk($conn);
$database = new DatabaseProduk($conn);

if (isset($_POST['tombol'])) {
    if ($database->insert_Data()) {
        $_SESSION['message'] = "Data berhasil disimpan.";
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container mt-4">
        <?php
        if (isset($_SESSION['message'])) {
            echo "<div class='alert alert-success'>" . $_SESSION['message'] . "</div>";
            unset($_SESSION['message']);
            header("Refresh: 2");
        }

        echo "<h1 class='mb-4'>Form Produk</h1>";
        $produk->input_Data();
        echo "<hr class='my-4'>";
        echo "<h2 class='mb-4'>Daftar Produk</h2>";
        $produk->tampilkan_data();

        mysqli_close($conn);
        ?>
    </div>
</body>

</html>