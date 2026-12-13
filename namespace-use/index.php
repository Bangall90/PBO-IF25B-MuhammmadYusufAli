<?php

require_once 'Produk.php';

use App\Models\Produk;

// membuat OBJEK (instansiasi)
$produk = new Produk("P001", "Laptop", 10000000, 5);

// memanggil method
$produk->tampilkan();