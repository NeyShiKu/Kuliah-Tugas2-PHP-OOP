<?php
require_once "Form.php";

class Produk
{
    var $nama;
    var $deskripsi;
    var $harga;
    var $stok;
    var $jenis;
    var $tipe;
    var $topping;

    protected $conn;

    function __construct($conn)
    {
        $this->nama = "";
        $this->deskripsi = "";
        $this->harga = "";
        $this->stok = "";
        $this->jenis = "";
        $this->tipe = "";
        $this->topping = array();

        $this->conn = $conn;
    }

    function tampilkan_data()
    {
        $sql = "SELECT * FROM produk";

        try {
            $hasil = mysqli_query($this->conn, $sql);
        } catch (mysqli_sql_exception $e) {
            die("Tidak ada data: " . $e->getMessage());
        }

        if (mysqli_num_rows($hasil) === 0) {
            echo "<p class=\"alert alert-warning\">Tidak ditemukan hasil</p>";
        } else {
            echo "<div class=\"table-responsive border rounded bg-light\">";
            echo "<table class=\"table align-middle mb-0\">";
            echo "<thead class=\"table-light\">";
            echo "<tr>";
            echo "<th class=\"text-start text-dark text-sm\">Nama</th>";
            echo "<th class=\"text-start text-dark text-sm\">Deskripsi</th>";
            echo "<th class=\"text-start text-dark text-sm\">Jenis</th>";
            echo "<th class=\"text-start text-dark text-sm\">Tipe</th>";
            echo "<th class=\"text-start text-dark text-sm\">Toppings</th>";
            echo "<th class=\"text-start text-dark text-sm\">Harga</th>";
            echo "<th class=\"text-start text-dark text-sm\">Stok</th>";
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";

            while ($cetak = mysqli_fetch_array($hasil)) {
                echo "<tr>";
                echo "<td class=\"text-dark text-sm\">" . $cetak['nama'] . "</td>";
                echo "<td class=\"text-dark text-sm\">" . $cetak['deskripsi'] . "</td>";
                echo "<td class=\"text-dark text-sm\">" . $cetak['jenis'] . "</td>";
                echo "<td class=\"text-dark text-sm\">" . $cetak['tipe'] . "</td>";
                echo "<td class=\"text-dark text-sm\">" . $cetak['topping'] . "</td>";
                echo "<td class=\"text-dark text-sm\">" . "Rp " . number_format($cetak['harga'], 2, ',', '.') . "</td>";
                echo "<td class=\"text-dark text-sm\">" . ($cetak['stok'] <= 0 ? "Habis" : $cetak['stok']) . "</td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";
            echo "</div>";
        }
    }

    function input_Data()
    {
        $form = new Form("", "Input Produk");
        $form->addField("nama", "Nama Produk", "text");
        $form->addField("deskripsi", "Deskripsi Produk", "textarea");
        $form->addField("harga", "Harga Produk", "number");
        $form->addField("stok", "Stok Produk", "number");
        $form->addField("tipe", "Tipe", "select", array(
            "cookies" => "Cookies",
            "roti" => "Roti",
            "kue" => "Kue",
            "lainnya" => "Lainnya"
        ));
        $form->addField("jenis", "Jenis", "radio", array(
            "basah" => "Basah",
            "kering" => "Kering"
        ));
        $form->addField("topping", "Topping Tersedia", "checkbox", array(
            "coklat" => "Coklat",
            "keju" => "Keju",
            "kacang" => "Kacang",
            "messes" => "Meses",
            "selai" => "Selai",
            "buah" => "Buah",
            "susu" => "Susu",
        ));
        $form->displayForm();
    }

    function terima_Data()
    {
        if (isset($_POST['tombol'])) {
            $this->nama = $_POST['nama'];
            $this->deskripsi = $_POST['deskripsi'];
            $this->harga = $_POST['harga'];
            $this->stok = $_POST['stok'];
            $this->jenis = $_POST['jenis'];
            $this->tipe = $_POST['tipe'];
            $this->topping = $_POST['topping'] ?? [];
        }
    }
}
