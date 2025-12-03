<?php
include 'header.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = '$user_id'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<main class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-8">
        <h2 class="text-2xl font-bold mb-6">Edit Profile</h2>

        <?php if (isset($_GET['success'])): ?>
            <div class="bg-green-900/50 border border-green-800 text-green-200 px-4 py-3 rounded-lg mb-4">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>

        <form action="proses_edit_profile.php" method="POST" enctype="multipart/form-data">
            <div class="mb-4">
                <label for="foto" class="block text-sm font-medium text-gray-300 mb-2">Foto Profil</label>
                <input type="file" id="foto" name="foto" accept="image/*"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-[#5800d4] focus:outline-none transition-all">
                <p class="text-gray-400 text-sm mt-2">Foto saat ini: <?php echo $user['foto']; ?></p>
            </div>

            <div class="mb-4">
                <label for="nama" class="block text-sm font-medium text-gray-300 mb-2">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" value="<?php echo $user['nama']; ?>" required
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-[#5800d4] focus:outline-none transition-all">
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                <input type="email" id="email" name="email" value="<?php echo $user['email']; ?>" required
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-[#5800d4] focus:outline-none transition-all">
            </div>

            <div class="mb-4">
                <label for="no_hp" class="block text-sm font-medium text-gray-300 mb-2">No. HP</label>
                <input type="text" id="no_hp" name="no_hp" value="<?php echo $user['no_hp']; ?>" required
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-[#5800d4] focus:outline-none transition-all">
            </div>

            <div class="mb-4">
                <label for="alamat" class="block text-sm font-medium text-gray-300 mb-2">Alamat</label>
                <textarea id="alamat" name="alamat" required rows="3"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-[#5800d4] focus:outline-none transition-all"><?php echo $user['alamat']; ?></textarea>
            </div>

            <?php if (isSeller()): ?>
                <div class="mb-4">
                    <label for="nama_bank" class="block text-sm font-medium text-gray-300 mb-2">Nama Bank</label>
                    <input type="text" id="nama_bank" name="nama_bank" value="<?php echo $user['nama_bank']; ?>"
                        class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-[#5800d4] focus:outline-none transition-all">
                </div>

                <div class="mb-4">
                    <label for="no_rekening" class="block text-sm font-medium text-gray-300 mb-2">No. Rekening</label>
                    <input type="text" id="no_rekening" name="no_rekening" value="<?php echo $user['no_rekening']; ?>"
                        class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-[#5800d4] focus:outline-none transition-all">
                </div>

                <div class="mb-6">
                    <label for="atas_nama" class="block text-sm font-medium text-gray-300 mb-2">Atas Nama</label>
                    <input type="text" id="atas_nama" name="atas_nama" value="<?php echo $user['atas_nama']; ?>"
                        class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-[#5800d4] focus:outline-none transition-all">
                </div>
            <?php endif; ?>

            <button type="submit" class="w-full bg-[#5800d4] hover:bg-purple-700 text-white py-3 rounded-lg font-bold transition-all active:scale-95">
                Update Profile
            </button>
        </form>
    </div>
</main>

<?php include 'footer.php'; ?>