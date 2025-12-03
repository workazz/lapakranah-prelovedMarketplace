<?php
include 'header.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: login.php");
    exit();
}

// Get unverified sellers
$sellers_sql = "SELECT * FROM users WHERE role = 'seller' AND verified = 0 ORDER BY created_at DESC";
$sellers_result = $conn->query($sellers_sql);
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold mb-8">Verifikasi Seller</h1>

    <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-6">
        <h2 class="text-xl font-bold mb-6">Seller Menunggu Verifikasi</h2>

        <?php if ($sellers_result->num_rows > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php while ($seller = $sellers_result->fetch_assoc()): ?>
                    <div class="bg-gray-800 rounded-xl p-6">
                        <div class="flex items-center space-x-4 mb-4">
                            <img src="uploads/<?php echo $seller['foto']; ?>" alt="Profile" class="w-16 h-16 rounded-full border-2 border-[#5800d4] object-cover">
                            <div>
                                <h3 class="font-semibold"><?php echo $seller['nama']; ?></h3>
                                <p class="text-sm text-gray-400"><?php echo $seller['email']; ?></p>
                            </div>
                        </div>

                        <div class="space-y-2 mb-4">
                            <p class="text-sm"><strong>No. HP:</strong> <?php echo $seller['no_hp']; ?></p>
                            <p class="text-sm"><strong>Alamat:</strong> <?php echo $seller['alamat']; ?></p>
                            <p class="text-sm"><strong>Bergabung:</strong> <?php echo date('d/m/Y', strtotime($seller['created_at'])); ?></p>
                        </div>

                        <div class="flex space-x-2">
                            <form action="proses_admin_verifikasi.php" method="POST" class="flex-1">
                                <input type="hidden" name="seller_id" value="<?php echo $seller['id']; ?>">
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg font-bold text-sm transition-all active:scale-95">
                                    Setujui
                                </button>
                            </form>
                            <form action="proses_admin_verifikasi.php" method="POST" class="flex-1">
                                <input type="hidden" name="seller_id" value="<?php echo $seller['id']; ?>">
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg font-bold text-sm transition-all active:scale-95">
                                    Tolak
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-400 text-center py-8">Tidak ada seller menunggu verifikasi.</p>
        <?php endif; ?>
    </div>
</main>

<?php include 'footer.php'; ?>