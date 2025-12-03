<?php
if (!isset($conn)) {
    require 'config.php';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapak Ranah - Marketplace Barang Bekas Premium Sumatera Barat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
        }

        .nav-gradient {
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.95) 0%, rgba(88, 0, 212, 0.1) 100%);
            backdrop-filter: blur(20px);
        }

        .menu-item {
            position: relative;
            transition: all 0.3s ease;
        }

        .menu-item::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #5800d4;
            transition: width 0.3s ease;
        }

        .menu-item:hover::after {
            width: 100%;
        }

        .mobile-menu {
            transform: translateX(100%);
            transition: transform 0.3s ease-in-out;
            position: fixed;
            top: 0;
            right: 0;
            height: 100vh;
            width: 300px;
            z-index: 1000;
        }

        .mobile-menu.open {
            transform: translateX(0);
        }

        .mobile-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        .mobile-overlay.active {
            display: block;
        }

        /* Prevent body scroll when menu is open */
        body.menu-open {
            overflow: hidden;
        }
    </style>
</head>

<body class="bg-black text-white">
    <!-- Navigation Bar -->
    <nav class="nav-gradient border-b border-gray-800/50 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 lg:h-20">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <a href="index.php" class="flex items-center space-x-3 group">
                        <div class="bg-[#5800d4] rounded-xl p-2 group-hover:scale-110 transition-transform duration-300">
                            <img src="uploads/gambar.png" alt="Lapak Ranah" class="w-6 h-6">
                        </div>
                        <span class="text-2xl lg:text-3xl font-black bg-gradient-to-r from-white to-purple-200 bg-clip-text text-transparent">
                            LAPAK RANAH
                        </span>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center space-x-1">
                    <a href="index.php" class="menu-item text-gray-300 hover:text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-300 hover:bg-white/5">
                        BERANDA
                    </a>

                    <?php if (isLoggedIn()): ?>
                        <?php if (isAdmin()): ?>
                            <a href="admin_dashboard.php" class="menu-item text-gray-300 hover:text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-300 hover:bg-white/5">
                                DASHBOARD
                            </a>
                            <a href="admin_pesanan.php" class="menu-item text-gray-300 hover:text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-300 hover:bg-white/5">
                                PESANAN
                            </a>
                            <a href="admin_verifikasi.php" class="menu-item text-gray-300 hover:text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-300 hover:bg-white/5">
                                VERIFIKASI
                            </a>
                            <a href="admin_withdraw.php" class="menu-item text-gray-300 hover:text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-300 hover:bg-white/5">
                                WITHDRAW
                            </a>
                        <?php elseif (isSeller()): ?>
                            <a href="seller_dashboard.php" class="menu-item text-gray-300 hover:text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-300 hover:bg-white/5">
                                DASHBOARD
                            </a>
                            <a href="jual.php" class="menu-item text-gray-300 hover:text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-300 hover:bg-white/5">
                                JUAL BARANG
                            </a>
                            <a href="saldo.php" class="menu-item text-gray-300 hover:text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-300 hover:bg-white/5">
                                SALDO
                            </a>
                        <?php elseif (isBuyer()): ?>
                            <a href="produk.php" class="menu-item text-gray-300 hover:text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-300 hover:bg-white/5">
                                PRODUK
                            </a>
                            <a href="transaksi-pembeli.php" class="menu-item text-gray-300 hover:text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-300 hover:bg-white/5">
                                TRANSAKSI SAYA
                            </a>
                        <?php endif; ?>

                        <a href="profile.php" class="menu-item text-gray-300 hover:text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-300 hover:bg-white/5">
                            PROFILE
                        </a>
                        <a href="logout.php" class="bg-gradient-to-r from-[#5800d4] to-purple-600 hover:from-purple-600 hover:to-[#5800d4] text-white px-6 py-2.5 rounded-xl font-bold transition-all duration-300 transform hover:scale-105 active:scale-95 shadow-lg shadow-purple-500/25">
                            LOGOUT
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="menu-item text-gray-300 hover:text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-300 hover:bg-white/5">
                            LOGIN
                        </a>
                        <a href="register.php" class="bg-[#5800d4] hover:bg-purple-700 text-white px-6 py-2.5 rounded-xl font-bold transition-all duration-300 transform hover:scale-105 active:scale-95 shadow-lg shadow-purple-500/25">
                            DAFTAR
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Mobile Menu Button -->
                <div class="lg:hidden flex items-center">
                    <button id="mobileMenuButton" class="bg-gray-800/50 hover:bg-gray-700/50 p-3 rounded-xl transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-[#5800d4]">
                        <svg id="menuIcon" class="w-6 h-6 text-white transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg id="closeIcon" class="w-6 h-6 text-white hidden transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Overlay -->
    <div id="mobileOverlay" class="mobile-overlay"></div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="mobile-menu bg-gray-900/95 backdrop-blur-xl border-l border-gray-800/50">
        <div class="flex flex-col h-full">
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-800/50">
                <div class="flex items-center space-x-3">
                    <div class="bg-[#5800d4] rounded-lg p-2">
                        <img src="uploads/gambar.png" alt="Logo" class="w-5 h-5 text-white">
                    </div>
                    <span class="text-xl font-black bg-gradient-to-r from-white to-purple-200 bg-clip-text text-transparent">
                        Lapak Ranah
                    </span>
                </div>
                <button id="closeMobileMenu" class="bg-gray-800/50 hover:bg-gray-700/50 p-2 rounded-lg transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-[#5800d4]">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Menu Items -->
            <div class="flex-1 overflow-y-auto p-6 space-y-2">
                <a href="index.php" class="flex items-center space-x-3 text-gray-300 hover:text-white p-3 rounded-xl hover:bg-white/5 transition-all duration-300 group">
                    <div class="bg-gray-800/50 group-hover:bg-[#5800d4] rounded-lg p-2 transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </div>
                    <span class="font-semibold">Beranda</span>
                </a>

                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <a href="admin_dashboard.php" class="flex items-center space-x-3 text-gray-300 hover:text-white p-3 rounded-xl hover:bg-white/5 transition-all duration-300 group">
                            <div class="bg-gray-800/50 group-hover:bg-[#5800d4] rounded-lg p-2 transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">Dashboard Admin</span>
                        </a>
                        <a href="admin_pesanan.php" class="flex items-center space-x-3 text-gray-300 hover:text-white p-3 rounded-xl hover:bg-white/5 transition-all duration-300 group">
                            <div class="bg-gray-800/50 group-hover:bg-[#5800d4] rounded-lg p-2 transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">Pesanan</span>
                        </a>
                        <a href="admin_verifikasi.php" class="flex items-center space-x-3 text-gray-300 hover:text-white p-3 rounded-xl hover:bg-white/5 transition-all duration-300 group">
                            <div class="bg-gray-800/50 group-hover:bg-[#5800d4] rounded-lg p-2 transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">Verifikasi Seller</span>
                        </a>
                        <a href="admin_withdraw.php" class="flex items-center space-x-3 text-gray-300 hover:text-white p-3 rounded-xl hover:bg-white/5 transition-all duration-300 group">
                            <div class="bg-gray-800/50 group-hover:bg-[#5800d4] rounded-lg p-2 transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">Withdraw</span>
                        </a>
                    <?php elseif (isSeller()): ?>
                        <a href="seller_dashboard.php" class="flex items-center space-x-3 text-gray-300 hover:text-white p-3 rounded-xl hover:bg-white/5 transition-all duration-300 group">
                            <div class="bg-gray-800/50 group-hover:bg-[#5800d4] rounded-lg p-2 transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">Dashboard Seller</span>
                        </a>
                        <a href="jual.php" class="flex items-center space-x-3 text-gray-300 hover:text-white p-3 rounded-xl hover:bg-white/5 transition-all duration-300 group">
                            <div class="bg-gray-800/50 group-hover:bg-[#5800d4] rounded-lg p-2 transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">Jual Barang</span>
                        </a>
                        <a href="saldo.php" class="flex items-center space-x-3 text-gray-300 hover:text-white p-3 rounded-xl hover:bg-white/5 transition-all duration-300 group">
                            <div class="bg-gray-800/50 group-hover:bg-[#5800d4] rounded-lg p-2 transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">Saldo</span>
                        </a>
                    <?php elseif (isBuyer()): ?>
                        <a href="produk.php" class="flex items-center space-x-3 text-gray-300 hover:text-white p-3 rounded-xl hover:bg-white/5 transition-all duration-300 group">
                            <div class="bg-gray-800/50 group-hover:bg-[#5800d4] rounded-lg p-2 transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">Produk</span>
                        </a>
                        <a href="transaksi-pembeli.php" class="flex items-center space-x-3 text-gray-300 hover:text-white p-3 rounded-xl hover:bg-white/5 transition-all duration-300 group">
                            <div class="bg-gray-800/50 group-hover:bg-[#5800d4] rounded-lg p-2 transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            <span class="font-semibold">Transaksi Saya</span>
                        </a>
                    <?php endif; ?>

                    <a href="profile.php" class="flex items-center space-x-3 text-gray-300 hover:text-white p-3 rounded-xl hover:bg-white/5 transition-all duration-300 group">
                        <div class="bg-gray-800/50 group-hover:bg-[#5800d4] rounded-lg p-2 transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <span class="font-semibold">Profile</span>
                    </a>
                    <a href="logout.php" class="flex items-center space-x-3 text-white bg-gradient-to-r from-[#5800d4] to-purple-600 p-3 rounded-xl hover:from-purple-600 hover:to-[#5800d4] transition-all duration-300 group mt-4">
                        <div class="bg-white/20 rounded-lg p-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                        </div>
                        <span class="font-bold">Logout</span>
                    </a>
                <?php else: ?>
                    <a href="login.php" class="flex items-center space-x-3 text-gray-300 hover:text-white p-3 rounded-xl hover:bg-white/5 transition-all duration-300 group">
                        <div class="bg-gray-800/50 group-hover:bg-[#5800d4] rounded-lg p-2 transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                        </div>
                        <span class="font-semibold">Login</span>
                    </a>
                    <a href="register.php" class="flex items-center space-x-3 text-white bg-[#5800d4] p-3 rounded-xl hover:bg-purple-700 transition-all duration-300 group">
                        <div class="bg-white/20 rounded-lg p-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                            </svg>
                        </div>
                        <span class="font-bold">Daftar</span>
                    </a>
                <?php endif; ?>
            </div>

            <!-- Footer -->
            <div class="p-6 border-t border-gray-800/50">
                <p class="text-xs text-gray-500 text-center">
                    Lapak Ranah &copy; 2024<br>
                    Marketplace Premium Sumatera Barat
                </p>
            </div>
        </div>
    </div>

    <script>
        // Mobile Menu Functionality
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const closeMobileMenu = document.getElementById('closeMobileMenu');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileOverlay = document.getElementById('mobileOverlay');
        const menuIcon = document.getElementById('menuIcon');
        const closeIcon = document.getElementById('closeIcon');
        const body = document.body;

        function openMobileMenu() {
            mobileMenu.classList.add('open');
            mobileOverlay.classList.add('active');
            body.classList.add('menu-open');
            menuIcon.classList.add('hidden');
            closeIcon.classList.remove('hidden');
        }

        function closeMobileMenuFunc() {
            mobileMenu.classList.remove('open');
            mobileOverlay.classList.remove('active');
            body.classList.remove('menu-open');
            menuIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
        }

        // Event Listeners
        mobileMenuButton.addEventListener('click', function() {
            if (mobileMenu.classList.contains('open')) {
                closeMobileMenuFunc();
            } else {
                openMobileMenu();
            }
        });

        closeMobileMenu.addEventListener('click', closeMobileMenuFunc);
        mobileOverlay.addEventListener('click', closeMobileMenuFunc);

        // Close mobile menu when clicking on menu items
        const mobileMenuItems = mobileMenu.querySelectorAll('a');
        mobileMenuItems.forEach(item => {
            item.addEventListener('click', closeMobileMenuFunc);
        });

        // Close menu with ESC key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mobileMenu.classList.contains('open')) {
                closeMobileMenuFunc();
            }
        });

        // Prevent issues with multiple event listeners
        document.addEventListener('DOMContentLoaded', function() {
            closeMobileMenuFunc(); // Ensure menu is closed on page load
        });
    </script>