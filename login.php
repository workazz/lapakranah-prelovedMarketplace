<?php include 'header.php'; ?>

<main class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-md w-full">
        <!-- Logo & Header -->
        <div class="text-center mb-8">
            <div class="flex justify-center mb-6">
                <div class="bg-gradient-to-br from-[#5800d4] to-purple-600 rounded-2xl p-4 shadow-2xl">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
            </div>
            <h1 class="text-3xl font-black bg-gradient-to-r from-white to-purple-200 bg-clip-text text-transparent mb-3">
                Masuk ke Akun
            </h1>
            <p class="text-gray-400 text-lg">
                Selamat datang kembali di Lapak Ranah
            </p>
        </div>

        <!-- Login Card -->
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

            <form action="proses_login.php" method="POST" class="space-y-6">
                <!-- Email Field -->
                <div class="space-y-2">
                    <label for="email" class="text-sm font-semibold text-gray-300 flex items-center space-x-2">
                        <svg class="w-4 h-4 text-[#5800d4]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <span>Alamat Email</span>
                    </label>
                    <div class="relative">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            required
                            class="w-full bg-gray-800/50 border border-gray-700 rounded-xl px-4 py-4 text-white placeholder-gray-500 focus:border-[#5800d4] focus:ring-2 focus:ring-[#5800d4]/20 focus:outline-none transition-all duration-300"
                            placeholder="masukan@email.com">
                    </div>
                </div>

                <!-- Password Field -->
                <div class="space-y-2">
                    <label for="password" class="text-sm font-semibold text-gray-300 flex items-center space-x-2">
                        <svg class="w-4 h-4 text-[#5800d4]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        <span>Password</span>
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            class="w-full bg-gray-800/50 border border-gray-700 rounded-xl px-4 py-4 text-white placeholder-gray-500 focus:border-[#5800d4] focus:ring-2 focus:ring-[#5800d4]/20 focus:outline-none transition-all duration-300"
                            placeholder="Masukkan password Anda">
                    </div>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full bg-[#5800d4] hover:bg-purple-700 text-white py-4 rounded-xl font-bold text-lg transition-all duration-300 transform hover:scale-105 active:scale-95 shadow-lg shadow-purple-500/25 group">
                    <span class="flex items-center justify-center space-x-2">
                        <span>Masuk ke Akun</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </span>
                </button>
            </form>

            <!-- Divider -->
            <div class="my-8 flex items-center">
                <div class="flex-1 border-t border-gray-800"></div>
                <span class="px-4 text-gray-500 text-sm font-medium">ATAU</span>
                <div class="flex-1 border-t border-gray-800"></div>
            </div>

            <!-- Register Link -->
            <div class="text-center">
                <p class="text-gray-400">
                    Belum punya akun?
                    <a href="register.php" class="text-[#5800d4] hover:text-purple-400 font-semibold transition-colors duration-300 group inline-flex items-center space-x-1">
                        <span>Daftar di sini</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                </p>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="mt-8 text-center">
            <p class="text-gray-500 text-sm">
                Dengan login, Anda menyetujui
                <a href="#" class="text-[#5800d4] hover:text-purple-400 transition-colors">Syarat & Ketentuan</a>
                kami
            </p>
        </div>
    </div>
</main>

<style>
    /* Custom placeholder color */
    input::placeholder {
        color: #6B7280;
        opacity: 1;
    }

    /* Focus styles */
    input:focus {
        box-shadow: 0 0 0 3px rgba(88, 0, 212, 0.1);
    }

    /* Smooth transitions for all interactive elements */
    button,
    a,
    input {
        transition: all 0.3s ease;
    }
</style>

<?php include 'footer.php'; ?>