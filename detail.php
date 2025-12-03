<?php
include 'header.php';

if (!isset($_GET['id'])) {
    header("Location: produk.php");
    exit();
}

$product_id = $conn->real_escape_string($_GET['id']);
$sql = "SELECT p.*, u.nama as seller_name, u.no_hp, u.alamat as seller_alamat 
        FROM products p 
        JOIN users u ON p.seller_id = u.id 
        WHERE p.id = '$product_id'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    header("Location: produk.php");
    exit();
}

$product = $result->fetch_assoc();
?>

<main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Product Image -->
            <div>
                <img src="uploads/<?php echo $product['foto']; ?>" alt="<?php echo $product['nama']; ?>" class="w-full rounded-xl">
            </div>

            <!-- Product Details -->
            <div>
                <h1 class="text-3xl font-bold mb-4"><?php echo $product['nama']; ?></h1>
                <p class="text-[#5800d4] font-bold text-2xl mb-6">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></p>

                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-2">Deskripsi Produk</h3>
                    <p class="text-gray-400"><?php echo nl2br($product['deskripsi']); ?></p>
                </div>

                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-2">Informasi Penjual</h3>
                    <p class="text-gray-400"><strong>Nama:</strong> <?php echo $product['seller_name']; ?></p>
                    <p class="text-gray-400"><strong>No. HP:</strong> <?php echo $product['no_hp']; ?></p>
                    <p class="text-gray-400"><strong>Lokasi:</strong> <?php echo $product['seller_alamat']; ?></p>
                </div>

                <?php if (isLoggedIn() && isBuyer()): ?>
                    <a href="beli.php?id=<?php echo $product['id']; ?>" class="bg-[#5800d4] hover:bg-purple-700 text-white px-8 py-4 rounded-lg font-bold text-lg w-full text-center block transition-all active:scale-95">
                        Beli Sekarang
                    </a>
                <?php elseif (!isLoggedIn()): ?>
                    <a href="login.php" class="bg-[#5800d4] hover:bg-purple-700 text-white px-8 py-4 rounded-lg font-bold text-lg w-full text-center block transition-all active:scale-95">
                        Login untuk Membeli
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>