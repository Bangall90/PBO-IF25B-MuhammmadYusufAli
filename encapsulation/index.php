<?php

require_once 'Produk.php';

use App\Models\Produk;

$produk = new Produk("P001", "Laptop", 10000000, 5);

// mengakses data lewat getter
echo "Nama: " . $produk->getNama() . "<br>";

// mengubah data lewat setter
$produk->setStok(10);

$produk->tampilkan();

// contoh validasi: harga negatif akan ditolak
try {
    $produk->setHarga(-500);
} catch (InvalidArgumentException $e) {
    echo "<br>Error: " . $e->getMessage();
}

// ini akan error karena property bersifat private:
// echo $produk->harga;