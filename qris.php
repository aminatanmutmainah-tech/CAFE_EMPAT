<?php
session_start();
$koneksi = mysqli_connect("localhost", "root", "", "cafe_empat");

if (!isset($_SESSION['checkout_data'])) {
    header("Location: menu.php"); exit;
}

$data = $_SESSION['checkout_data'];
$meja = $data['meja'];
$items = $data['items'];
$total = $data['total'];
$metode = $_POST['metode'] ?? 'KASIR';

if ($metode === 'KASIR' || isset($_POST['proses_final'])) {
    $metode_final = isset($_POST['proses_final']) ? 'QRIS' : 'KASIR';
    $waktu = date('Y-m-d H:i:s');
    $items_final = $items . " [Bayar: " . $metode_final . "]";

    mysqli_query($koneksi, "INSERT INTO pesanan (waktu, meja, items, total) VALUES ('$waktu', '$meja', '$items_final', '$total')");

    $_SESSION['sukses_data'] = ['meja' => $meja, 'items' => $items_final, 'total' => $total, 'waktu' => $waktu];
    unset($_SESSION['keranjang']); unset($_SESSION['checkout_data']);
    header("Location: struk.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PROSES SCAN QRIS</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-[#191614] text-stone-200 min-h-screen flex items-center justify-center p-4 font-sans">
    <div class="w-full max-w-sm bg-[#260f06] p-6 rounded-2xl border border-amber-950/60 text-center space-y-4 shadow-xl">
        <h2 class="text-sm font-black text-amber-400 font-serif uppercase tracking-wider">📱 SCAN QRIS PEMBAYARAN</h2>
        <p class="text-xs text-stone-300">Total Tagihan: <span class="text-emerald-400 font-black font-mono text-sm">Rp <?php echo number_format($total,0,',','.'); ?></span></p>
        
        <div class="bg-white p-4 rounded-xl inline-block shadow-inner mx-auto">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=QRIS_CAFE_EMPAT_TOTAL_<?php echo $total; ?>" alt="QRIS CODE">
        </div>
        
        <p class="text-[10px] text-stone-400">Silakan selesaikan scan di atas, lalu klik tombol sukses di bawah.</p>
        
        <form action="qris.php" method="POST">
            <input type="hidden" name="proses_final" value="1">
            <button type="submit" class="w-full bg-emerald-500 font-black p-3 rounded-xl text-xs text-[#191614] uppercase tracking-wider cursor-pointer">
                Selesai Bayar & Ambil Struk ➔
            </button>
        </form>
    </div>
</body>
</html>