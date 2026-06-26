<?php
$meja = $_POST['meja'] ?? '04';
$total = $_POST['total'] ?? 0;
$items = $_POST['items'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAFE EMPAT - Metode Pembayaran</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-[#f5f2eb] text-stone-800 min-h-screen flex flex-col justify-center items-center p-4">

    <div class="max-w-md w-full bg-white rounded-3xl p-6 shadow-xl border border-stone-200 space-y-6">
        <div class="text-center">
            <h2 class="text-lg font-black font-serif uppercase tracking-wider text-[#2c1107]">PILIH METODE PEMBAYARAN</h2>
            <p class="text-[10px] uppercase font-bold text-stone-400 tracking-widest mt-0.5">Meja Pemesan: <?php echo htmlspecialchars($meja); ?></p>
        </div>
        
        <div class="bg-amber-50 p-4 rounded-2xl text-xs font-black text-amber-950 flex justify-between border border-amber-100">
            <span>TOTAL BELANJA:</span>
            <span class="text-sm">Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
        </div>

        <div id="box-qrcode" class="flex flex-col items-center justify-center p-4 bg-stone-50 border border-stone-200 rounded-2xl space-y-2">
            <p class="text-[10px] font-black text-amber-900 uppercase tracking-widest">Silakan Scan QRIS Di Bawah Ini:</p>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=QRIS_CAFE_EMPAT_PAYMENT" alt="QRIS Cafe Empat" class="w-44 h-44 object-contain rounded-xl shadow-md border-4 border-white bg-white">
            <p class="text-[9px] text-stone-400 text-center">Total Tagihan: Rp <?php echo number_format($total, 0, ',', '.'); ?></p>
        </div>

        <form action="struk.php" method="POST" class="space-y-4">
            <input type="hidden" name="meja" value="<?php echo htmlspecialchars($meja); ?>">
            <input type="hidden" name="total" value="<?php echo $total; ?>">
            <input type="hidden" name="items" value="<?php echo htmlspecialchars($items); ?>">

            <label class="flex items-center justify-between p-4 bg-stone-50 border-2 border-stone-200 rounded-2xl cursor-pointer hover:border-[#2c1107] transition-all group">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-white border border-stone-200 rounded-xl flex items-center justify-center p-1.5 shadow-sm">
                        <svg class="w-full h-full text-stone-800" fill="currentColor" viewBox="0 0 24 24"><path d="M3 3h6v6H3V3zm2 2v2h2V5H5zm8-2h6v6h-6V3zm2 2v2h2V5h-2zM3 13h6v6H3v-6zm2 2v2h2v-2H5zm13-2h3v2h-3v-2zm-2 2h2v2h-2v-2zm2 2h3v3h-3v-3zm-4 1h2v2h-2v-2zm2-3h2v2h-2v-2zm-4-2h2v2h-2v-2zm2-2h2v2h-2V9zm-2 2h2v2h-2v-2z"/></svg>
                    </div>
                    <div>
                        <span class="font-black text-base text-stone-900 block">QRIS Code</span>
                        <span class="text-[10px] text-stone-400 block">Bayar otomatis via e-wallet</span>
                    </div>
                </div>
                <input type="radio" name="metode" value="QRIS" checked onclick="toggleQR(true)" class="w-5 h-5 accent-[#2c1107]">
            </label>

            <label class="flex items-center justify-between p-4 bg-stone-50 border-2 border-stone-200 rounded-2xl cursor-pointer hover:border-[#2c1107] transition-all group">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-white border border-stone-200 rounded-xl flex items-center justify-center shadow-sm">
                        <svg class="w-7 h-7 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <span class="font-black text-base text-stone-900 block">Bayar di Kasir</span>
                        <span class="text-[10px] text-stone-400 block">Bayar cash di meja kasir</span>
                    </div>
                </div>
                <input type="radio" name="metode" value="Kasir" onclick="toggleQR(false)" class="w-5 h-5 accent-[#2c1107]">
            </label>

            <button type="submit" class="w-full bg-[#2c1107] text-amber-400 font-black py-4 rounded-xl text-xs uppercase tracking-widest shadow-md hover:bg-stone-900 transition-colors mt-2">
                LANJUT CETAK NOTA 📄
            </button>
        </form>
    </div>

    <script>
        function toggleQR(show) {
            const qrBox = document.getElementById('box-qrcode');
            if(show) {
                qrBox.style.display = 'flex';
            } else {
                qrBox.style.display = 'none';
            }
        }
    </script>

</body>
</html>