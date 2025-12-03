<?php
include 'header.php';

if (!isLoggedIn() || !isBuyer()) {
    header("Location: login.php");
    exit();
}

$buyer_id = $_SESSION['user_id'];

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = $conn->real_escape_string($_GET['delete_id']);

    // Check if order belongs to this buyer and status is pending
    $check_sql = "SELECT * FROM orders WHERE id = '$delete_id' AND buyer_id = '$buyer_id' AND status = 'pending'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows == 1) {
        $order = $check_result->fetch_assoc();

        // Delete the order
        $delete_sql = "DELETE FROM orders WHERE id = '$delete_id' AND buyer_id = '$buyer_id'";
        if ($conn->query($delete_sql) === TRUE) {
            // Delete bukti bayar file if exists
            if (!empty($order['bukti_bayar']) && file_exists("uploads/" . $order['bukti_bayar'])) {
                unlink("uploads/" . $order['bukti_bayar']);
            }
            header("Location: transaksi-pembeli.php?success=Transaksi berhasil dihapus");
            exit();
        } else {
            header("Location: transaksi-pembeli.php?error=Gagal menghapus transaksi");
            exit();
        }
    } else {
        header("Location: transaksi-pembeli.php?error=Transaksi tidak ditemukan atau tidak bisa dihapus");
        exit();
    }
}

// Get buyer's orders
$orders_sql = "SELECT o.*, p.nama as product_name, p.foto as product_foto, u.nama as seller_name 
               FROM orders o 
               JOIN products p ON o.product_id = p.id 
               JOIN users u ON p.seller_id = u.id 
               WHERE o.buyer_id = '$buyer_id' 
               ORDER BY o.created_at DESC";
$orders_result = $conn->query($orders_sql);
?>

<main class="max-w-6xl mx-auto px-2 sm:px-4 lg:px-6 py-4 sm:py-6">
    <!-- Header -->
    <div class="mb-6 sm:mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-white mb-2">Riwayat Transaksi</h1>
        <p class="text-gray-400 text-sm sm:text-base">Kelola dan pantau semua transaksi pembelian Anda</p>
    </div>

    <!-- Alert Success -->
    <?php if (isset($_GET['success'])): ?>
        <div id="successAlert" class="bg-green-900/90 backdrop-blur border border-green-700 rounded-xl shadow-2xl p-3 sm:p-4 mb-4 sm:mb-6">
            <div class="flex items-center space-x-2 sm:space-x-3">
                <div class="bg-green-600 rounded-full p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-green-200 font-medium text-sm">Sukses!</p>
                    <p class="text-green-300 text-xs sm:text-sm"><?php echo htmlspecialchars($_GET['success']); ?></p>
                </div>
                <button onclick="closeAlert()" class="text-green-400 hover:text-green-200 transition-colors">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Alert Error -->
    <?php if (isset($_GET['error'])): ?>
        <div id="errorAlert" class="bg-red-900/90 backdrop-blur border border-red-700 rounded-xl shadow-2xl p-3 sm:p-4 mb-4 sm:mb-6">
            <div class="flex items-center space-x-2 sm:space-x-3">
                <div class="bg-red-600 rounded-full p-1.5 sm:p-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-red-200 font-medium text-sm">Error!</p>
                    <p class="text-red-300 text-xs sm:text-sm"><?php echo htmlspecialchars($_GET['error']); ?></p>
                </div>
                <button onclick="closeAlert()" class="text-red-400 hover:text-red-200 transition-colors">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Orders Card -->
    <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl sm:rounded-2xl shadow-2xl p-4 sm:p-6">
        <?php if ($orders_result->num_rows > 0): ?>
            <!-- Desktop Table -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-400">
                    <thead class="text-xs uppercase bg-gray-800 text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3">Penjual</th>
                            <th class="px-4 py-3">Jumlah</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $orders_result->fetch_assoc()): ?>
                            <tr class="border-b border-gray-800 hover:bg-gray-800/50 transition-all">
                                <td class="px-4 py-3">
                                    <div class="flex items-center space-x-3">
                                        <img src="uploads/<?php echo $order['product_foto']; ?>" alt="<?php echo $order['product_name']; ?>" class="w-10 h-10 sm:w-12 sm:h-12 object-cover rounded-lg">
                                        <div>
                                            <div class="font-semibold text-white text-sm"><?php echo $order['product_name']; ?></div>
                                            <?php if ($order['bukti_bayar']): ?>
                                                <a href="uploads/<?php echo $order['bukti_bayar']; ?>" target="_blank" class="text-purple-300 hover:text-purple-200 text-xs transition-colors">
                                                    Lihat Bukti Bayar
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-white text-sm"><?php echo $order['seller_name']; ?></div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm"><?php echo $order['quantity']; ?> item</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-purple-300 text-sm">Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></div>
                                </td>
                                <td class="px-4 py-3">
                                    <?php
                                    $status_color = [
                                        'pending' => 'bg-yellow-900/50 text-yellow-300',
                                        'paid' => 'bg-green-900/50 text-green-300',
                                        'completed' => 'bg-blue-900/50 text-blue-300',
                                        'cancelled' => 'bg-red-900/50 text-red-300'
                                    ];
                                    ?>
                                    <span class="px-2 py-1 rounded-full text-xs font-medium <?php echo $status_color[$order['status']]; ?>">
                                        <?php
                                        $status_text = [
                                            'pending' => 'Menunggu Konfirmasi',
                                            'paid' => 'Dibayar',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Dibatalkan'
                                        ];
                                        echo $status_text[$order['status']];
                                        ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-xs sm:text-sm"><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex space-x-2">
                                        <a href="detail.php?id=<?php echo $order['product_id']; ?>" class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-all duration-300 transform hover:scale-105 active:scale-95 inline-block">
                                            Lihat
                                        </a>
                                        <?php if ($order['status'] == 'pending'): ?>
                                            <button onclick="confirmDelete(<?php echo $order['id']; ?>)" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-all duration-300 transform hover:scale-105 active:scale-95 inline-block">
                                                Hapus
                                            </button>
                                        <?php endif; ?>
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
                        <!-- Product & Seller Info -->
                        <div class="flex items-start space-x-3">
                            <img src="uploads/<?php echo $order['product_foto']; ?>" alt="<?php echo $order['product_name']; ?>" class="w-16 h-16 object-cover rounded-lg flex-shrink-0">
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-white text-sm mb-1 truncate"><?php echo $order['product_name']; ?></h3>
                                <p class="text-gray-400 text-xs mb-2">Penjual: <?php echo $order['seller_name']; ?></p>

                                <!-- Payment Proof -->
                                <?php if ($order['bukti_bayar']): ?>
                                    <a href="uploads/<?php echo $order['bukti_bayar']; ?>" target="_blank" class="text-purple-300 hover:text-purple-200 text-xs transition-colors flex items-center space-x-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                        <span>Lihat Bukti Bayar</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Order Details -->
                        <div class="grid grid-cols-2 gap-4 text-xs">
                            <div>
                                <p class="text-gray-400">Jumlah</p>
                                <p class="text-white font-medium"><?php echo $order['quantity']; ?> item</p>
                            </div>
                            <div>
                                <p class="text-gray-400">Total</p>
                                <p class="text-purple-300 font-bold">Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></p>
                            </div>
                        </div>

                        <!-- Status & Date -->
                        <div class="flex justify-between items-center">
                            <div>
                                <?php
                                $status_color = [
                                    'pending' => 'bg-yellow-900/50 text-yellow-300',
                                    'paid' => 'bg-green-900/50 text-green-300',
                                    'completed' => 'bg-blue-900/50 text-blue-300',
                                    'cancelled' => 'bg-red-900/50 text-red-300'
                                ];
                                ?>
                                <span class="px-2 py-1 rounded-full text-xs font-medium <?php echo $status_color[$order['status']]; ?>">
                                    <?php
                                    $status_text = [
                                        'pending' => 'Menunggu Konfirmasi',
                                        'paid' => 'Dibayar',
                                        'completed' => 'Selesai',
                                        'cancelled' => 'Dibatalkan'
                                    ];
                                    echo $status_text[$order['status']];
                                    ?>
                                </span>
                            </div>
                            <div class="text-gray-400 text-xs">
                                <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex space-x-2 pt-2">
                            <a href="detail.php?id=<?php echo $order['product_id']; ?>" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white px-3 py-2 rounded-lg text-xs font-bold transition-all duration-300 transform hover:scale-105 active:scale-95 text-center">
                                Lihat Produk
                            </a>
                            <?php if ($order['status'] == 'pending'): ?>
                                <button onclick="confirmDelete(<?php echo $order['id']; ?>)" class="flex-1 bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-xs font-bold transition-all duration-300 transform hover:scale-105 active:scale-95">
                                    Hapus
                                </button>
                            <?php endif; ?>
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-300 mb-2">Belum Ada Transaksi</h3>
                    <p class="text-gray-400 text-sm mb-6">Mulai belanja dan temukan barang bekas premium favorit Anda!</p>
                    <a href="produk.php" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-bold transition-all duration-300 transform hover:scale-105 active:scale-95 inline-block text-sm">
                        Jelajahi Produk
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Statistics Cards -->
    <?php if ($orders_result->num_rows > 0): ?>
        <?php
        // Get order statistics
        $stats_sql = "SELECT 
        COUNT(*) as total_orders,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
        SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_orders,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_orders
        FROM orders WHERE buyer_id = '$buyer_id'";
        $stats_result = $conn->query($stats_sql);
        $stats = $stats_result->fetch_assoc();
        ?>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mt-6 sm:mt-8">
            <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-3 sm:p-4 lg:p-6">
                <div class="flex items-center">
                    <div class="bg-purple-600 rounded-lg p-2 sm:p-3 mr-3">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 lg:w-6 lg:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm text-gray-400">Total Transaksi</p>
                        <p class="text-lg sm:text-xl lg:text-2xl font-bold"><?php echo $stats['total_orders']; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-3 sm:p-4 lg:p-6">
                <div class="flex items-center">
                    <div class="bg-yellow-600 rounded-lg p-2 sm:p-3 mr-3">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 lg:w-6 lg:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm text-gray-400">Menunggu</p>
                        <p class="text-lg sm:text-xl lg:text-2xl font-bold"><?php echo $stats['pending_orders']; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-3 sm:p-4 lg:p-6">
                <div class="flex items-center">
                    <div class="bg-green-600 rounded-lg p-2 sm:p-3 mr-3">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 lg:w-6 lg:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm text-gray-400">Dibayar</p>
                        <p class="text-lg sm:text-xl lg:text-2xl font-bold"><?php echo $stats['paid_orders']; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-3 sm:p-4 lg:p-6">
                <div class="flex items-center">
                    <div class="bg-blue-600 rounded-lg p-2 sm:p-3 mr-3">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 lg:w-6 lg:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm text-gray-400">Selesai</p>
                        <p class="text-lg sm:text-xl lg:text-2xl font-bold"><?php echo $stats['completed_orders']; ?></p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden px-4">
    <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-4 sm:p-6 max-w-sm w-full">
        <div class="text-center">
            <div class="bg-red-600 rounded-full w-12 h-12 sm:w-16 sm:h-16 flex items-center justify-center mx-auto mb-3 sm:mb-4">
                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold mb-2">Hapus Transaksi?</h3>
            <p class="text-gray-400 text-sm mb-4 sm:mb-6">Transaksi yang dihapus tidak dapat dikembalikan. Yakin ingin menghapus?</p>
            <div class="flex space-x-2 sm:space-x-3">
                <button onclick="closeModal()" class="flex-1 bg-gray-700 hover:bg-gray-600 text-white py-2 rounded-lg font-bold transition-all duration-300 text-sm">
                    Batal
                </button>
                <button id="confirmDeleteBtn" class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg font-bold transition-all duration-300 text-sm">
                    Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let deleteId = null;

    function closeAlert() {
        const successAlert = document.getElementById('successAlert');
        const errorAlert = document.getElementById('errorAlert');

        if (successAlert) {
            successAlert.style.opacity = '0';
            setTimeout(() => successAlert.remove(), 300);
        }
        if (errorAlert) {
            errorAlert.style.opacity = '0';
            setTimeout(() => errorAlert.remove(), 300);
        }
    }

    function confirmDelete(orderId) {
        deleteId = orderId;
        const modal = document.getElementById('deleteModal');
        modal.classList.remove('hidden');
    }

    function closeModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.add('hidden');
        deleteId = null;
    }

    // Setup confirm delete button
    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (deleteId) {
            window.location.href = 'transaksi-pembeli.php?delete_id=' + deleteId;
        }
    });

    // Close modal when clicking outside
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });

    // Auto close alert after 5 seconds
    setTimeout(closeAlert, 5000);
</script>

<?php include 'footer.php'; ?>