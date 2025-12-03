<?php include 'header.php'; ?>

<main class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-md w-full">
        <!-- Logo & Header -->
        <div class="text-center mb-8">
            <div class="flex justify-center mb-6">
                <div class="bg-gradient-to-br from-[#5800d4] to-purple-600 rounded-2xl p-4 shadow-2xl">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                </div>
            </div>
            <h1 class="text-3xl font-black bg-gradient-to-r from-white to-purple-200 bg-clip-text text-transparent mb-3">
                Daftar Akun Baru
            </h1>
            <p class="text-gray-400 text-lg">
                Bergabung dengan komunitas Lapak Ranah
            </p>
        </div>

        <!-- Register Card -->
        <div class="bg-gray-900/90 backdrop-blur-xl border border-gray-800 rounded-2xl shadow-2xl p-8">
            <!-- Error Alert -->
            <?php if (isset($_GET['error'])): ?>
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-xl">
                    <div class="flex items-center space-x-3">
                        <div class="bg-red-500 rounded-full p-1">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </div>
                        <p class="text-red-300 text-sm font-medium"><?php echo htmlspecialchars($_GET['error']); ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Success Alert -->
            <?php if (isset($_GET['success'])): ?>
                <div class="mb-6 p-4 bg-green-500/10 border border-green-500/30 rounded-xl">
                    <div class="flex items-center space-x-3">
                        <div class="bg-green-500 rounded-full p-1">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <p class="text-green-300 text-sm font-medium"><?php echo htmlspecialchars($_GET['success']); ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <form action="proses_register.php" method="POST" class="space-y-5">
                <!-- Full Name -->
                <div class="space-y-2">
                    <label for="nama" class="text-sm font-semibold text-gray-300 flex items-center space-x-2">
                        <svg class="w-4 h-4 text-[#5800d4]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span>Nama Lengkap</span>
                    </label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        required
                        class="w-full bg-gray-800/50 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:border-[#5800d4] focus:ring-2 focus:ring-[#5800d4]/20 focus:outline-none transition-all duration-300"
                        placeholder="Masukkan nama lengkap Anda">
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label for="email" class="text-sm font-semibold text-gray-300 flex items-center space-x-2">
                        <svg class="w-4 h-4 text-[#5800d4]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <span>Alamat Email</span>
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        class="w-full bg-gray-800/50 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:border-[#5800d4] focus:ring-2 focus:ring-[#5800d4]/20 focus:outline-none transition-all duration-300"
                        placeholder="masukan@email.com">
                </div>

                <!-- Password -->
                <div class="space-y-2">
                    <label for="password" class="text-sm font-semibold text-gray-300 flex items-center space-x-2">
                        <svg class="w-4 h-4 text-[#5800d4]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        <span>Password</span>
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="w-full bg-gray-800/50 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:border-[#5800d4] focus:ring-2 focus:ring-[#5800d4]/20 focus:outline-none transition-all duration-300"
                        placeholder="Buat password yang kuat">
                </div>

                <!-- Phone Number -->
                <div class="space-y-2">
                    <label for="no_hp" class="text-sm font-semibold text-gray-300 flex items-center space-x-2">
                        <svg class="w-4 h-4 text-[#5800d4]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        <span>Nomor Telepon</span>
                    </label>
                    <input
                        type="text"
                        id="no_hp"
                        name="no_hp"
                        required
                        class="w-full bg-gray-800/50 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:border-[#5800d4] focus:ring-2 focus:ring-[#5800d4]/20 focus:outline-none transition-all duration-300"
                        placeholder="Contoh: 081234567890">
                </div>

                <!-- Address -->
                <div class="space-y-2">
                    <label for="alamat" class="text-sm font-semibold text-gray-300 flex items-center space-x-2">
                        <svg class="w-4 h-4 text-[#5800d4]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>Alamat Lengkap</span>
                    </label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        required
                        rows="3"
                        class="w-full bg-gray-800/50 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:border-[#5800d4] focus:ring-2 focus:ring-[#5800d4]/20 focus:outline-none transition-all duration-300 resize-none"
                        placeholder="Masukkan alamat lengkap Anda"></textarea>
                </div>

                <!-- Role Selection -->
                <div class="space-y-2">
                    <label for="role" class="text-sm font-semibold text-gray-300 flex items-center space-x-2">
                        <svg class="w-4 h-4 text-[#5800d4]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span>Daftar Sebagai</span>
                    </label>
                    <select
                        id="role"
                        name="role"
                        required
                        class="w-full bg-gray-800/50 border border-gray-700 rounded-xl px-4 py-3 text-white focus:border-[#5800d4] focus:ring-2 focus:ring-[#5800d4]/20 focus:outline-none transition-all duration-300 appearance-none">
                        <option value="" class="bg-gray-800">Pilih Peran Anda</option>
                        <option value="buyer" class="bg-gray-800">🛍️ Pembeli</option>
                        <option value="seller" class="bg-gray-800">🚀 Penjual</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>

                <!-- Role Info -->
                <div id="roleInfo" class="hidden p-4 bg-gray-800/30 border border-gray-700 rounded-xl">
                    <div id="buyerInfo" class="hidden">
                        <h4 class="font-semibold text-green-400 mb-2">🛍️ Keuntungan sebagai Pembeli:</h4>
                        <ul class="text-sm text-gray-300 space-y-1">
                            <li>• Akses instan ke semua produk</li>
                            <li>• Sistem rekber yang aman</li>
                            <li>• Bebas berbelanja kapan saja</li>
                        </ul>
                    </div>
                    <div id="sellerInfo" class="hidden">
                        <h4 class="font-semibold text-[#5800d4] mb-2">🚀 Keuntungan sebagai Penjual:</h4>
                        <ul class="text-sm text-gray-300 space-y-1">
                            <li>• Jual barang bekas premium</li>
                            <li>• Komisi 95% dari setiap penjualan</li>
                            <li>• Sistem withdraw yang mudah</li>
                            <li class="text-yellow-300">*Memerlukan verifikasi admin terlebih dahulu</li>
                        </ul>
                    </div>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full bg-[#5800d4] hover:bg-purple-700 text-white py-4 rounded-xl font-bold text-lg transition-all duration-300 transform hover:scale-105 active:scale-95 shadow-lg shadow-purple-500/25 group mt-6">
                    <span class="flex items-center justify-center space-x-2">
                        <span>Buat Akun Baru</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </span>
                </button>
            </form>

            <!-- Divider -->
            <div class="my-8 flex items-center">
                <div class="flex-1 border-t border-gray-800"></div>
                <span class="px-4 text-gray-500 text-sm font-medium">SUDAH PUNYA AKUN?</span>
                <div class="flex-1 border-t border-gray-800"></div>
            </div>

            <!-- Login Link -->
            <div class="text-center">
                <a href="login.php" class="inline-flex items-center space-x-2 text-[#5800d4] hover:text-purple-400 font-semibold transition-colors duration-300 group">
                    <span>Masuk ke akun yang sudah ada</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="mt-8 text-center">
            <p class="text-gray-500 text-sm">
                Dengan mendaftar, Anda menyetujui
                <a href="#" class="text-[#5800d4] hover:text-purple-400 transition-colors">Syarat & Ketentuan</a>
                kami
            </p>
        </div>
    </div>
</main>

<script>
    // Role selection info
    const roleSelect = document.getElementById('role');
    const roleInfo = document.getElementById('roleInfo');
    const buyerInfo = document.getElementById('buyerInfo');
    const sellerInfo = document.getElementById('sellerInfo');

    roleSelect.addEventListener('change', function() {
        const selectedRole = this.value;

        if (selectedRole === 'buyer') {
            roleInfo.classList.remove('hidden');
            buyerInfo.classList.remove('hidden');
            sellerInfo.classList.add('hidden');
        } else if (selectedRole === 'seller') {
            roleInfo.classList.remove('hidden');
            sellerInfo.classList.remove('hidden');
            buyerInfo.classList.add('hidden');
        } else {
            roleInfo.classList.add('hidden');
            buyerInfo.classList.add('hidden');
            sellerInfo.classList.add('hidden');
        }
    });

    // Pre-fill role from URL parameter
    const urlParams = new URLSearchParams(window.location.search);
    const roleParam = urlParams.get('role');
    if (roleParam && (roleParam === 'buyer' || roleParam === 'seller')) {
        roleSelect.value = roleParam;
        roleSelect.dispatchEvent(new Event('change'));
    }
</script>

<style>
    /* Custom placeholder color */
    input::placeholder,
    textarea::placeholder {
        color: #6B7280;
        opacity: 1;
    }

    /* Focus styles */
    input:focus,
    textarea:focus,
    select:focus {
        box-shadow: 0 0 0 3px rgba(88, 0, 212, 0.1);
    }

    /* Custom select arrow */
    select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236B7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 0.5rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
        padding-right: 2.5rem;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    /* Remove default arrow in IE */
    select::-ms-expand {
        display: none;
    }

    /* Smooth transitions for all interactive elements */
    button,
    a,
    input,
    textarea,
    select {
        transition: all 0.3s ease;
    }
</style>

<?php include 'footer.php'; ?>