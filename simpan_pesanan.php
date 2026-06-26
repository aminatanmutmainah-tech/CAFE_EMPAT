<?php
session_start();
$koneksi = mysqli_connect("localhost", "root", "", "cafe_empat");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil nomor meja yang tersimpan di sesi
    $meja = $_SESSION['meja']; 
    $total = $_POST['total_bayar'];
    
    // Ambil data items
    $items = "";
    if (isset($_SESSION['keranjang'])) {
        foreach ($_SESSION['keranjang'] as $id => $jml) {
            $q = mysqli_query($koneksi, "SELECT nama_menu FROM produk_menu WHERE id='$id'");
            $d = mysqli_fetch_assoc($q);
            $items .= $d['nama_menu'] . " (" . $jml . "x), ";
        }
    }
    
    // Simpan ke database
    mysqli_query($koneksi, "INSERT INTO pesanan (meja, items, total, status) VALUES ('$meja', '$items', '$total', 'Menunggu')");
    
    // Kosongkan keranjang
    unset($_SESSION['keranjang']);
    
    echo "<script>alert('Pesanan Meja $meja sukses!'); window.location='menu.php?meja=$meja';</script>";
}
?>