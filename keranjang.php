<?php
session_start();
$koneksi = mysqli_connect("localhost", "root", "", "cafe_empat");

if (isset($_POST['kirim_pesanan'])) {
    $meja = $_SESSION['meja'];
    
    // Gabungkan semua item yang dipesan jadi satu teks
    $daftar_item = "";
    foreach ($_SESSION['keranjang'] as $id => $jumlah) {
        // Ambil nama menu berdasarkan ID
        $q_nama = mysqli_query($koneksi, "SELECT nama_menu FROM produk_menu WHERE id='$id'");
        $data = mysqli_fetch_assoc($q_nama);
        $daftar_item .= $data['nama_menu'] . " (" . $jumlah . "x), ";
    }
    
    // Simpan ke tabel pesanan
    $metode = $_POST['metode']; // Ambil metode bayar dari form
    $final_items = $daftar_item . "[Bayar: $metode]";
    
    mysqli_query($koneksi, "INSERT INTO pesanan (meja, items) VALUES ('$meja', '$final_items')");
    
    unset($_SESSION['keranjang']);
    echo "<script>alert('Berhasil!'); window.location='menu.php';</script>";
}
?>
<!-- Form Keranjang -->
<form method="POST">
    <select name="metode">
        <option value="KASIR">KASIR</option>
        <option value="QRIS">QRIS</option>
    </select>
    <button name="kirim_pesanan">KONFIRMASI</button>
</form>