<?php
include 'header.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: login.php");
    exit();
}

// Get admin stats
$total_users_sql = "SELECT COUNT(*) as total FROM users WHERE role != 'admin'";
$total_users_result = $conn->query($total_users_sql);
$total_users = $total_users_result->fetch_assoc()['total'];

$total_sellers_sql = "SELECT COUNT(*) as total FROM users WHERE role = 'seller'";
$total_sellers_result = $conn->query($total_sellers_sql);
$total_sellers = $total_sellers_result->fetch_assoc()['total'];

$pending_sellers_sql = "SELECT COUNT(*) as total FROM users WHERE role = 'seller' AND verified = 0";
$pending_sellers_result = $conn->query($pending_sellers_sql);
$pending_sellers = $pending_sellers_result->fetch_assoc()['total'];

$total_products_sql = "SELECT COUNT(*) as total FROM products";
$total_products_result = $conn->query($total_products_sql);
$total_products = $total_products_result->fetch_assoc()['total'];

$total_orders_sql = "SELECT COUNT(*) as total FROM orders";
$total_orders_result = $conn->query($total_orders_sql);
$total_orders = $total_orders_result->fetch_assoc()['total'];

$pending_orders_sql = "SELECT COUNT(*) as total FROM orders WHERE status = 'pending'";
$pending_orders_result = $conn->query($pending_orders_sql);
$pending_orders = $pending_orders_result->fetch_assoc()['total'];

// Count pending withdrawals
$pending_withdrawals_sql = "SELECT COUNT(*) as total FROM withdrawals WHERE status = 'pending'";
$pending_withdrawals_result = $conn->query($pending_withdrawals_sql);
$pending_withdrawals = $pending_withdrawals_result->fetch_assoc()['total'];

$admin_sql = "SELECT saldo_admin FROM users WHERE role = 'admin' LIMIT 1";
$admin_result = $conn->query($admin_sql);
$admin = $admin_result->fetch_assoc();

// Get recent pending sellers
$recent_sellers_sql = "SELECT * FROM users WHERE role = 'seller' AND verified = 0 ORDER BY created_at DESC LIMIT 5";
$recent_sellers_result = $conn->query($recent_sellers_sql);
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold mb-8">Dashboard Admin</h1>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-6">
            <div class="flex items-center">
                <div class="bg-[#5800d4] rounded-lg p-3 mr-4">
                    <span class="text-white text-xl">👥</span>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Total Users</p>
                    <p class="text-2xl font-bold"><?php echo $total_users; ?></p>
                </div>
            </div>
        </div>

        <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-6">
            <div class="flex items-center">
                <div class="bg-green-600 rounded-lg p-3 mr-4">
                    <span class="text-white text-xl">🏪</span>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Total Seller</p>
                    <p class="text-2xl font-bold"><?php echo $total_sellers; ?></p>
                </div>
            </div>
        </div>

        <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-6">
            <div class="flex items-center">
                <div class="bg-yellow-600 rounded-lg p-3 mr-4">
                    <span class="text-white text-xl">⏳</span>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Pending Seller</p>
                    <p class="text-2xl font-bold"><?php echo $pending_sellers; ?></p>
                </div>
            </div>
        </div>

        <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-6">
            <div class="flex items-center">
                <div class="bg-purple-600 rounded-lg p-3 mr-4">
                    <span class="text-white text-xl">💰</span>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Komisi Admin (5%)</p>
                    <p class="text-2xl font-bold text-green-400">Rp <?php echo number_format($admin['saldo_admin'], 0, ',', '.'); ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Pending Sellers -->
        <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold">Seller Menunggu Verifikasi</h3>
                <a href="admin_verifikasi.php" class="text-[#5800d4] hover:text-purple-400 text-sm font-medium">Lihat Semua</a>
            </div>

            <?php if ($recent_sellers_result->num_rows > 0): ?>
                <div class="space-y-4">
                    <?php while ($seller = $recent_sellers_result->fetch_assoc()): ?>
                        <div class="bg-gray-800 rounded-lg p-4">
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-semibold"><?php echo $seller['nama']; ?></h4>
                                <span class="px-2 py-1 rounded text-xs font-medium bg-yellow-900/50 text-yellow-300">
                                    Menunggu
                                </span>
                            </div>
                            <p class="text-sm text-gray-400">Email: <?php echo $seller['email']; ?></p>
                            <p class="text-sm text-gray-400">No. HP: <?php echo $seller['no_hp']; ?></p>
                            <p class="text-xs text-gray-500 mt-2">Daftar: <?php echo date('d/m/Y H:i', strtotime($seller['created_at'])); ?></p>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p class="text-gray-400 text-center py-8">Tidak ada seller menunggu verifikasi.</p>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-6">
            <h3 class="text-xl font-bold mb-6">Aksi Cepat</h3>
            <div class="space-y-4">
                <a href="admin_verifikasi.php" class="flex items-center justify-between p-4 bg-gray-800 rounded-lg hover:bg-gray-700 transition-all group relative">
                    <div class="flex items-center">
                        <div class="bg-yellow-600 rounded-lg p-3 mr-4">
                            <span class="text-white">✅</span>
                        </div>
                        <div>
                            <h4 class="font-semibold">Verifikasi Seller</h4>
                            <p class="text-sm text-gray-400">Kelola permintaan verifikasi seller</p>
                        </div>
                    </div>
                    <?php if ($pending_sellers > 0): ?>
                        <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full min-w-6 h-6 flex items-center justify-center animate-pulse">
                            <?php echo $pending_sellers; ?>
                        </span>
                    <?php endif; ?>
                </a>

                <a href="admin_pesanan.php" class="flex items-center justify-between p-4 bg-gray-800 rounded-lg hover:bg-gray-700 transition-all group relative">
                    <div class="flex items-center">
                        <div class="bg-blue-600 rounded-lg p-3 mr-4">
                            <span class="text-white">🛒</span>
                        </div>
                        <div>
                            <h4 class="font-semibold">Kelola Pesanan</h4>
                            <p class="text-sm text-gray-400">Konfirmasi pembayaran dan pesanan</p>
                        </div>
                    </div>
                    <?php if ($pending_orders > 0): ?>
                        <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full min-w-6 h-6 flex items-center justify-center animate-pulse">
                            <?php echo $pending_orders; ?>
                        </span>
                    <?php endif; ?>
                </a>

                <a href="admin_withdraw.php" class="flex items-center justify-between p-4 bg-gray-800 rounded-lg hover:bg-gray-700 transition-all group relative">
                    <div class="flex items-center">
                        <div class="bg-green-600 rounded-lg p-3 mr-4">
                            <span class="text-white">💳</span>
                        </div>
                        <div>
                            <h4 class="font-semibold">Withdraw Seller</h4>
                            <p class="text-sm text-gray-400">Kelola permintaan withdraw seller</p>
                        </div>
                    </div>
                    <?php if ($pending_withdrawals > 0): ?>
                        <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full min-w-6 h-6 flex items-center justify-center animate-pulse">
                            <?php echo $pending_withdrawals; ?>
                        </span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>