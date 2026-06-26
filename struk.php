<?php
session_start();
if (!isset($_SESSION['sukses_data'])) {
    header("Location: index.php"); exit;
}
$data = $_SESSION['sukses_data'];
$meja = $data['meja'];
$items = $data['items'];
$total = $data['total'];
$waktu = $data['waktu'];
unset($_SESSION['sukses_data']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>STRUK BELANJA</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        @media print { body { background: white; color: black; } .no-print { display: none; } .struk-box { border: none; box-shadow: none; margin: 0; max-w: 100%; } }
    </style>
</head>
<body class="bg-[#131110] text-stone-900 min-h-screen flex flex-col items-center justify-center p-4">
    <div class="no-print w-full max-w-sm bg-emerald-950/60 text-emerald-400 p-4 border border-emerald-900/60 rounded-xl text-center font-bold text-xs mb-4 space-y-2 shadow-lg">
        <p>🎉 TRANSAKSI SUKSES MASUK MYSQL!</p>
        <div class="flex justify-center gap-3 pt-1">
            <button onclick="window.print()" class="bg-emerald-500 text-stone-950 text-[10px] px-3 py-1.5 rounded-lg uppercase font-black cursor-pointer">🖨️ Cetak Nota</button>
            <a href="index.php" class="bg-stone-800 text-stone-300 text-[10px] px-3 py-1.5 rounded-lg uppercase font-black">Menu Utama</a>
        </div>
    </div>

    <div class="struk-box w-full max-w-xs bg-white p-6 shadow-2xl rounded-sm border border-stone-300 font-mono text-[11px] space-y-4">
        <div class="text-center border-b border-dashed border-stone-400 pb-3">
            <h2 class="font-black text-sm tracking-wider">☕ CAFE EMPAT</h2>
            <p class="text-[9px] text-stone-500">Kawasan Kuliner Mahasiswa No. 4</p>
            <p class="text-[9px] text-stone-400 mt-1"><?php echo $waktu; ?></p>
        </div>
        <div class="space-y-1">
            <p><span class="font-bold">NOMOR MEJA :</span> <?php echo $meja; ?></p>
            <p class="font-bold border-b border-stone-200 pb-1 mt-2 text-stone-500">RINCIAN KULINER:</p>
            <p class="text-stone-700 leading-relaxed"><?php echo $items; ?></p>
        </div>
        <div class="border-t border-dashed border-stone-400 pt-3 flex justify-between font-black text-xs">
            <span>TOTAL:</span>
            <span>Rp <?php echo number_format($total,0,',','.'); ?></span>
        </div>
        <div class="text-center text-[9px] text-stone-400 pt-4 border-t border-stone-200">
            <p>Terima kasih atas orderan Anda!</p>
        </div>
    </div>

    <script>
        window.onload = function() { setTimeout(function() { window.print(); }, 400); }
    </script>
</body>
</html>