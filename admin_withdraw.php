<?php
include 'header.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: login.php");
    exit();
}

// Get pending withdrawals
$withdraw_sql = "SELECT w.*, u.nama as seller_name, u.nama_bank, u.no_rekening, u.atas_nama 
                 FROM withdrawals w 
                 JOIN users u ON w.seller_id = u.id 
                 WHERE w.status = 'pending' 
                 ORDER BY w.created_at DESC";
$withdraw_result = $conn->query($withdraw_sql);
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold mb-8">Kelola Withdraw Seller</h1>

    <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-6">
        <h2 class="text-xl font-bold mb-6">Withdraw Menunggu Konfirmasi</h2>

        <?php if ($withdraw_result->num_rows > 0): ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-400">
                    <thead class="text-xs uppercase bg-gray-800 text-gray-400">
                        <tr>
                            <th class="px-6 py-3">Seller</th>
                            <th class="px-6 py-3">Jumlah</th>
                            <th class="px-6 py-3">Rekening</th>
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($withdraw = $withdraw_result->fetch_assoc()): ?>
                            <tr class="border-b border-gray-800 hover:bg-gray-800/50">
                                <td class="px-6 py-4">
                                    <div class="font-semibold"><?php echo $withdraw['seller_name']; ?></div>
                                </td>
                                <td class="px-6 py-4 font-bold text-green-400">Rp <?php echo number_format($withdraw['jumlah'], 0, ',', '.'); ?></td>
                                <td class="px-6 py-4">
                                    <div class="text-sm">
                                        <div><?php echo $withdraw['nama_bank']; ?></div>
                                        <div><?php echo $withdraw['no_rekening']; ?></div>
                                        <div class="text-gray-500">a.n. <?php echo $withdraw['atas_nama']; ?></div>
                                    </div>
                                </td>
                                <td class="px-6 py-4"><?php echo date('d/m/Y H:i', strtotime($withdraw['created_at'])); ?></td>
                                <td class="px-6 py-4">
                                    <form action="proses_admin_withdraw.php" method="POST" class="inline">
                                        <input type="hidden" name="withdraw_id" value="<?php echo $withdraw['id']; ?>">
                                        <input type="hidden" name="seller_id" value="<?php echo $withdraw['seller_id']; ?>">
                                        <input type="hidden" name="jumlah" value="<?php echo $withdraw['jumlah']; ?>">
                                        <input type="hidden" name="action" value="approve">
                                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-bold text-sm transition-all active:scale-95">
                                            Setujui
                                        </button>
                                    </form>
                                    <form action="proses_admin_withdraw.php" method="POST" class="inline">
                                        <input type="hidden" name="withdraw_id" value="<?php echo $withdraw['id']; ?>">
                                        <input type="hidden" name="seller_id" value="<?php echo $withdraw['seller_id']; ?>">
                                        <input type="hidden" name="jumlah" value="<?php echo $withdraw['jumlah']; ?>">
                                        <input type="hidden" name="action" value="reject">
                                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-bold text-sm transition-all active:scale-95 ml-2">
                                            Tolak
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-gray-400 text-center py-8">Tidak ada withdraw menunggu konfirmasi.</p>
        <?php endif; ?>
    </div>
</main>

<?php include 'footer.php'; ?>