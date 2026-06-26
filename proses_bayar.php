<?php
session_start();
$koneksi = mysqli_connect("localhost", "root", "", "cafe_empat");

if (!isset($_SESSION['checkout_data'])) {
    header("Location: index.php");
    exit;
}

$data = $_SESSION['checkout_data'];
$meja = $data['meja'];
$items = $data['items'];
$total = $data['total'];
$metode = $_POST['metode'];

// Jika Memilih QRIS, Tampilkan Halaman Scan QRIS Dulu
if ($metode === 'QRIS') {
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SCAN QRIS - CAFE EMPAT</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-[#191614] text-stone-200 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-sm bg-[#260f06] p-6 rounded-2xl border border-amber-950/60 text-center space-y-4 shadow-xl">
        <h2 class="text-sm font-black text-amber-400 font-serif uppercase tracking-wider">📱 SCAN QRIS DANA/OVO/GOPEY</h2>
        <p class="text-xs text-stone-300">Total Tagihan: <span class="text-emerald-400 font-black font-mono text-sm">Rp <?php echo number_format($total,0,',','.'); ?></span></p>
        
        <div class="bg-white p-4 rounded-xl inline-block shadow-inner mx-auto">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=QRIS_CAFE_EMPAT_TOTAL_<?php echo $total; ?>" alt="QRIS CODE">
        </div>
        
        <p class="text-[10px] text-stone-400 font-medium">Silakan lakukan scan pembayaran, lalu klik tombol di bawah untuk cetak struk.</p>
        
        <form action="proses_bayar.php" method="POST">
            <input type="hidden" name="final_simpan" value="1">
            <input type="hidden" name="metode" value="QRIS">
            <button type="submit" class="w-full bg-emerald-500 font-black p-3 rounded-xl text-xs text-[#191614] uppercase tracking-wider cursor-pointer">Saya Sudah Bayar</button>
        </form>
    </div>
</body>
</html>
<?php
exit;
}

// SIMPAN KE DATABASE MYSQL (Jika pilih Kasir ATAU sesudah Klik Selesai QRIS)
if ($metode === 'KASIR' || isset($_POST['final_simpan'])) {
    $waktu = date('Y-m-d H:i:s');
    
    // Gabungkan keterangan nama menu + metode bayar biar kasir tahu pembayarannya lewat apa
    $items_final = $items . " [Bayar: " . $metode . "]";

    $query = "INSERT INTO pesanan (waktu, meja, items, total) VALUES ('$waktu', '$meja', '$items_final', '$total')";
    mysqli_query($koneksi, $query);

    // Bersihkan keranjang belanja pelanggan karena pesanan sudah sukses terkirim
    unset($_SESSION['keranjang']);
    unset($_SESSION['checkout_data']);

    // Alihkan langsung ke halaman Cetak Struk Sukses
    $_SESSION['sukses_meja'] = $meja;
    $_SESSION['sukses_items'] = $items_final;
    $_SESSION['sukses_total'] = $total;
    $_SESSION['sukses_waktu'] = $waktu;

    header("Location: struk.php");
    exit;
}
?>