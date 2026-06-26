<?php
session_start();

// PROTEKSI: Jika belum login, tendang balik ke halaman login.php
if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit;
}

$koneksi = mysqli_connect("localhost", "root", "", "cafe_empat");

// Handle perubahan status antrean
if (isset($_GET['update_status']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $status_baru = $_GET['update_status'];
    mysqli_query($koneksi, "UPDATE pesanan SET status='$status_baru' WHERE id=$id");
    header("Location: admin.php"); 
    exit;
}

// LOGIKA KELOLA MENU (Tambah & Hapus)
if (isset($_POST['tambah_menu'])) {
    $nama = $_POST['nama_menu']; 
    $harga = $_POST['harga']; 
    $kat = $_POST['kategori']; 
    $img = $_POST['gambar'];
    mysqli_query($koneksi, "INSERT INTO produk_menu (nama_menu, harga, kategori, gambar) VALUES ('$nama', '$harga', '$kat', '$img')");
    header("Location: admin.php?page=menu"); 
    exit;
}
if (isset($_GET['hapus_menu'])) {
    $id = $_GET['hapus_menu'];
    mysqli_query($koneksi, "DELETE FROM produk_menu WHERE id=$id");
    header("Location: admin.php?page=menu"); 
    exit;
}

// Hitung Rekap Omset Lengkap
$hari_ini = date('Y-m-d'); 
$bulan_ini = date('m'); 
$tahun_ini = date('Y');

$omset_hari = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total) as total FROM pesanan WHERE DATE(waktu) = '$hari_ini' AND status='Selesai'"))['total'] ?? 0;
$omset_bulan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total) as total FROM pesanan WHERE MONTH(waktu) = '$bulan_ini' AND YEAR(waktu) = '$tahun_ini' AND status='Selesai'"))['total'] ?? 0;
$pesanan_aktif = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM pesanan WHERE status IN ('Menunggu', 'Diproses', 'Siap Diambil')"))['jml'] ?? 0;
$meja_terisi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(DISTINCT meja) as jml FROM pesanan WHERE status IN ('Menunggu', 'Diproses', 'Siap Diambil')"))['jml'] ?? 0;

// Cek halaman aktif (Jika kosong atau 'dashboard', akan memicu auto-refresh)
$page = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Pengelolaan - CAFE_EMPAT</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <?php if ($page == 'dashboard') { ?>
        <meta http-equiv="refresh" content="15">
    <?php } ?>
</head>
<body class="bg-[#0f1115] text-stone-200 min-h-screen font-sans flex">

    <aside class="w-64 bg-[#16191e] min-h-screen flex flex-col justify-between border-r border-stone-800 shrink-0">
        <div class="p-5 space-y-6">
            <div class="flex items-center space-x-3 border-b border-stone-800 pb-4">
                <span class="text-2xl">🔥</span>
                <div>
                    <h2 class="text-sm font-black text-red-500 uppercase tracking-wider">CAFE_EMPAT</h2>
                    <p class="text-[9px] text-stone-500 font-bold tracking-widest">REALTIME SYSTEM</p>
                </div>
            </div>

            <nav class="space-y-1 text-xs font-bold">
                <a href="admin.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?php echo ($page=='dashboard')?'bg-red-500 text-white':'text-stone-400 hover:bg-stone-800/50'; ?>">
                    <span>📊</span> <span>Dashboard</span>
                </a>
                <a href="admin.php?page=menu" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?php echo $page=='menu'?'bg-red-500 text-white':'text-stone-400 hover:bg-stone-800/50'; ?>">
                    <span>🍔</span> <span>Menu Makanan</span>
                </a>
                <a href="admin.php?page=kategori" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?php echo $page=='kategori'?'bg-red-500 text-white':'text-stone-400 hover:bg-stone-800/50'; ?>">
                    <span>📁</span> <span>Kategori Menu</span>
                </a>
                <a href="admin.php?page=meja" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?php echo $page=='meja'?'bg-red-500 text-white':'text-stone-400 hover:bg-stone-800/50'; ?>">
                    <span>📍</span> <span>Nomor Meja & QR</span>
                </a>
                <a href="admin.php?page=qris" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?php echo $page=='qris'?'bg-red-500 text-white':'text-stone-400 hover:bg-stone-800/50'; ?>">
                    <span>🖼️</span> <span>Gambar QRIS</span>
                </a>
                <a href="admin.php?page=laporan" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition <?php echo $page=='laporan'?'bg-red-500 text-white':'text-stone-400 hover:bg-stone-800/50'; ?>">
                    <span>📈</span> <span>Laporan Penjualan</span>
                </a>
            </nav>
        </div>
        <div class="p-4 border-t border-stone-800">
            <a href="login.php" class="w-full bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white text-center text-xs font-bold py-2.5 rounded-xl block transition">🚪 Keluar</a>
        </div>
    </aside>

    <main class="flex-grow p-6 space-y-6 overflow-y-auto">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-xl font-black text-stone-100 tracking-tight">Panel Pengelolaan</h1>
                <p class="text-xs text-stone-500">Kelola operasional data Cafe Empat Anda</p>
            </div>
            <div class="flex items-center space-x-2 text-xs text-stone-400 bg-[#16191e] px-4 py-2 rounded-xl border border-stone-800">
                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                <span>👤 Admin: aminatan</span>
            </div>
        </div>

        <?php if ($page == 'dashboard') { ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                <div class="bg-[#16191e] border border-stone-800 p-4 rounded-xl flex justify-between items-center">
                    <div><p class="text-stone-500 font-bold uppercase text-[9px]">OMSET HARI INI</p><h3 class="text-base font-black font-mono mt-1 text-green-400">Rp <?php echo number_format($omset_hari,0,',','.'); ?></h3></div><span class="bg-green-500/10 p-2 rounded-lg">💵</span>
                </div>
                <div class="bg-[#16191e] border border-stone-800 p-4 rounded-xl flex justify-between items-center">
                    <div><p class="text-stone-500 font-bold uppercase text-[9px]">OMSET BULAN INI</p><h3 class="text-base font-black font-mono mt-1 text-blue-400">Rp <?php echo number_format($omset_bulan,0,',','.'); ?></h3></div><span class="bg-blue-500/10 p-2 rounded-lg">📊</span>
                </div>
                <div class="bg-[#16191e] border border-stone-800 p-4 rounded-xl flex justify-between items-center">
                    <div><p class="text-stone-500 font-bold uppercase text-[9px]">PESANAN AKTIF</p><h3 class="text-base font-black font-mono mt-1 text-amber-400"><?php echo $pesanan_aktif; ?> Antrean</h3></div><span class="bg-amber-500/10 p-2 rounded-lg">⏳</span>
                </div>
                <div class="bg-[#16191e] border border-stone-800 p-4 rounded-xl flex justify-between items-center">
                    <div><p class="text-stone-500 font-bold uppercase text-[9px]">MEJA TERISI</p><h3 class="text-base font-black font-mono mt-1 text-red-400"><?php echo $meja_terisi; ?> Meja</h3></div><span class="bg-red-500/10 p-2 rounded-lg">📍</span>
                </div>
            </div>

            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <h3 class="text-xs font-black text-stone-300 uppercase tracking-wider">🔥 Monitor Antrean Pesanan Masuk (Realtime)</h3>
                    <span class="text-[10px] text-stone-500 italic">Auto-refresh setiap 15 detik...</span>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 text-[11px]">
                    <?php
                    $statuses = ['Menunggu' => 'bg-red-600', 'Diproses' => 'bg-blue-600', 'Siap Diambil' => 'bg-amber-500', 'Selesai' => 'bg-green-500'];
                    foreach ($statuses as $st => $btn_color) {
                    ?>
                    <div class="bg-[#16191e] border border-stone-800 p-3 rounded-xl space-y-3">
                        <div class="flex justify-between font-bold border-b border-stone-800 pb-2">
                            <span class="tracking-wide"><?php echo $st; ?></span>
                            <span class="bg-stone-800 px-1.5 py-0.5 rounded text-[10px] text-stone-300"><?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM pesanan WHERE status='$st' AND (status!='Selesai' OR DATE(waktu)='$hari_ini')")); ?></span>
                        </div>
                        <div class="space-y-2">
                            <?php
                            $q = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE status='$st' " . ($st == 'Selesai' ? "AND DATE(waktu)='$hari_ini'" : "") . " ORDER BY id ASC");
                            while ($r = mysqli_fetch_assoc($q)) {
                                echo "<div class='bg-[#1c2026] p-3 rounded-lg border border-stone-800/80 hover:border-stone-700 transition'>";
                                echo "<p class='font-bold text-stone-400'>#KS-".$r['id']."</p>";
                                echo "<p class='text-orange-400 font-bold mt-1 text-xs'>📍 Meja: ".$r['meja']."</p>";
                                echo "<p class='text-stone-300 font-mono text-[10px] mt-1 bg-black/20 p-1.5 rounded border border-stone-800/40 leading-relaxed'>".$r['items']."</p>";
                                if ($st == 'Menunggu') echo "<a href='admin.php?update_status=Diproses&id=".$r['id']."' class='w-full text-center bg-blue-600 text-white font-bold py-1.5 rounded-lg block text-[10px] mt-2.5 shadow hover:bg-blue-500 transition'>Proses Koki ➔</a>";
                                if ($st == 'Diproses') echo "<a href='admin.php?update_status=Siap Diambil&id=".$r['id']."' class='w-full text-center bg-amber-500 text-stone-950 font-black py-1.5 rounded-lg block text-[10px] mt-2.5 shadow hover:bg-amber-400 transition'>Siap Diantar ➔</a>";
                                if ($st == 'Siap Diambil') echo "<a href='admin.php?update_status=Selesai&id=".$r['id']."' class='w-full text-center bg-green-500 text-stone-950 font-black py-1.5 rounded-lg block text-[10px] mt-2.5 shadow hover:bg-green-400 transition'>Selesaikan Bill ✔</a>";
                                echo "</div>";
                            } if(mysqli_num_rows($q)==0) echo "<p class='text-stone-600 text-center py-4 italic text-[10px]'>Tidak ada pesanan</p>";
                            ?>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>

        <?php } else if ($page == 'menu') { ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 text-xs">
                <div class="bg-[#16191e] border border-stone-800 p-4 rounded-xl h-fit space-y-4">
                    <h3 class="font-bold text-red-500 uppercase tracking-wider">➕ Tambah Menu Baru</h3>
                    <form action="admin.php?page=menu" method="POST" class="space-y-3">
                        <div><label class="block text-stone-400 mb-1">Nama Kuliner</label><input type="text" name="nama_menu" required class="w-full bg-[#1c2026] border border-stone-800 p-2 rounded-lg text-white outline-none focus:border-red-500"></div>
                        <div><label class="block text-stone-400 mb-1">Harga (Rp)</label><input type="number" name="harga" required class="w-full bg-[#1c2026] border border-stone-800 p-2 rounded-lg text-white outline-none focus:border-red-500"></div>
                        <div><label class="block text-stone-400 mb-1">Kategori</label>
                            <select name="kategori" class="w-full bg-[#1c2026] border border-stone-800 p-2 rounded-lg text-white outline-none focus:border-red-500">
                                <option value="Makanan Berat">Makanan Berat</option><option value="Coffee">Coffee</option><option value="Non-Coffee">Non-Coffee</option><option value="Dessert">Dessert</option>
                            </select>
                        </div>
                        <div><label class="block text-stone-400 mb-1">URL Link Gambar</label><input type="text" name="gambar" class="w-full bg-[#1c2026] border border-stone-800 p-2 rounded-lg text-white outline-none focus:border-red-500" value="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400"></div>
                        <button type="submit" name="tambah_menu" class="w-full bg-red-600 font-bold py-2 rounded-lg text-white hover:bg-red-500 cursor-pointer shadow">Simpan Menu</button>
                    </form>
                </div>
                <div class="bg-[#16191e] border border-stone-800 p-4 rounded-xl lg:col-span-2 space-y-3">
                    <h3 class="font-bold text-stone-300 uppercase tracking-wider">📋 Daftar Menu Cafe Saat Ini</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead><tr class="border-b border-stone-800 text-stone-500 font-bold text-[10px] uppercase"><th class="p-2">Gambar</th><th class="p-2">Nama</th><th class="p-2">Kategori</th><th class="p-2">Harga</th><th class="p-2 text-center">Aksi</th></tr></thead>
                            <tbody>
                                <?php
                                $qm = mysqli_query($koneksi, "SELECT * FROM produk_menu ORDER BY id DESC");
                                while($rm = mysqli_fetch_assoc($qm)){
                                ?>
                                <tr class="border-b border-stone-800/40 text-stone-400 hover:bg-stone-800/10">
                                    <td class="p-2"><img src="<?php echo $rm['gambar']; ?>" class="w-8 h-8 object-cover rounded shadow"></td>
                                    <td class="p-2 font-bold text-stone-200"><?php echo $rm['nama_menu']; ?></td>
                                    <td class="p-2"><?php echo $rm['kategori']; ?></td>
                                    <td class="p-2 font-mono text-orange-400">Rp <?php echo number_format($rm['harga'],0,',','.'); ?></td>
                                    <td class="p-2 text-center"><a href="admin.php?hapus_menu=<?php echo $rm['id']; ?>" onclick="return confirm('Hapus item menu ini?')" class="bg-red-600/20 text-red-400 px-2 py-1 rounded text-[10px] hover:bg-red-600 hover:text-white transition">Hapus</a></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        <?php } else if ($page == 'kategori') { ?>
            <div class="bg-[#16191e] border border-stone-800 p-5 rounded-xl text-xs space-y-4">
                <h3 class="font-bold text-stone-300 uppercase tracking-wider">📁 Pengaturan Klasifikasi Kategori</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
                    <div class="bg-[#1c2026] border border-stone-800 p-4 rounded-xl shadow-md"><span class="text-2xl block mb-1">🍱</span><p class="font-bold text-stone-200">Makanan Berat</p></div>
                    <div class="bg-[#1c2026] border border-stone-800 p-4 rounded-xl shadow-md"><span class="text-2xl block mb-1">☕</span><p class="font-bold text-stone-200">Coffee</p></div>
                    <div class="bg-[#1c2026] border border-stone-800 p-4 rounded-xl shadow-md"><span class="text-2xl block mb-1">🍹</span><p class="font-bold text-stone-200">Non-Coffee</p></div>
                    <div class="bg-[#1c2026] border border-stone-800 p-4 rounded-xl shadow-md"><span class="text-2xl block mb-1">🍰</span><p class="font-bold text-stone-200">Dessert</p></div>
                </div>
            </div>

        <?php } else if ($page == 'meja') { ?>
            <div class="bg-[#16191e] border border-stone-800 p-5 rounded-xl text-xs space-y-4">
                <h3 class="font-bold text-stone-300 uppercase tracking-wider">📍 Cetak Nomor Meja & Link QR Pemesanan</h3>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 text-center">
                    <?php for($i=1; $i<=10; $i++){ ?>
                    <div class="bg-[#1c2026] border border-stone-800 p-4 rounded-xl space-y-2 shadow-sm">
                        <h4 class="text-xl font-black text-red-500 font-mono">MEJA <?php echo $i; ?></h4>
                        <p class="text-[9px] text-stone-500 font-mono">menu.php?meja=<?php echo $i; ?></p>
                        <button class="bg-stone-800 text-stone-300 px-2 py-0.5 rounded text-[9px] font-bold shadow-sm hover:bg-stone-700">Cetak QR</button>
                    </div>
                    <?php } ?>
                </div>
            </div>

        <?php } else if ($page == 'qris') { ?>
            <div class="bg-[#16191e] border border-stone-800 p-5 rounded-xl text-xs text-center space-y-4">
                <h3 class="font-bold text-stone-300 uppercase text-left tracking-wider">🖼️ Manajemen Barcode E-Wallet QRIS Kafe</h3>
                <div class="max-w-xs mx-auto border border-stone-200 p-4 bg-white rounded-2xl shadow-xl">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=CAFE_EMPAT_QRIS_PAYMENT" class="w-full mx-auto">
                    <p class="text-stone-900 font-black tracking-widest mt-2">QRIS CAFE_EMPAT</p>
                </div>
                <p class="text-[10px] text-stone-500">QRIS dinamis otomatis terhubung dengan sistem keranjang checkout konsumen.</p>
            </div>

        <?php } else if ($page == 'laporan') { ?>
            <div class="bg-[#16191e] border border-stone-800 rounded-xl p-5 space-y-4">
                <h3 class="text-sm font-black text-red-500 tracking-wide uppercase">📈 LAPORAN RIWAYAT PENJUALAN PENUH</h3>
                <div class="overflow-x-auto text-xs">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-stone-800 text-stone-500 font-bold uppercase text-[10px]">
                                <th class="p-3">ID Nota</th>
                                <th class="p-3">Waktu Transaksi</th>
                                <th class="p-3 text-center">No Meja</th>
                                <th class="p-3">Daftar Belanja Menu</th>
                                <th class="p-3 text-right">Total Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $res = mysqli_query($koneksi, "SELECT * FROM pesanan ORDER BY id DESC");
                            while($row = mysqli_fetch_assoc($res)) {
                            ?>
                                <tr class="border-b border-stone-800/40 text-stone-400 hover:bg-stone-800/10">
                                    <td class="p-3 font-mono">#KS-<?php echo $row['id']; ?></td>
                                    <td class="p-3 text-stone-500"><?php echo $row['waktu']; ?></td>
                                    <td class="p-3 text-center font-bold text-stone-200">Meja <?php echo $row['meja']; ?></td>
                                    <td class="p-3 font-mono text-[10px] text-stone-300"><?php echo $row['items']; ?></td>
                                    <td class="p-3 text-right font-mono text-green-400 font-bold">Rp <?php echo number_format($row['total'],0,',','.'); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php } ?>

    </main>
</body>
</html>