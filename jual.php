<?php
include 'header.php';

if (!isLoggedIn() || !isSeller()) {
    header("Location: login.php");
    exit();
}
?>

<main class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-8">
        <h2 class="text-2xl font-bold mb-6">Jual Barang Bekas Premium</h2>

        <?php if (isset($_GET['success'])): ?>
            <div class="bg-green-900/50 border border-green-800 text-green-200 px-4 py-3 rounded-lg mb-4">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="bg-red-900/50 border border-red-800 text-red-200 px-4 py-3 rounded-lg mb-4">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <form action="proses_jual.php" method="POST" enctype="multipart/form-data">
            <div class="mb-4">
                <label for="nama" class="block text-sm font-medium text-gray-300 mb-2">Nama Barang</label>
                <input type="text" id="nama" name="nama" required
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-[#5800d4] focus:outline-none transition-all">
            </div>

            <div class="mb-4">
                <label for="deskripsi" class="block text-sm font-medium text-gray-300 mb-2">Deskripsi Barang</label>
                <textarea id="deskripsi" name="deskripsi" required rows="4"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-[#5800d4] focus:outline-none transition-all"></textarea>
            </div>

            <div class="mb-4">
                <label for="harga" class="block text-sm font-medium text-gray-300 mb-2">Harga (Rp)</label>
                <input type="number" id="harga" name="harga" required min="1"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-[#5800d4] focus:outline-none transition-all">
            </div>

            <div class="mb-4">
                <label for="kategori" class="block text-sm font-medium text-gray-300 mb-2">Kategori</label>
                <select id="kategori" name="kategori" required
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-[#5800d4] focus:outline-none transition-all">
                    <option value="">Pilih Kategori</option>
                    <option value="elektronik">Elektronik</option>
                    <option value="fashion">Fashion</option>
                    <option value="rumah-tangga">Rumah Tangga</option>
                    <option value="hobi">Hobi</option>
                    <option value="gadget">Gadget</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>

            <div class="mb-6">
                <label for="foto" class="block text-sm font-medium text-gray-300 mb-2">Foto Barang</label>
                <input type="file" id="foto" name="foto" accept="image/*" required
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-[#5800d4] focus:outline-none transition-all">
            </div>

            <button type="submit" class="w-full bg-[#5800d4] hover:bg-purple-700 text-white py-3 rounded-lg font-bold transition-all active:scale-95">
                Jual Barang
            </button>
        </form>
    </div>
</main>

<?php include 'footer.php'; ?>