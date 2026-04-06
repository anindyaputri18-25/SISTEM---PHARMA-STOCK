<?php
include 'koneksi.php';
session_start();

// Proteksi Halaman
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Stok - Pharma Stock</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50 font-sans text-slate-800 flex min-h-screen">

    <aside class="w-64 bg-white border-r border-slate-200 hidden md:flex flex-col sticky top-0 h-screen print:hidden">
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
            
            <a href="laporan.php" class="flex items-center gap-3 p-3 rounded-xl bg-blue-50 text-blue-600 font-bold transition">
                <i class="fas fa-file-alt w-5"></i> Laporan Stok
            </a>

            <a href="profil.php" class="flex items-center gap-3 p-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-blue-600 transition">
                <i class="fas fa-user-circle w-5"></i> Profil Saya
            </a>
        </div>

        <div class="p-4 border-t text-center">
            <div class="bg-slate-50 p-3 rounded-2xl mb-4 border border-slate-100">
                <p class="text-[10px] text-slate-400 font-bold uppercase">User Aktif</p>
                <p class="text-xs text-slate-600 italic">@<?php echo htmlspecialchars($user); ?> ❤️</p>
            </div>
            <a href="logout.php" class="w-full flex items-center justify-center gap-2 bg-red-50 text-red-600 py-3 rounded-xl font-bold hover:bg-red-500 hover:text-white transition">
                <i class="fas fa-sign-out-alt"></i> LOGOUT
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col">
        <nav class="bg-white shadow-sm p-4 flex justify-between items-center px-6 md:px-10 sticky top-0 z-50 border-b print:hidden">
            <div class="flex items-center gap-2">
                <h1 class="text-lg font-black text-slate-800 uppercase">Rekapitulasi <span class="text-blue-600">Stok</span></h1>
            </div>
            
            <button onclick="window.print()" class="bg-blue-600 text-white px-5 py-2 rounded-xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-100 transition flex items-center gap-2">
                <i class="fas fa-print"></i> <span>Cetak</span>
            </button>
        </nav>

        <div class="container mx-auto px-6 py-10">
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 mb-8 text-center shadow-sm print:shadow-none print:border-none">
                <div class="inline-block p-4 bg-blue-50 rounded-2xl mb-4 print:hidden">
                    <i class="fas fa-file-medical text-blue-600 text-3xl"></i>
                </div>
                <h2 class="text-3xl font-black text-slate-800 uppercase tracking-tight">Laporan Inventaris & Supplier 💊</h2>
                <p class="text-slate-500 mt-2">Dicetak pada tanggal: <span class="font-bold text-slate-800"><?php echo date('d F Y'); ?></span></p>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden print:border-slate-300 print:rounded-none">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b">
                        <tr>
                            <th class="p-5 text-[10px] font-bold text-slate-400 uppercase">Produk</th>
                            <th class="p-5 text-[10px] font-bold text-slate-400 uppercase">Supplier Pembelian</th>
                            <th class="p-5 text-[10px] font-bold text-slate-400 uppercase text-center">Jumlah</th>
                            <th class="p-5 text-[10px] font-bold text-slate-400 uppercase text-center">Status</th>
                            <th class="p-5 text-[10px] font-bold text-slate-400 uppercase text-center print:hidden">Hubungi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        <?php
                        $data = mysqli_query($conn, "SELECT * FROM medicines ORDER BY nama_obat ASC");
                        while($row = mysqli_fetch_array($data)):
                            // Logika Status
                            if ($row['jumlah'] <= 0) {
                                $status = '<span class="px-3 py-1 bg-red-100 text-red-600 rounded-full text-[10px] font-black">HABIS</span>';
                            } elseif ($row['jumlah'] <= 20) {
                                $status = '<span class="px-3 py-1 bg-orange-100 text-orange-600 rounded-full text-[10px] font-black">MENIPIS</span>';
                            } else {
                                $status = '<span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-[10px] font-black">AMAN</span>';
                            }
                        ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-5">
                                <div class="font-bold text-slate-800"><?php echo htmlspecialchars($row['nama_obat']); ?></div>
                                <div class="text-[10px] text-slate-400 uppercase"><?php echo htmlspecialchars($row['kategori']); ?></div>
                            </td>
                            <td class="p-5">
                                <div class="text-sm font-semibold text-slate-600"><?php echo htmlspecialchars($row['supplier']); ?></div>
                                <div class="text-[10px] text-slate-400 font-mono"><?php echo htmlspecialchars($row['wa_supplier']); ?></div>
                            </td>
                            <td class="p-5 text-center font-mono font-bold text-blue-600"><?php echo $row['jumlah']; ?></td>
                            <td class="p-5 text-center"><?php echo $status; ?></td>
                            <td class="p-5 text-center print:hidden">
                                <a href="https://wa.me/<?php echo $row['wa_supplier']; ?>?text=Halo%20<?php echo urlencode($row['supplier']); ?>,%20kami%20ingin%20memesan%20stok%20<?php echo urlencode($row['nama_obat']); ?>" 
                                   target="_blank" 
                                   class="inline-flex items-center gap-2 bg-green-500 text-white px-4 py-2 rounded-xl text-[10px] font-black hover:bg-green-600 transition shadow-md shadow-green-100 uppercase">
                                    <i class="fab fa-whatsapp"></i> Order
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <footer class="mt-10 text-center text-slate-400 text-sm italic print:text-slate-800">
                * Laporan stok ini valid dan dihasilkan otomatis oleh Pharma Stock System 💊
            </footer>
        </div>
    </main>

    <style>
        @media print {
            aside, nav, .print\:hidden { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .container { width: 100% !important; max-width: none !important; padding: 0 !important; margin: 0 !important; }
            .bg-white { border: none !important; box-shadow: none !important; }
            .rounded-\[2\.5rem\] { border-radius: 0 !important; }
            table { font-size: 11px; }
            th, td { border: 1px solid #e2e8f0 !important; }
        }
    </style>
</body>
</html>