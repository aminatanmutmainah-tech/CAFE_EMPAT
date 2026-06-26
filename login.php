<?php
session_start();
$koneksi = mysqli_connect("localhost", "root", "", "cafe_empat");

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek username dan password
    if ($username === 'aminatan' && $password === '12345') {
        $_SESSION['admin_login'] = true;
        header("Location: admin.php"); // Langsung lempar ke admin.php yang sudah benar
        exit;
    } else {
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>LOGIN - CAFE EMPAT</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-900 flex items-center justify-center h-screen">
    <div class="bg-[#16191e] p-8 rounded-2xl w-96 border border-stone-700 shadow-2xl">
        <h2 class="text-white text-center font-black text-xl mb-6">LOGIN CAFE_EMPAT</h2>
        <?php if(isset($error)) echo "<p class='text-red-500 text-xs text-center mb-4 font-bold'>Username/Password Salah!</p>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required class="w-full bg-stone-800 text-white p-3 rounded-lg mb-4 border border-stone-600 outline-none focus:border-red-500">
            <input type="password" name="password" placeholder="Password" required class="w-full bg-stone-800 text-white p-3 rounded-lg mb-6 border border-stone-600 outline-none focus:border-red-500">
            <button type="submit" name="login" class="w-full bg-red-600 hover:bg-red-500 text-white font-bold py-3 rounded-lg transition">MASUK SISTEM</button>
        </form>
    </div>
</body>
</html>