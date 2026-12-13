<?php

namespace App\Models;

class Elektronik extends Produk {
    private $garansi; // dalam bulan

    public function __construct($kode, $nama, $harga, $stok, $garansi) {
        parent::__construct($kode, $nama, $harga, $stok);
        $this->garansi = $garansi;
    }

    public function getGaransi() {
        return $this->garansi;
    }

    // polymorphism: diskon elektronik 10%
    public function hitungDiskon() {
        return $this->harga * 0.10;
    }

    // method overriding
    public function tampilkan() {
        parent::tampilkan();
        echo "Garansi: " . $this->garansi . " bulan<br>";
    }
}