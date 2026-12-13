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

    // polymorphism: diskon pakaian 20%
    public function hitungDiskon() {
        return $this->harga * 0.20;
    }

    // method overriding
    public function tampilkan() {
        parent::tampilkan();
        echo "Ukuran: " . $this->ukuran . "<br>";
    }
}