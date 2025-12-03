<?php
include 'header.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: login.php");
    exit();
}

// Get pending orders
$orders_sql = "SELECT o.*, p.nama as product_name, u.nama as buyer_name, s.nama as seller_name 
               FROM orders o 
               JOIN products p ON o.product_id = p.id 
               JOIN users u ON o.buyer_id = u.id 
               JOIN users s ON p.seller_id = s.id 
               WHERE o.status = 'pending' 
               ORDER BY o.created_at DESC";
$orders_result = $conn->query($orders_sql);
?>

<main class="max-w-7xl mx-auto px-2 sm:px-4 lg:px-6 py-4 sm:py-6">
    <!-- Header -->
    <div class="mb-6 sm:mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-white mb-2">Kelola Pesanan</h1>
        <p class="text-gray-400 text-sm sm:text-base">Konfirmasi atau tolak pesanan yang menunggu verifikasi</p>
    </div>

    <!-- Orders Card -->
    <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl sm:rounded-2xl shadow-2xl p-4 sm:p-6">
        <!-- Card Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4 sm:mb-6">
            <h2 class="text-lg sm:text-xl font-bold text-white mb-2 sm:mb-0">Pesanan Menunggu Konfirmasi</h2>
            <div class="bg-[#5800d4] text-white px-3 py-1 rounded-full text-xs font-bold">
                <?php echo $orders_result->num_rows; ?> Pesanan
            </div>
        </div>

        <?php if ($orders_result->num_rows > 0): ?>
            <!-- Desktop Table -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-400">
                    <thead class="text-xs uppercase bg-gray-800 text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3">Pembeli</th>
                            <th class="px-4 py-3">Penjual</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Bukti Bayar</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $orders_result->fetch_assoc()): ?>
                            <tr class="border-b border-gray-800 hover:bg-gray-800/50 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-white"><?php echo $order['product_name']; ?></div>
                                    <div class="text-xs text-gray-500 mt-1">Qty: <?php echo $order['quantity']; ?></div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-white"><?php echo $order['buyer_name']; ?></div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-white"><?php echo $order['seller_name']; ?></div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-[#C4B5FD]">Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></div>
                                </td>
                                <td class="px-4 py-3">
                                    <?php if ($order['bukti_bayar']): ?>
                                        <a href="uploads/<?php echo $order['bukti_bayar']; ?>" target="_blank"
                                            class="text-[#C4B5FD] hover:text-purple-400 font-medium text-sm transition-colors flex items-center space-x-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            <span>Lihat Bukti</span>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-gray-500 text-sm">Tidak ada</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex space-x-2">
                                        <form action="proses_konfirmasi_bayar.php" method="POST" class="inline">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <input type="hidden" name="seller_id" value="<?php
                                                                                            $seller_id_sql = "SELECT seller_id FROM products WHERE id = '{$order['product_id']}'";
                                                                                            $seller_id_result = $conn->query($seller_id_sql);
                                                                                            $seller = $seller_id_result->fetch_assoc();
                                                                                            echo $seller['seller_id'];
                                                                                            ?>">
                                            <input type="hidden" name="total_harga" value="<?php echo $order['total_harga']; ?>">
                                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg font-bold text-xs transition-all duration-300 transform hover:scale-105 active:scale-95 flex items-center space-x-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                <span>Konfirmasi</span>
                                            </button>
                                        </form>
                                        <form action="proses_admin_konfirmasi.php" method="POST" class="inline">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <input type="hidden" name="action" value="reject">
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg font-bold text-xs transition-all duration-300 transform hover:scale-105 active:scale-95 flex items-center space-x-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                                <span>Tolak</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="lg:hidden space-y-4">
                <?php
                // Reset pointer untuk mobile view
                $orders_result->data_seek(0);
                while ($order = $orders_result->fetch_assoc()):
                ?>
                    <div class="bg-gray-800/50 border border-gray-700 rounded-xl p-4 space-y-3">
                        <!-- Product Info -->
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h3 class="font-semibold text-white text-sm"><?php echo $order['product_name']; ?></h3>
                                <p class="text-gray-400 text-xs mt-1">Qty: <?php echo $order['quantity']; ?></p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-[#C4B5FD] text-sm">Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></p>
                            </div>
                        </div>

                        <!-- User Info -->
                        <div class="grid grid-cols-2 gap-4 text-xs">
                            <div>
                                <p class="text-gray-400">Pembeli</p>
                                <p class="text-white font-medium"><?php echo $order['buyer_name']; ?></p>
                            </div>
                            <div>
                                <p class="text-gray-400">Penjual</p>
                                <p class="text-white font-medium"><?php echo $order['seller_name']; ?></p>
                            </div>
                        </div>

                        <!-- Payment Proof -->
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-xs">Bukti Bayar</p>
                                <?php if ($order['bukti_bayar']): ?>
                                    <a href="uploads/<?php echo $order['bukti_bayar']; ?>" target="_blank"
                                        class="text-white-500 hover:text-purple-300 font-medium text-xs transition-colors flex items-center space-x-1 mt-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                        <span>Lihat Bukti</span>
                                    </a>
                                <?php else: ?>
                                    <span class="text-gray-500 text-xs">Tidak ada</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex space-x-2 pt-2">
                            <form action="proses_konfirmasi_bayar.php" method="POST" class="flex-1">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <input type="hidden" name="seller_id" value="<?php
                                                                                $seller_id_sql = "SELECT seller_id FROM products WHERE id = '{$order['product_id']}'";
                                                                                $seller_id_result = $conn->query($seller_id_sql);
                                                                                $seller = $seller_id_result->fetch_assoc();
                                                                                echo $seller['seller_id'];
                                                                                ?>">
                                <input type="hidden" name="total_harga" value="<?php echo $order['total_harga']; ?>">
                                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg font-bold text-xs transition-all duration-300 transform hover:scale-105 active:scale-95 flex items-center justify-center space-x-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span>Konfirmasi</span>
                                </button>
                            </form>
                            <form action="proses_admin_konfirmasi.php" method="POST" class="flex-1">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg font-bold text-xs transition-all duration-300 transform hover:scale-105 active:scale-95 flex items-center justify-center space-x-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    <span>Tolak</span>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

        <?php else: ?>
            <!-- Empty State -->
            <div class="text-center py-8 sm:py-12">
                <div class="bg-gray-800/50 rounded-2xl p-6 sm:p-8 max-w-md mx-auto">
                    <div class="bg-gray-700 rounded-xl p-3 w-12 h-12 mx-auto mb-4 flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-300 mb-2">Tidak Ada Pesanan</h3>
                    <p class="text-gray-400 text-sm">Tidak ada pesanan yang menunggu konfirmasi saat ini.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'footer.php'; ?>