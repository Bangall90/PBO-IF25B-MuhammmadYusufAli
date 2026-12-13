<?php

require_once 'Diskon.php';  
require_once 'Produk.php';
require_once 'Elektronik.php';
require_once 'Pakaian.php';

use App\Models\Produk;
use App\Models\Elektronik;
use App\Models\Pakaian;
use App\Interfaces\Diskon;

$daftarProduk = [
    new Produk("U001", "Buku Tulis", 15000, 100),
    new Elektronik("E001", "Laptop", 10000000, 5, 12),
    new Pakaian("P001", "Kaos Polos", 75000, 20, "L"),
];

// POLYMORPHISM: pemanggilan method sama, hasilnya berbeda untuk tiap jenis objek
foreach ($daftarProduk as $item) {
    echo "<strong>" . (new ReflectionClass($item))->getShortName() . "</strong><br>";
    $item->tampilkan();

    if ($item instanceof Diskon) {
        echo "(objek ini mengimplementasikan interface Diskon)<br>";
    }
    echo "<hr>";
}