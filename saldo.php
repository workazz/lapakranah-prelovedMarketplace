<?php
include 'header.php';

if (!isLoggedIn() || !isSeller()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = '$user_id'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

// Get withdrawal history
$withdraw_sql = "SELECT * FROM withdrawals WHERE seller_id = '$user_id' ORDER BY created_at DESC";
$withdraw_result = $conn->query($withdraw_sql);
?>

<main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-8 mb-8">
        <h2 class="text-2xl font-bold mb-6">Saldo Seller</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-gray-800 rounded-lg p-6 text-center">
                <h3 class="text-lg font-semibold mb-2 text-gray-400">Total Saldo</h3>
                <p class="text-3xl font-bold text-green-400">Rp <?php echo number_format($user['saldo'], 0, ',', '.'); ?></p>
            </div>

            <div class="bg-gray-800 rounded-lg p-6 text-center">
                <h3 class="text-lg font-semibold mb-2 text-gray-400">Minimal Withdraw</h3>
                <p class="text-3xl font-bold text-[#5800d4]">Rp 100.000</p>
            </div>

            <div class="bg-gray-800 rounded-lg p-6 text-center">
                <h3 class="text-lg font-semibold mb-2 text-gray-400">Status</h3>
                <p class="text-3xl font-bold <?php echo $user['saldo'] >= 100000 ? 'text-green-400' : 'text-yellow-400'; ?>">
                    <?php echo $user['saldo'] >= 100000 ? 'Bisa Withdraw' : 'Belum Cukup'; ?>
                </p>
            </div>
        </div>

        <?php if ($user['saldo'] >= 100000): ?>
            <form action="proses_withdraw.php" method="POST" class="mb-6">
                <div class="bg-purple-900/20 border border-purple-800 rounded-lg p-4">
                    <h4 class="font-semibold text-[#5800d4] mb-2">Request Withdraw</h4>
                    <p class="text-sm text-gray-300 mb-4">
                        Saldo yang akan ditarik: <span class="font-bold text-green-400">Rp <?php echo number_format($user['saldo'], 0, ',', '.'); ?></span>
                    </p>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-bold transition-all active:scale-95">
                        Request Withdraw Sekarang
                    </button>
                </div>
            </form>
        <?php else: ?>
            <div class="bg-yellow-900/20 border border-yellow-800 rounded-lg p-4">
                <p class="text-yellow-300">
                    Saldo belum mencapai minimal withdraw (Rp 100.000).
                    Saat ini saldo Anda: <span class="font-bold">Rp <?php echo number_format($user['saldo'], 0, ',', '.'); ?></span>
                </p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Withdrawal History -->
    <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-8">
        <h3 class="text-xl font-bold mb-6">Riwayat Withdraw</h3>

        <?php if ($withdraw_result->num_rows > 0): ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-400">
                    <thead class="text-xs uppercase bg-gray-800 text-gray-400">
                        <tr>
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3">Jumlah</th>
                            <th class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($withdraw = $withdraw_result->fetch_assoc()): ?>
                            <tr class="border-b border-gray-800 hover:bg-gray-800/50">
                                <td class="px-6 py-4"><?php echo date('d/m/Y H:i', strtotime($withdraw['created_at'])); ?></td>
                                <td class="px-6 py-4 font-bold">Rp <?php echo number_format($withdraw['jumlah'], 0, ',', '.'); ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-sm font-medium 
                                    <?php echo $withdraw['status'] == 'approved' ? 'bg-green-900/50 text-green-300' : ($withdraw['status'] == 'rejected' ? 'bg-red-900/50 text-red-300' : 'bg-yellow-900/50 text-yellow-300'); ?>">
                                        <?php echo ucfirst($withdraw['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-gray-400 text-center py-8">Belum ada riwayat withdraw.</p>
        <?php endif; ?>
    </div>
</main>

<?php include 'footer.php'; ?>