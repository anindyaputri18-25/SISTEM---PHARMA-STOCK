<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    // 1. Ambil data dan bersihkan untuk keamanan
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // 2. CEK APAKAH USERNAME SUDAH ADA DI DATABASE
    $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");

    if (mysqli_num_rows($cek_user) > 0) {
        // JIKA ADA: Kasih warning dan biarkan tetap di halaman register (otomatis reset karena refresh)
        echo "<script>
                alert('Gagal! Username sudah digunakan. Silakan gunakan nama lain.');
                window.location='register.php';
              </script>";
    } else {
        // JIKA TIDAK ADA: Baru masukkan ke database
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (username, password) VALUES ('$username', '$password_hash')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>
                    alert('Registrasi Berhasil!');
                    window.location='login.php';
                  </script>";
        } else {
            echo "<script>alert('Terjadi kesalahan sistem.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Pharma Stock</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-50 flex items-center justify-center h-screen">
    <div class="bg-white p-10 rounded-[2rem] shadow-2xl w-full max-w-sm">
        <h2 class="text-2xl font-black text-center text-gray-800">BUAT AKUN</h2>
        <form method="POST" class="mt-6 space-y-4">
            <input type="text" name="username" placeholder="Username" required class="w-full p-3 border rounded-xl outline-blue-500">
            <input type="password" name="password" placeholder="Password" required class="w-full p-3 border rounded-xl outline-blue-500">
            <button name="register" class="w-full bg-blue-600 text-white py-3 rounded-xl font-bold">DAFTAR SEKARANG</button>
        </form>
        <p class="mt-4 text-center text-sm">Sudah punya akun? <a href="login.php" class="text-blue-600 font-bold">Login</a></p>
    </div>
</body>
</html>