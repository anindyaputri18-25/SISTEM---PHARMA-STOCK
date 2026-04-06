<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman: Jika belum login, dilempar ke login.php
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// Logika Tambah Obat
if (isset($_POST['tambah_obat'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_obat']);
    $kat  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $qty  = (int)$_POST['jumlah'];
    $exp  = $_POST['expired'];

    // Query INSERT data obat
    $sql = "INSERT INTO medicines (nama_obat, kategori, jumlah, expired_date) VALUES ('$nama', '$kat', '$qty', '$exp')";
    mysqli_query($conn, $sql);
    
    // Redirect setelah simpan agar tidak duplikat saat refresh
    header("Location: dashboard.php");
    exit();
}

// Logika Hapus Obat
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM medicines WHERE id=$id");
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Pharma Stock</title>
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
            
            <a href="dashboard.php" class="flex items-center gap-3 p-3 rounded-xl bg-blue-50 text-blue-600 font-bold transition">
                <i class="fas fa-th-large w-5"></i> Dashboard
            </a>
            
            <a href="laporan.php" class="flex items-center gap-3 p-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-blue-600 transition">
                <i class="fas fa-file-alt w-5"></i> Laporan Stok
            </a>

            <a href="profil.php" class="flex items-center gap-3 p-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-blue-600 transition">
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
            <h1 class="text-lg font-black text-blue-600 uppercase">Pharma Stock</h1>
            <a href="logout.php" class="text-red-500 font-bold"><i class="fas fa-sign-out-alt"></i></a>
        </header>

        <div class="p-6 lg:p-10">
            <div class="mb-8">
                <h2 class="text-2xl font-black text-slate-800">Selamat Datang di Dashboard 💊</h2>
                <p class="text-slate-500">Kelola stok obat dan inventaris farmasi Anda dengan mudah.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-slate-200/40 border border-slate-100 h-fit">
                    <h3 class="text-lg font-black mb-6 uppercase text-slate-700 flex items-center gap-2">
                        <i class="fas fa-plus-circle text-blue-600"></i> Tambah Stok
                    </h3>
                    <form method="POST" class="space-y-4">
                        <input type="text" name="nama_obat" placeholder="Nama Obat" required 
                            class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 transition">
                        
                        <select name="kategori" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 transition cursor-pointer">
                            <option value="Obat Bebas">Obat Bebas</option>
                            <option value="Obat Keras">Obat Keras</option>
                            <option value="Alat Kesehatan">Alat Kesehatan</option>
                        </select>

                        <div class="grid grid-cols-2 gap-4">
                            <input type="number" name="jumlah" placeholder="Stok" required 
                                class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 transition">
                            <input type="date" name="expired" required 
                                class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 transition">
                        </div>

                        <button name="tambah_obat" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-100 active:scale-95 uppercase tracking-wider">
                            SIMPAN DATA 💊
                        </button>
                    </form>
                </div>

                <div class="lg:col-span-2 bg-white rounded-[2rem] shadow-xl shadow-slate-200/40 border border-slate-100 overflow-hidden">
                    <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                         <h3 class="text-lg font-black uppercase text-slate-700">Daftar Inventaris</h3>
                         <span class="text-xs font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-full uppercase">Update Terbaru</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 border-b">
                                <tr>
                                    <th class="p-5 text-[10px] font-bold text-slate-400 uppercase">Nama Produk</th>
                                    <th class="p-5 text-[10px] font-bold text-slate-400 uppercase text-center">Stok</th>
                                    <th class="p-5 text-[10px] font-bold text-slate-400 uppercase text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php
                                $data = mysqli_query($conn, "SELECT * FROM medicines ORDER BY id DESC");
                                while($row = mysqli_fetch_array($data)):
                                    $stok_color = ($row['jumlah'] <= 20) ? 'text-red-600 font-black' : 'text-blue-600 font-bold';
                                ?>
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="p-5">
                                        <div class="font-bold text-slate-800"><?php echo htmlspecialchars($row['nama_obat']); ?></div>
                                        <div class="text-[10px] text-slate-400 uppercase tracking-widest"><?php echo htmlspecialchars($row['kategori']); ?></div>
                                    </td>
                                    <td class="p-5 text-center <?php echo $stok_color; ?>"><?php echo $row['jumlah']; ?></td>
                                    <td class="p-5 text-center">
                                        <a href="dashboard.php?hapus=<?php echo $row['id']; ?>" onclick="return confirm('Hapus data ini?')" 
                                           class="inline-block p-3 bg-red-50 text-red-400 hover:bg-red-500 hover:text-white transition rounded-xl">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>

</body>
</html>