<?php
require_once 'Produk.php';

class DatabaseProduk extends Produk
{
    function __construct($conn)
    {
        parent::__construct($conn);
    }

    function insert_Data()
    {
        $this->terima_Data();

        $topping_str = implode(", ", $this->topping);

        $stmt = $this->conn->prepare("INSERT INTO produk (nama, deskripsi, harga, stok, jenis, tipe, topping) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiisss", $this->nama, $this->deskripsi, $this->harga, $this->stok, $this->jenis, $this->tipe, $topping_str);

        try {
           return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            die("Gagal mengisi tabel produk: " . $e->getMessage());
        }
    }
}
