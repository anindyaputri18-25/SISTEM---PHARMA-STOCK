<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// Ambil data detail user dari database
$query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$user'");
$data_user = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Pharma Stock</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50 font-sans text-slate-800 flex min-h-screen">

    <aside class="w-64 bg-white border-r border-slate-200 hidden md:flex flex-col sticky top-0 h-screen">
        <div class="p-6 border-b">
            <h1 class="text-xl font-black text-blue-600 uppercase tracking-tighter flex items-center gap-2">
                <i class="fas fa-pills"></i> Pharma <span class="text-slate-800">Stock</span>
            </h1>
        </div>
        
        <div class="flex-1 p-4 space-y-2">
            <p class="text-[10px] font-bold text-slate-400 uppercase ml-2 mb-4">Menu Utama</p>
            
            <a href="dashboard.php" class="flex items-center gap-3 p-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-blue-600 transition">
                <i class="fas fa-th-large w-5"></i> Dashboard
            </a>
            
            <a href="laporan.php" class="flex items-center gap-3 p-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-blue-600 transition">
                <i class="fas fa-file-alt w-5"></i> Laporan Stok
            </a>

            <a href="profil.php" class="flex items-center gap-3 p-3 rounded-xl bg-blue-50 text-blue-600 font-bold transition shadow-sm shadow-blue-50">
                <i class="fas fa-user-circle w-5"></i> Profil Saya
            </a>
        </div>

        <div class="p-4 border-t">
            <div class="bg-slate-50 p-4 rounded-2xl mb-4 text-center border border-slate-100">
                <p class="text-[10px] text-slate-400 font-bold uppercase">User Aktif</p>
                <p class="text-xs text-slate-600 italic">@<?php echo htmlspecialchars($user); ?> ❤️</p>
            </div>
            <a href="logout.php" class="w-full flex items-center justify-center gap-2 bg-red-50 text-red-600 py-3 rounded-xl font-bold hover:bg-red-500 hover:text-white transition uppercase text-xs tracking-widest">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col">
        <header class="md:hidden bg-white p-4 border-b flex justify-between items-center px-6">
            <h1 class="text-lg font-black text-blue-600 uppercase tracking-tighter">Pharma Stock</h1>
            <a href="logout.php" class="text-red-500 font-bold"><i class="fas fa-sign-out-alt"></i></a>
        </header>

        <div class="container mx-auto px-6 py-10 flex justify-center items-start">
            
            <div class="w-full max-w-2xl bg-white rounded-[3rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden transform transition-all hover:shadow-2xl">
                <div class="h-32 bg-gradient-to-r from-blue-500 to-blue-700 relative"></div>
                
                <div class="px-8 pb-10 -mt-16 text-center relative">
                    <div class="inline-flex p-2 bg-white rounded-full shadow-lg mb-4">
                        <div class="w-28 h-28 bg-slate-100 rounded-full flex items-center justify-center border-4 border-white overflow-hidden">
                            <i class="fas fa-user-tie text-slate-300 text-5xl"></i>
                        </div>
                    </div>

                    <h2 class="text-3xl font-black text-slate-800 lowercase">@<?php echo htmlspecialchars($user); ?></h2>
                    <p class="text-blue-600 font-bold text-sm uppercase tracking-widest mt-1">Administrator Pharma Stock 💊</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-10">
                        <div class="p-6 bg-slate-50 rounded-[2rem] border border-slate-100 text-left hover:bg-white hover:shadow-lg transition-all duration-300 group">
                            <p class="text-[10px] font-bold text-slate-400 uppercase mb-1 group-hover:text-blue-500 transition">Status Akun</p>
                            <p class="text-slate-800 font-black flex items-center gap-2 text-lg">
                                <i class="fas fa-check-circle text-green-500"></i> Aktif
                            </p>
                        </div>
                        
                        <div class="p-6 bg-slate-50 rounded-[2rem] border border-slate-100 text-left hover:bg-white hover:shadow-lg transition-all duration-300 group">
                            <p class="text-[10px] font-bold text-slate-400 uppercase mb-1 group-hover:text-blue-500 transition">Tingkat Akses</p>
                            <p class="text-slate-800 font-black text-lg uppercase tracking-tight">Super Admin</p>
                        </div>
                    </div>

                    <div class="mt-8 p-6 bg-blue-50 rounded-[2rem] border border-blue-100 text-center">
                        <p class="text-xs text-blue-600 font-bold italic leading-relaxed">
                            "Menjaga ketersediaan stok obat adalah menjaga kesehatan banyak orang. Semangat bekerja, sayang! ❤️"
                        </p>
                    </div>

                    <div class="mt-10 flex justify-center gap-4">
                        <a href="dashboard.php" class="px-8 py-3 bg-slate-800 text-white rounded-2xl font-bold hover:bg-slate-700 transition shadow-lg shadow-slate-200 active:scale-95 flex items-center gap-2">
                            <i class="fas fa-arrow-left text-xs"></i> Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <footer class="mt-auto p-6 text-center text-slate-400 text-xs tracking-widest uppercase font-bold italic">
            Pharma Stock v1.0 • 2026 💊
        </footer>
    </main>

</body>
</html>