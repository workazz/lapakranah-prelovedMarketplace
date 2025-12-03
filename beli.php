<?php
include 'header.php';

if (!isLoggedIn() || !isBuyer()) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: produk.php");
    exit();
}

$product_id = $conn->real_escape_string($_GET['id']);
$sql = "SELECT p.*, u.nama as seller_name FROM products p 
        JOIN users u ON p.seller_id = u.id 
        WHERE p.id = '$product_id' AND p.status = 'available'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    header("Location: produk.php");
    exit();
}

$product = $result->fetch_assoc();
?>

<main class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Alert Success Modern -->
    <?php if (isset($_GET['success'])): ?>
        <div id="successAlert" class="fixed top-4 right-4 bg-green-900/90 backdrop-blur border border-green-700 rounded-xl shadow-2xl p-4 max-w-sm z-50 transform transition-all duration-300">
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
                <button onclick="closeAlert()" class="text-green-400 hover:text-green-200 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Alert Error Modern -->
    <?php if (isset($_GET['error'])): ?>
        <div id="errorAlert" class="fixed top-4 right-4 bg-red-900/90 backdrop-blur border border-red-700 rounded-xl shadow-2xl p-4 max-w-sm z-50 transform transition-all duration-300">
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
                <button onclick="closeAlert()" class="text-red-400 hover:text-red-200 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    <?php endif; ?>

    <div class="bg-gray-900/90 backdrop-blur border border-gray-800 rounded-xl shadow-2xl p-8">
        <h2 class="text-2xl font-bold mb-6">Checkout Produk</h2>

        <!-- Product Summary -->
        <div class="bg-gray-800 rounded-lg p-4 mb-6">
            <div class="flex items-center space-x-4">
                <img src="uploads/<?php echo $product['foto']; ?>" alt="<?php echo $product['nama']; ?>" class="w-20 h-20 object-cover rounded-lg">
                <div>
                    <h3 class="font-semibold"><?php echo $product['nama']; ?></h3>
                    <p class="text-[#5800d4] font-bold">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></p>
                    <p class="text-gray-400 text-sm">Penjual: <?php echo $product['seller_name']; ?></p>
                </div>
            </div>
        </div>

        <!-- Payment Form -->
        <form action="proses_beli.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <input type="hidden" name="total_harga" value="<?php echo $product['harga']; ?>">

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-300 mb-2">Jumlah</label>
                <input type="number" name="quantity" value="1" min="1" required
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 text-white focus:border-[#5800d4] focus:outline-none transition-all">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-300 mb-2">Upload Bukti Transfer</label>
                <input type="file" name="bukti_bayar" accept="image/*" required
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 text-white focus:border-[#5800d4] focus:outline-none transition-all">
                <p class="text-gray-400 text-sm mt-2">Transfer ke rekening BCA: 1234567890 a.n. Lapak Ranah</p>
            </div>

            <div class="bg-purple-900/20 border border-purple-800 rounded-lg p-4 mb-6">
                <h4 class="font-semibold text-[#5800d4] mb-2">Informasi Rekber</h4>
                <p class="text-sm text-gray-300">
                    • Buyer bayar 100% ke Lapak Ranah<br>
                    • Admin akan konfirmasi pembayaran<br>
                    • Seller akan menerima 95% dari total harga<br>
                    • 5% akan menjadi komisi admin
                </p>
            </div>

            <button type="submit" class="w-full bg-[#5800d4] hover:bg-purple-700 text-white py-3 rounded-lg font-bold transition-all active:scale-95">
                Konfirmasi Pembelian
            </button>
        </form>
    </div>
</main>

<script>
    // Function to close alert
    function closeAlert() {
        const alerts = document.querySelectorAll('#successAlert, #errorAlert');
        alerts.forEach(alert => {
            if (alert) {
                alert.style.transform = 'translateX(100%)';
                setTimeout(() => alert.remove(), 300);
            }
        });
    }

    // Auto close alerts after 5 seconds
    setTimeout(closeAlert, 5000);

    // Form validation
    function validateForm() {
        const fileInput = document.querySelector('input[name="bukti_bayar"]');
        const quantityInput = document.querySelector('input[name="quantity"]');

        if (fileInput.files.length === 0) {
            showCustomAlert('error', 'Harap upload bukti transfer');
            return false;
        }

        if (quantityInput.value < 1) {
            showCustomAlert('error', 'Jumlah harus minimal 1');
            return false;
        }

        return true;
    }

    // Function to show custom alert (optional, for client-side validation)
    function showCustomAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `fixed top-4 right-4 ${type === 'error' ? 'bg-red-900/90 border-red-700' : 'bg-green-900/90 border-green-700'} backdrop-blur border rounded-xl shadow-2xl p-4 max-w-sm z-50 transform transition-all duration-300`;
        alertDiv.innerHTML = `
        <div class="flex items-center space-x-3">
            <div class="${type === 'error' ? 'bg-red-600' : 'bg-green-600'} rounded-full p-2">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    ${type === 'error' ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>' : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>'}
                </svg>
            </div>
            <div class="flex-1">
                <p class="${type === 'error' ? 'text-red-200' : 'text-green-200'} font-medium">${type === 'error' ? 'Error!' : 'Sukses!'}</p>
                <p class="${type === 'error' ? 'text-red-300' : 'text-green-300'} text-sm">${message}</p>
            </div>
            <button onclick="this.parentElement.parentElement.remove()" class="${type === 'error' ? 'text-red-400 hover:text-red-200' : 'text-green-400 hover:text-green-200'} transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    `;

        document.body.appendChild(alertDiv);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentElement) {
                alertDiv.style.transform = 'translateX(100%)';
                setTimeout(() => alertDiv.remove(), 300);
            }
        }, 5000);
    }
</script>

<?php include 'footer.php'; ?>