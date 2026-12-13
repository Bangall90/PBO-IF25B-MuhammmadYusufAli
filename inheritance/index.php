<?php

require_once 'Produk.php';
require_once 'Elektronik.php';
require_once 'Pakaian.php';

use App\Models\Elektronik;
use App\Models\Pakaian;

$laptop = new Elektronik("E001", "Laptop", 10000000, 5, 12);
$laptop->tampilkan();

echo "<hr>";

$kaos = new Pakaian("P001", "Kaos Polos", 75000, 20, "L");
$kaos->tampilkan();

echo "<hr>";

// method milik parent tetap bisa dipanggil dari child
echo "Harga kaos setelah pajak: Rp" . number_format($kaos->hargaSetelahPajak(), 0, ',', '.') . "<br>";