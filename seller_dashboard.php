<?php
// seller_dashboard.php - TAMBAHKAN INI DI PALING ATAS
ob_start();

include 'header.php';

if (!isLoggedIn() || !isSeller()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle complete order
if (isset($_POST['complete_order'])) {
    $order_id = $conn->real_escape_string($_POST['order_id']);

    // Update order status to completed
    $update_sql = "UPDATE orders SET status = 'completed' WHERE id = '$order_id'";
    if ($conn->query($update_sql) === TRUE) {
        // Get order details for notification
        $order_sql = "SELECT o.*, u.nama as buyer_name, u.email as buyer_email, p.nama as product_name 
                     FROM orders o 
                     JOIN users u ON o.buyer_id = u.id 
                     JOIN products p ON o.product_id = p.id 
                     WHERE o.id = '$order_id'";
        $order_result = $conn->query($order_sql);
        $order_details = $order_result->fetch_assoc();

        header("Location: seller_dashboard.php?success=Pesanan berhasil diselesaikan dan pembeli telah diberitahu");
        exit();
    } else {
        header("Location: seller_dashboard.php?error=Gagal menyelesaikan pesanan");
        exit();
    }
}

// Get seller stats
$products_sql = "SELECT COUNT(*) as total_products FROM products WHERE seller_id = '$user_id'";
$products_result = $conn->query($products_sql);
$total_products = $products_result->fetch_assoc()['total_products'];

$sold_sql = "SELECT COUNT(*) as total_sold FROM products WHERE seller_id = '$user_id' AND status = 'sold'";
$sold_result = $conn->query($sold_sql);
$total_sold = $sold_result->fetch_assoc()['total_sold'];

$orders_sql = "SELECT COUNT(*) as total_orders FROM orders o 
               JOIN products p ON o.product_id = p.id 
               WHERE p.seller_id = '$user_id' AND o.status = 'paid'";
$orders_result = $conn->query($orders_sql);
$total_orders = $orders_result->fetch_assoc()['total_orders'];

$user_sql = "SELECT saldo FROM users WHERE id = '$user_id'";
$user_result = $conn->query($user_sql);
$user = $user_result->fetch_assoc();

// Get recent orders
$recent_orders_sql = "SELECT o.*, p.nama as product_name, u.nama as buyer_name 
                      FROM orders o 
                      JOIN products p ON o.product_id = p.id 
                      JOIN users u ON o.buyer_id = u.id 
                      WHERE p.seller_id = '$user_id' 
                      ORDER BY o.created_at DESC LIMIT 5";
$recent_orders_result = $conn->query($recent_orders_sql);
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold mb-8">Dashboard Seller</h1>

    <!-- Alert Success -->
    <?php if (isset($_GET['success'])): ?>
        <div class="bg-green-900/90 backdrop-blur border border-green-700 rounded-xl shadow-2xl p-4 mb-6">
            <div class="flex items-center space-x-3">
                <div class="bg-green-600 rounded-full p-2">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-green-200 font-medium">Sukses!</p>
                    <p class="text-green-300 text-sm"><?php echo htmlspecialchars($_GET['success']); ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Alert Error -->
    <?php if (isset($_GET['error'])): ?>
        <div class="bg-red-900/90 backdrop-blur border border-red-700 rounded-xl shadow-2xl p-4 mb-6">
            <div class="flex items-center space-x-3">
                <div class="bg-red-600 rounded-full p-2">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-red-200 font-medium">Error!</p>
                    <p class="text-red-300 text-sm"><?php echo htmlspecialchars($_GET['error']); ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-6">
            <div class="flex items-center">
                <div class="bg-[#5800d4] rounded-lg p-3 mr-4">
                    <span class="text-white text-xl">📦</span>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Total Produk</p>
                    <p class="text-2xl font-bold"><?php echo $total_products; ?></p>
                </div>
            </div>
        </div>

        <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-6">
            <div class="flex items-center">
                <div class="bg-green-600 rounded-lg p-3 mr-4">
                    <span class="text-white text-xl">💰</span>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Total Terjual</p>
                    <p class="text-2xl font-bold"><?php echo $total_sold; ?></p>
                </div>
            </div>
        </div>

        <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-6">
            <div class="flex items-center">
                <div class="bg-blue-600 rounded-lg p-3 mr-4">
                    <span class="text-white text-xl">🛒</span>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Pesanan Baru</p>
                    <p class="text-2xl font-bold"><?php echo $total_orders; ?></p>
                </div>
            </div>
        </div>

        <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-6">
            <div class="flex items-center">
                <div class="bg-purple-600 rounded-lg p-3 mr-4">
                    <span class="text-white text-xl">💳</span>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Saldo Tersedia</p>
                    <p class="text-2xl font-bold text-green-400">Rp <?php echo number_format($user['saldo'], 0, ',', '.'); ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Orders -->
        <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold">Pesanan Terbaru</h3>
            </div>

            <?php if ($recent_orders_result->num_rows > 0): ?>
                <div class="space-y-4">
                    <?php while ($order = $recent_orders_result->fetch_assoc()): ?>
                        <div class="bg-gray-800 rounded-lg p-4">
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-semibold"><?php echo $order['product_name']; ?></h4>
                                <span class="px-2 py-1 rounded text-xs font-medium 
                                <?php echo $order['status'] == 'paid' ? 'bg-green-900/50 text-green-300' : ($order['status'] == 'completed' ? 'bg-blue-900/50 text-blue-300' : ($order['status'] == 'pending' ? 'bg-yellow-900/50 text-yellow-300' : 'bg-gray-900/50 text-gray-300')); ?>">
                                    <?php
                                    $status_text = [
                                        'pending' => 'Menunggu',
                                        'paid' => 'Dibayar',
                                        'completed' => 'Selesai',
                                        'cancelled' => 'Dibatalkan'
                                    ];
                                    echo $status_text[$order['status']];
                                    ?>
                                </span>
                            </div>
                            <p class="text-sm text-gray-400 mb-1">Pembeli: <?php echo $order['buyer_name']; ?></p>
                            <p class="text-sm text-[#5800d4] font-bold mb-2">Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></p>

                            <div class="flex justify-between items-center">
                                <p class="text-xs text-gray-500"><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></p>

                                <?php if ($order['status'] == 'paid'): ?>
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <button type="submit" name="complete_order"
                                            class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-lg text-xs font-bold transition-all active:scale-95 flex items-center space-x-1"
                                            onclick="return confirm('Tandai pesanan ini sebagai selesai? Pembeli akan diberitahu.')">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            <span>Selesaikan</span>
                                        </button>
                                    </form>
                                <?php elseif ($order['status'] == 'completed'): ?>
                                    <span class="text-green-400 text-xs font-medium flex items-center space-x-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span>Sudah Selesai</span>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p class="text-gray-400 text-center py-8">Belum ada pesanan.</p>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-6">
            <h3 class="text-xl font-bold mb-6">Aksi Cepat</h3>
            <div class="space-y-4">
                <a href="jual.php" class="flex items-center p-4 bg-gray-800 rounded-lg hover:bg-gray-700 transition-all">
                    <div class="bg-[#5800d4] rounded-lg p-3 mr-4">
                        <span class="text-white">➕</span>
                    </div>
                    <div>
                        <h4 class="font-semibold">Jual Barang Baru</h4>
                        <p class="text-sm text-gray-400">Tambah produk baru ke katalog</p>
                    </div>
                </a>

                <a href="kelola-pesanan.php" class="flex items-center p-4 bg-gray-800 rounded-lg hover:bg-gray-700 transition-all">
                    <div class="bg-blue-600 rounded-lg p-3 mr-4">
                        <span class="text-white">📋</span>
                    </div>
                    <div>
                        <h4 class="font-semibold">Kelola Pesanan</h4>
                        <p class="text-sm text-gray-400">Lihat dan kelola semua pesanan</p>
                    </div>
                </a>

                <a href="saldo.php" class="flex items-center p-4 bg-gray-800 rounded-lg hover:bg-gray-700 transition-all">
                    <div class="bg-green-600 rounded-lg p-3 mr-4">
                        <span class="text-white">💳</span>
                    </div>
                    <div>
                        <h4 class="font-semibold">Kelola Saldo</h4>
                        <p class="text-sm text-gray-400">Lihat saldo dan request withdraw</p>
                    </div>
                </a>

                <a href="profile.php" class="flex items-center p-4 bg-gray-800 rounded-lg hover:bg-gray-700 transition-all">
                    <div class="bg-purple-600 rounded-lg p-3 mr-4">
                        <span class="text-white">👤</span>
                    </div>
                    <div>
                        <h4 class="font-semibold">Edit Profile</h4>
                        <p class="text-sm text-gray-400">Update data pribadi dan bank</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</main>

<?php
include 'footer.php';

// AKHIRI OUTPUT BUFFERING DI PALING BAWAH
ob_end_flush();
?>