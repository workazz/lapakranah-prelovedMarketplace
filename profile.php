<?php
include 'header.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = '$user_id'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

// Get additional stats based on role
if ($user['role'] == 'seller') {
    $stats_sql = "SELECT 
        COUNT(*) as total_products,
        SUM(CASE WHEN status = 'sold' THEN 1 ELSE 0 END) as sold_products,
        SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) as available_products
        FROM products WHERE seller_id = '$user_id'";
    $stats_result = $conn->query($stats_sql);
    $stats = $stats_result->fetch_assoc();
} elseif ($user['role'] == 'buyer') {
    $stats_sql = "SELECT 
        COUNT(*) as total_orders,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
        SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_orders
        FROM orders WHERE buyer_id = '$user_id'";
    $stats_result = $conn->query($stats_sql);
    $stats = $stats_result->fetch_assoc();
}
?>

<main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Profile Header -->
    <div class="bg-gradient-to-br from-gray-900 to-purple-900/20 rounded-2xl border border-gray-800 shadow-2xl p-8 mb-8">
        <div class="flex flex-col lg:flex-row items-center lg:items-start space-y-6 lg:space-y-0 lg:space-x-8">
            <!-- Profile Photo -->
            <div class="relative">
                <div class="relative">
                    <img src="uploads/<?php echo $user['foto']; ?>" alt="Profile"
                        class="w-32 h-32 lg:w-40 lg:h-40 rounded-2xl border-4 border-[#5800d4] shadow-2xl object-cover">
                    <div class="absolute -bottom-2 -right-2 bg-[#5800d4] rounded-full p-2 shadow-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Profile Info -->
            <div class="flex-1 text-center lg:text-left">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-4">
                    <div>
                        <h1 class="text-3xl lg:text-4xl font-black bg-gradient-to-r from-white to-purple-200 bg-clip-text text-transparent">
                            <?php echo $user['nama']; ?>
                        </h1>
                        <div class="flex items-center justify-center lg:justify-start space-x-3 mt-2">
                            <span class="bg-gray-800/50 text-[#C4B5FD] px-4 py-1.5 rounded-full text-sm font-bold border border-[#5800d4]/30">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                            <?php if ($user['role'] == 'seller'): ?>
                                <span class="px-4 py-1.5 rounded-full text-sm font-bold <?php echo $user['verified'] ? 'bg-green-500/20 text-green-300 border border-green-500/30' : 'bg-yellow-500/20 text-yellow-300 border border-yellow-500/30'; ?>">
                                    <?php echo $user['verified'] ? '✅ Terverifikasi' : '⏳ Menunggu Verifikasi'; ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Join Date -->
                    <div class="mt-4 lg:mt-0 text-center lg:text-right">
                        <p class="text-gray-400 text-sm">Bergabung</p>
                        <p class="text-white font-semibold"><?php echo date('d F Y', strtotime($user['created_at'])); ?></p>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                    <div class="flex items-center space-x-3 text-gray-300">
                        <div class="bg-gray-800/50 rounded-lg p-2">
                            <svg class="w-5 h-5 text-[#5800d4]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <span><?php echo $user['email']; ?></span>
                    </div>
                    <div class="flex items-center space-x-3 text-gray-300">
                        <div class="bg-gray-800/50 rounded-lg p-2">
                            <svg class="w-5 h-5 text-[#5800d4]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <span><?php echo $user['no_hp'] ?: 'Belum diisi'; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column - Personal Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Personal Information -->
            <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-2xl shadow-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">
                        📋 Informasi Pribadi
                    </h2>
                    <a href="edit_profile.php" class="bg-[#5800d4] hover:bg-purple-700 text-white px-4 py-2 rounded-xl font-bold transition-all duration-300 transform hover:scale-105 active:scale-95 text-sm flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span>Edit</span>
                    </a>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-gray-800/50 rounded-xl p-4">
                            <label class="text-sm text-gray-400 block mb-1">Email</label>
                            <p class="font-semibold"><?php echo $user['email']; ?></p>
                        </div>
                        <div class="bg-gray-800/50 rounded-xl p-4">
                            <label class="text-sm text-gray-400 block mb-1">No. Telepon</label>
                            <p class="font-semibold"><?php echo $user['no_hp'] ?: '-'; ?></p>
                        </div>
                    </div>

                    <div class="bg-gray-800/50 rounded-xl p-4">
                        <label class="text-sm text-gray-400 block mb-1">Alamat</label>
                        <p class="font-semibold"><?php echo $user['alamat'] ?: 'Belum diisi'; ?></p>
                    </div>
                </div>
            </div>

            <!-- Bank Information (Seller Only) -->
            <?php if ($user['role'] == 'seller'): ?>
                <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-2xl shadow-2xl p-6">
                    <h2 class="text-xl font-bold bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent mb-6">
                        🏦 Informasi Bank
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-gray-800/50 rounded-xl p-4">
                            <label class="text-sm text-gray-400 block mb-1">Nama Bank</label>
                            <p class="font-semibold"><?php echo $user['nama_bank'] ?: 'Belum diisi'; ?></p>
                        </div>
                        <div class="bg-gray-800/50 rounded-xl p-4">
                            <label class="text-sm text-gray-400 block mb-1">No. Rekening</label>
                            <p class="font-semibold"><?php echo $user['no_rekening'] ?: 'Belum diisi'; ?></p>
                        </div>
                        <div class="bg-gray-800/50 rounded-xl p-4 md:col-span-2">
                            <label class="text-sm text-gray-400 block mb-1">Atas Nama</label>
                            <p class="font-semibold"><?php echo $user['atas_nama'] ?: 'Belum diisi'; ?></p>
                        </div>
                    </div>

                    <?php if (empty($user['nama_bank']) || empty($user['no_rekening']) || empty($user['atas_nama'])): ?>
                        <div class="mt-4 p-4 bg-yellow-500/10 border border-yellow-500/30 rounded-xl">
                            <p class="text-yellow-300 text-sm flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                <span>Lengkapi informasi bank untuk dapat melakukan withdraw</span>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right Column - Stats & Actions -->
        <div class="space-y-6">
            <!-- Balance Card -->
            <?php if ($user['role'] == 'seller'): ?>
                <div class="bg-gradient-to-br from-green-900/20 to-emerald-900/10 border border-green-800/30 rounded-2xl shadow-2xl p-6">
                    <div class="text-center">
                        <div class="bg-green-500/20 rounded-2xl p-3 inline-block mb-4">
                            <svg class="w-8 h-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-300 mb-2">Saldo Tersedia</h3>
                        <p class="text-3xl font-black text-green-400 mb-2">Rp <?php echo number_format($user['saldo'], 0, ',', '.'); ?></p>
                        <p class="text-xs text-gray-400 mb-4">*Seller menerima 95% dari total penjualan</p>

                        <?php if ($user['saldo'] >= 100000 && !empty($user['nama_bank']) && !empty($user['no_rekening']) && !empty($user['atas_nama'])): ?>
                            <a href="proses_withdraw.php" class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl font-bold transition-all duration-300 transform hover:scale-105 active:scale-95 block text-center">
                                💳 Request Withdraw
                            </a>
                        <?php elseif ($user['saldo'] < 100000): ?>
                            <div class="bg-yellow-500/10 border border-yellow-500/30 rounded-xl p-3">
                                <p class="text-yellow-300 text-sm">Minimal withdraw Rp 100.000</p>
                            </div>
                        <?php else: ?>
                            <div class="bg-yellow-500/10 border border-yellow-500/30 rounded-xl p-3">
                                <p class="text-yellow-300 text-sm">Lengkapi info bank terlebih dahulu</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Quick Stats -->
            <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-2xl shadow-2xl p-6">
                <h3 class="text-lg font-bold bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent mb-4">
                    📊 Statistik
                </h3>

                <div class="space-y-3">
                    <?php if ($user['role'] == 'seller' && isset($stats)): ?>
                        <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-xl">
                            <span class="text-gray-400">Total Produk</span>
                            <span class="font-bold text-[#5800d4]"><?php echo $stats['total_products']; ?></span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-xl">
                            <span class="text-gray-400">Terjual</span>
                            <span class="font-bold text-green-400"><?php echo $stats['sold_products']; ?></span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-xl">
                            <span class="text-gray-400">Tersedia</span>
                            <span class="font-bold text-blue-400"><?php echo $stats['available_products']; ?></span>
                        </div>
                    <?php elseif ($user['role'] == 'buyer' && isset($stats)): ?>
                        <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-xl">
                            <span class="text-gray-400">Total Transaksi</span>
                            <span class="font-bold text-[#5800d4]"><?php echo $stats['total_orders']; ?></span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-xl">
                            <span class="text-gray-400">Menunggu</span>
                            <span class="font-bold text-yellow-400"><?php echo $stats['pending_orders']; ?></span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-xl">
                            <span class="text-gray-400">Dibayar</span>
                            <span class="font-bold text-green-400"><?php echo $stats['paid_orders']; ?></span>
                        </div>
                    <?php elseif ($user['role'] == 'admin'): ?>
                        <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-xl">
                            <span class="text-gray-400">Role</span>
                            <span class="font-bold text-purple-400">Administrator</span>
                        </div>
                        <div class="text-center py-4 text-gray-400">
                            <p>Dashboard admin tersedia di menu navigasi</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-2xl shadow-2xl p-6">
                <h3 class="text-lg font-bold bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent mb-4">
                    ⚡ Aksi Cepat
                </h3>

                <div class="space-y-3">
                    <?php if ($user['role'] == 'seller'): ?>
                        <a href="jual.php" class="flex items-center space-x-3 p-3 bg-gray-800/50 hover:bg-[#5800d4]/20 rounded-xl transition-all duration-300 group">
                            <div class="bg-[#5800d4] rounded-lg p-2 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">Jual Barang Baru</span>
                        </a>
                        <a href="seller_dashboard.php" class="flex items-center space-x-3 p-3 bg-gray-800/50 hover:bg-[#5800d4]/20 rounded-xl transition-all duration-300 group">
                            <div class="bg-[#5800d4] rounded-lg p-2 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">Dashboard Seller</span>
                        </a>
                    <?php elseif ($user['role'] == 'buyer'): ?>
                        <a href="produk.php" class="flex items-center space-x-3 p-3 bg-gray-800/50 hover:bg-[#5800d4]/20 rounded-xl transition-all duration-300 group">
                            <div class="bg-[#5800d4] rounded-lg p-2 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">Jelajahi Produk</span>
                        </a>
                        <a href="transaksi-pembeli.php" class="flex items-center space-x-3 p-3 bg-gray-800/50 hover:bg-[#5800d4]/20 rounded-xl transition-all duration-300 group">
                            <div class="bg-[#5800d4] rounded-lg p-2 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">Lihat Transaksi</span>
                        </a>
                    <?php elseif ($user['role'] == 'admin'): ?>
                        <a href="admin_dashboard.php" class="flex items-center space-x-3 p-3 bg-gray-800/50 hover:bg-[#5800d4]/20 rounded-xl transition-all duration-300 group">
                            <div class="bg-[#5800d4] rounded-lg p-2 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">Dashboard Admin</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>