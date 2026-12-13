<?php

namespace App\Models;

use InvalidArgumentException;

class Produk {
    // CONSTANT
    const PAJAK = 0.11;

    // PROPERTY (private)
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    // CONSTRUCTOR
    public function __construct($kode, $nama, $harga, $stok) {
        $this->setKode($kode);
        $this->setNama($nama);
        $this->setHarga($harga);
        $this->setStok($stok);
    }

    // GETTER
    public function getKode() {
        return $this->kode;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getHarga() {
        return $this->harga;
    }

    public function getStok() {
        return $this->stok;
    }

    // SETTER (dengan validasi)
    public function setKode($kode) {
        if (trim($kode) === '') {
            throw new InvalidArgumentException("Kode produk tidak boleh kosong.");
        }
        $this->kode = $kode;
    }

    public function setNama($nama) {
        if (trim($nama) === '') {
            throw new InvalidArgumentException("Nama produk tidak boleh kosong.");
        }
        $this->nama = $nama;
    }

    public function setHarga($harga) {
        if (!is_numeric($harga) || $harga < 0) {
            throw new InvalidArgumentException("Harga harus berupa angka dan tidak boleh negatif.");
        }
        $this->harga = $harga;
    }

    public function setStok($stok) {
        if (!is_int($stok) || $stok < 0) {
            throw new InvalidArgumentException("Stok harus berupa bilangan bulat dan tidak boleh negatif.");
        }
        $this->stok = $stok;
    }

    // METHOD
    public function hargaSetelahPajak() {
        return $this->harga + ($this->harga * self::PAJAK);
    }

    // METHOD
    public function tampilkan() {
        echo "Kode: " . $this->kode . "<br>";
        echo "Produk: " . $this->nama . "<br>";
        echo "Harga: Rp" . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . $this->stok . "<br>";
        echo "Pajak: " . (self::PAJAK * 100) . "%<br>";
        echo "Total harga setelah pajak: Rp" . number_format($this->hargaSetelahPajak(), 0, ',', '.') . "<br>";
    }

    // DESTRUCTOR
    public function __destruct() {
        echo "<br>Objek produk '" . $this->nama . "' dihapus dari memori.";
    }
}