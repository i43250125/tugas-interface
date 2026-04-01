<?php
require_once 'TransferBank.php';
require_once 'Ewallet.php';
require_once 'Qris.php';

// Membuat objek TransferBank
$transfer = new TransferBank(100000);
// Membuat objek Ewallet
$ewallet = new Ewallet(500000);
// Membuat objek QRIS
$qris = new Qris(750000);

// --- Menampilkan Output Transfer Bank ---
echo $transfer->prosesPembayaran();
echo "<br>";
echo $transfer->cetakStruk();
echo "<br><br>";

// --- Menampilkan Output E-Wallet ---
echo $ewallet->prosesPembayaran();
echo "<br>";
echo $ewallet->cetakStruk();
echo "<br><br>";

// --- Menampilkan Output QRIS ---
echo $qris->prosesPembayaran();
echo "<br>";
echo $qris->cetakStruk();
?>