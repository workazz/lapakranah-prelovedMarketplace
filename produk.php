<?php include 'header.php'; ?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold mb-8">Semua Produk</h1>

    <!-- Filter Section -->
    <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-6 mb-8">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Cari Produk</label>
                <input type="text" name="search" value="<?php echo $_GET['search'] ?? ''; ?>"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 text-white focus:border-[#5800d4] focus:outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Kategori</label>
                <select name="kategori" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 text-white focus:border-[#5800d4] focus:outline-none transition-all">
                    <option value="">Semua Kategori</option>
                    <option value="elektronik" <?php echo ($_GET['kategori'] ?? '') == 'elektronik' ? 'selected' : ''; ?>>Elektronik</option>
                    <option value="fashion" <?php echo ($_GET['kategori'] ?? '') == 'fashion' ? 'selected' : ''; ?>>Fashion</option>
                    <option value="rumah-tangga" <?php echo ($_GET['kategori'] ?? '') == 'rumah-tangga' ? 'selected' : ''; ?>>Rumah Tangga</option>
                    <option value="hobi" <?php echo ($_GET['kategori'] ?? '') == 'hobi' ? 'selected' : ''; ?>>Hobi</option>
                    <option value="lainnya" <?php echo ($_GET['kategori'] ?? '') == 'lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Harga Min</label>
                <input type="number" name="harga_min" value="<?php echo $_GET['harga_min'] ?? ''; ?>"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 text-white focus:border-[#5800d4] focus:outline-none transition-all">
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-[#5800d4] hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-bold w-full transition-all active:scale-95">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php
        $where = "WHERE p.status = 'available'";
        if (isset($_GET['search']) && !empty($_GET['search'])) {
            $search = $conn->real_escape_string($_GET['search']);
            $where .= " AND (p.nama LIKE '%$search%' OR p.deskripsi LIKE '%$search%')";
        }
        if (isset($_GET['kategori']) && !empty($_GET['kategori'])) {
            $kategori = $conn->real_escape_string($_GET['kategori']);
            $where .= " AND p.kategori = '$kategori'";
        }
        if (isset($_GET['harga_min']) && !empty($_GET['harga_min'])) {
            $harga_min = $conn->real_escape_string($_GET['harga_min']);
            $where .= " AND p.harga >= $harga_min";
        }
        if (isset($_GET['harga_max']) && !empty($_GET['harga_max'])) {
            $harga_max = $conn->real_escape_string($_GET['harga_max']);
            $where .= " AND p.harga <= $harga_max";
        }

        $sql = "SELECT p.*, u.nama as seller_name FROM products p 
                JOIN users u ON p.seller_id = u.id 
                $where ORDER BY p.created_at DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
                <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-4 hover:scale-105 transition-all duration-300">
                    <img src="uploads/<?php echo $row['foto']; ?>" alt="<?php echo $row['nama']; ?>" class="w-full h-48 object-cover rounded-lg mb-4">
                    <h3 class="text-lg font-semibold mb-2"><?php echo $row['nama']; ?></h3>
                    <p class="text-[#5800d4] font-bold text-xl mb-2">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></p>
                    <p class="text-gray-400 text-sm mb-4">Penjual: <?php echo $row['seller_name']; ?></p>
                    <a href="detail.php?id=<?php echo $row['id']; ?>" class="bg-[#5800d4] hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-bold w-full text-center block transition-all active:scale-95">
                        Lihat Detail
                    </a>
                </div>
        <?php
            }
        } else {
            echo '<p class="text-gray-400 text-center col-span-4 py-8">Tidak ada produk ditemukan.</p>';
        }
        ?>
    </div>
</main>

<?php include 'footer.php'; ?>