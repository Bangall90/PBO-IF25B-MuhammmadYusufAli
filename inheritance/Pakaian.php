<?php

namespace App\Models;

class Pakaian extends Produk {
    private $ukuran;

    public function __construct($kode, $nama, $harga, $stok, $ukuran) {
        parent::__construct($kode, $nama, $harga, $stok);
        $this->ukuran = $ukuran;
    }

    public function getUkuran() {
        return $this->ukuran;
    }

    // method overriding
    public function tampilkan() {
        parent::tampilkan();
        echo "Ukuran: " . $this->ukuran . "<br>";
    }
}