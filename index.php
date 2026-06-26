<?php
session_start();
if (isset($_POST['set_meja'])) {
    $_SESSION['no_meja'] = $_POST['no_meja'];
    header("Location: menu.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CAFE EMPAT - START</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-[#191614] text-stone-200 min-h-screen flex items-center justify-center p-4 font-sans">
    <div class="w-full max-w-sm bg-[#260f06] p-8 rounded-2xl border border-amber-950/60 shadow-2xl text-center space-y-6">
        <div>
            <span class="text-5xl block mb-2">☕</span>
            <h1 class="text-xl font-black text-amber-400 font-serif uppercase tracking-wide">CAFE EMPAT</h1>
            <p class="text-[10px] text-stone-400 font-bold uppercase tracking-widest">Silakan Scan atau Input Meja</p>
        </div>

        <div class="bg-white p-3 rounded-xl inline-block shadow-md mx-auto">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data=http://localhost/CAFE_EMPAT/" alt="QR Code Menu">
            <span class="text-[9px] text-stone-600 font-black block mt-1">SCAN ME TO ORDER</span>
        </div>

        <form action="index.php" method="POST" class="space-y-3 text-left">
            <div class="space-y-1">
                <label class="text-xs font-bold text-stone-400 uppercase tracking-wider">Nomor Meja Manual</label>
                <input type="number" name="no_meja" required placeholder="Contoh: 08" class="w-full bg-stone-950 border border-stone-800 p-3 rounded-xl text-center text-amber-400 font-black text-lg focus:outline-none">
            </div>
            <button type="submit" name="set_meja" class="w-full bg-amber-500 text-[#260f06] font-black p-3 rounded-xl uppercase tracking-wider text-xs shadow-lg cursor-pointer">
                Masuk Pilih Menu ➔
            </button>
        </form>
    </div>
</body>
</html>