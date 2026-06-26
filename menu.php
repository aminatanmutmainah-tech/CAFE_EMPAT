<?php
session_start();
// Pastikan nama database 'cafe_empat' sesuai di PHPMyAdmin
$koneksi = mysqli_connect("localhost", "root", "", "cafe_empat");
$_SESSION['meja'] = isset($_GET['meja']) ? $_GET['meja'] : 1;

// Logika Tambah ke Keranjang
if(isset($_GET['aksi']) && $_GET['aksi'] == 'tambah') {
    $id = $_GET['id'];
    $_SESSION['keranjang'][$id] = ($_SESSION['keranjang'][$id] ?? 0) + 1;
    header("Location: menu.php?meja=".$_SESSION['meja']);
    exit;
}
?>
<!DOCTYPE html>
<html class="dark">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>.glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); }</style>
</head>
<body class="bg-stone-950 text-white min-h-screen p-4 pb-20">
    <div class="glass p-6 rounded-3xl mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-black text-red-500">CAFE_EMPAT</h1>
            <p class="text-stone-400">Meja: <?php echo $_SESSION['meja']; ?></p>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <?php
        $q = mysqli_query($koneksi, "SELECT * FROM produk_menu");
        while($row = mysqli_fetch_assoc($q)) {
            echo "
            <div class='glass p-3 rounded-3xl'>
                <img src='{$row['gambar']}' class='w-full h-28 object-cover rounded-2xl mb-2'>
                <h3 class='font-bold text-sm truncate'>{$row['nama_menu']}</h3>
                <p class='text-red-400 font-mono text-xs mb-3'>Rp " . number_format($row['harga'],0,',','.') . "</p>
                <a href='?aksi=tambah&id={$row['id']}' class='block w-full bg-white text-black text-center font-black py-2 rounded-xl text-sm'>+</a>
            </div>";
        }
        ?>
    </div>

    <div class="fixed bottom-4 left-4 right-4">
        <a href="keranjang.php" class="glass block text-center p-4 rounded-2xl font-black bg-red-600">LIHAT PESANAN</a>
    </div>
</body>
</html>