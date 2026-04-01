<?php

abstract class pembayaran {
    protected $jumlah;

    public function __construct($jumlah) {
        $this ->jumlah = $jumlah;
    }

    abstract public function prosespembayaran();

    public function validasi () {
        return $this ->jumlah > 0;
    }
}
?>