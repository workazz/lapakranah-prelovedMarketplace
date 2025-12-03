<?php include 'header.php'; ?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Hero Slider -->
    <section class="mb-16">
        <div class="relative rounded-2xl overflow-hidden bg-gray-800/30 border border-gray-700">
            <!-- Slider Container -->
            <div id="hero-slider" class="relative h-64 md:h-80 lg:h-96">
                <!-- Slide 1 -->
                <div class="absolute inset-0 slide active">
                    <img src="uploads/slider1.jpg"
                        alt="Temukan Barang Bekas Berkualitas"
                        class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/30 flex items-center">
                        <div class="p-8 md:p-12 lg:p-16 text-white max-w-2xl">
                            <h2 class="text-2xl md:text-4xl lg:text-5xl font-bold mb-4">Temukan Barang Bekas Berkualitas</h2>
                            <p class="text-lg md:text-xl text-gray-100 mb-6">Platform terpercaya khusus Sumatera Barat dengan sistem rekber aman</p>
                            <a href="produk.php" class="bg-white text-[#5800d4] px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-all inline-block">
                                Belanja Sekarang
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="absolute inset-0 slide">
                    <img src="uploads/slider2.jpg"
                        alt="Jual Barang Bekas Premium"
                        class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/30 flex items-center">
                        <div class="p-8 md:p-12 lg:p-16 text-white max-w-2xl">
                            <h2 class="text-2xl md:text-4xl lg:text-5xl font-bold mb-4">Jual Barang Bekas Premium</h2>
                            <p class="text-lg md:text-xl text-gray-100 mb-6">Dapatkan 95% dari harga jual dengan sistem pembayaran yang aman</p>
                            <a href="register.php?role=seller" class="bg-white text-[#5800d4] px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-all inline-block">
                                Daftar sebagai Seller
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="absolute inset-0 slide">
                    <img src="uploads/slider3.jpg"
                        alt="Sistem Rekber Terpercaya"
                        class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/30 flex items-center">
                        <div class="p-8 md:p-12 lg:p-16 text-white max-w-2xl">
                            <h2 class="text-2xl md:text-4xl lg:text-5xl font-bold mb-4">Sistem Rekber Terpercaya</h2>
                            <p class="text-lg md:text-xl text-gray-100 mb-6">Pembayaran aman melalui rekening bersama, buyer dan seller terlindungi</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Buttons & Dots (tetap sama seperti sebelumnya) -->
            <button id="prev-slide" class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-black/50 hover:bg-black/70 text-white p-2 rounded-full transition-all">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <button id="next-slide" class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-black/50 hover:bg-black/70 text-white p-2 rounded-full transition-all">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>

            <!-- Dots Indicator -->
            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                <button class="dot w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all active"></button>
                <button class="dot w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all"></button>
                <button class="dot w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all"></button>
            </div>
        </div>
    </section>

    <!-- Welcome Hero Section -->
    <section class="text-center mb-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Welcome Badge -->
            <div class="inline-flex items-center space-x-2 bg-gray-800/50 backdrop-blur border border-gray-700 rounded-full px-4 py-2 mb-6">
                <span class="text-sm font-medium text-gray-300">Selamat Datang di Lapak Ranah</span>
            </div>

            <h1 class="text-4xl lg:text-6xl font-bold mb-6">
                <span class="bg-gradient-to-r from-white to-purple-200 bg-clip-text text-transparent">
                    Marketplace #1 Di Sumatera Barat
                </span>
            </h1>

            <p class="text-xl text-gray-300 mb-8 leading-relaxed max-w-3xl mx-auto">
                Temukan barang bekas berkualitas khusus Sumatera Barat.<br>
                Sistem rekber aman, seller terverifikasi.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="produk.php" class="bg-[#5800d4] hover:bg-purple-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                    Jelajahi Produk
                </a>

                <?php if (!isLoggedIn()): ?>
                    <a href="register.php" class="border border-[#5800d4] text-[#5800d4] hover:bg-[#5800d4] hover:text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300">
                        Mulai Sekarang
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <div class="grid grid-cols-3 gap-6 mb-16 max-w-2xl mx-auto">
        <div class="text-center p-4 bg-gray-800/30 rounded-xl">
            <div class="text-2xl font-bold text-white mb-1">
                <?php
                $users_count = $conn->query("SELECT COUNT(*) as total FROM users WHERE role != 'admin'")->fetch_assoc()['total'];
                echo $users_count;
                ?>
            </div>
            <div class="text-gray-400 text-sm">Pengguna</div>
        </div>
        <div class="text-center p-4 bg-gray-800/30 rounded-xl">
            <div class="text-2xl font-bold text-white mb-1">
                <?php
                $products_count = $conn->query("SELECT COUNT(*) as total FROM products WHERE status = 'available'")->fetch_assoc()['total'];
                echo $products_count;
                ?>
            </div>
            <div class="text-gray-400 text-sm">Produk</div>
        </div>
        <div class="text-center p-4 bg-gray-800/30 rounded-xl">
            <div class="text-2xl font-bold text-white mb-1">
                <?php
                $sellers_count = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'seller' AND verified = 1")->fetch_assoc()['total'];
                echo $sellers_count;
                ?>
            </div>
            <div class="text-gray-400 text-sm">Seller</div>
        </div>
    </div>

    <!-- Featured Products -->
    <section class="mb-16">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold text-white">Produk Terbaru</h2>
            <a href="produk.php" class="text-[#C4B5FD] hover:text-purple-400 font-medium text-sm">
                Lihat semua →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php
            $sql = "SELECT p.*, u.nama as seller_name FROM products p 
                    JOIN users u ON p.seller_id = u.id 
                    WHERE p.status = 'available' 
                    ORDER BY p.created_at DESC LIMIT 8";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
            ?>
                    <div class="bg-gray-800/30 border border-gray-700 rounded-xl overflow-hidden hover:border-[#5800d4] transition-all duration-300">
                        <div class="relative">
                            <img src="uploads/<?php echo $row['foto']; ?>" alt="<?php echo $row['nama']; ?>"
                                class="w-full h-48 object-cover">
                            <div class="absolute top-3 right-3">
                                <span class="bg-green-500 text-white px-2 py-1 rounded text-xs font-medium">
                                    Tersedia
                                </span>
                            </div>
                        </div>

                        <div class="p-4">
                            <h3 class="font-semibold text-white mb-2 line-clamp-2">
                                <?php echo $row['nama']; ?>
                            </h3>

                            <div class="flex items-center justify-between mb-3">
                                <p class="text-lg font-bold text-[#5800d4]">
                                    Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>
                                </p>
                            </div>

                            <div class="text-sm text-gray-400 mb-4">
                                <span class="flex items-center space-x-1">
                                    <span>By <?php echo $row['seller_name']; ?></span>
                                </span>
                            </div>

                            <a href="detail.php?id=<?php echo $row['id']; ?>"
                                class="w-full bg-[#5800d4] hover:bg-purple-700 text-white py-2 rounded-lg font-medium transition-all duration-300 text-center block">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo '
                <div class="col-span-4 text-center py-12">
                    <div class="bg-gray-800/30 rounded-xl p-8 max-w-md mx-auto">
                        <div class="bg-gray-700 rounded-xl p-3 w-12 h-12 mx-auto mb-4 flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m8-8V4a1 1 0 00-1-1h-2a1 1 0 00-1 1v1M9 7h6"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-300 mb-2">Belum Ada Produk</h3>
                        <p class="text-gray-400 text-sm">Menunggu seller menambahkan produk.</p>
                    </div>
                </div>';
            }
            ?>
        </div>
    </section>

    <!-- Features -->
    <section class="mb-16">
        <div class="text-center mb-12">
            <h2 class="text-2xl font-bold text-white mb-4">Mengapa Memilih Lapak Ranah?</h2>
            <p class="text-gray-400 max-w-2xl mx-auto">
                Platform terpercaya dengan sistem yang aman untuk buyer dan seller.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center p-6 bg-gray-800/30 border border-gray-700 rounded-xl">
                <div class="bg-[#5800d4] w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-white mb-2">Sistem Rekber Aman</h3>
                <p class="text-gray-400 text-sm">
                    Pembayaran aman melalui rekening bersama. Buyer bayar ke sistem, seller dapat 95%.
                </p>
            </div>

            <div class="text-center p-6 bg-gray-800/30 border border-gray-700 rounded-xl">
                <div class="bg-[#5800d4] w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-white mb-2">Barang Berkualitas</h3>
                <p class="text-gray-400 text-sm">
                    Khusus barang bekas premium dengan kondisi terjamin dari seller terverifikasi.
                </p>
            </div>

            <div class="text-center p-6 bg-gray-800/30 border border-gray-700 rounded-xl">
                <div class="bg-[#5800d4] w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-white mb-2">Lokal Sumbar</h3>
                <p class="text-gray-400 text-sm">
                    Marketplace khusus Sumatera Barat. Dukung ekonomi lokal dan temukan barang unik.
                </p>
            </div>
        </div>
    </section>

    <!-- Simple CTA -->
    <?php if (!isLoggedIn()): ?>
        <section class="text-center py-12">
            <div class="bg-gray-800/30 border border-gray-700 rounded-2xl p-8 max-w-2xl mx-auto">
                <h3 class="text-xl font-semibold text-white mb-3">Bergabung dengan Lapak Ranah</h3>
                <p class="text-gray-400 mb-6">Mulai berbelanja atau berjualan dengan aman dan terpercaya.</p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="register.php?role=buyer" class="bg-[#5800d4] hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-medium transition-all">
                        Daftar sebagai Pembeli
                    </a>
                    <a href="register.php?role=seller" class="border border-[#5800d4] text-[#5800d4] hover:bg-[#5800d4] hover:text-white px-6 py-3 rounded-lg font-medium transition-all">
                        Daftar sebagai Seller
                    </a>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .slide {
        opacity: 0;
        transition: opacity 0.5s ease-in-out;
        pointer-events: none;
    }

    .slide.active {
        opacity: 1;
        pointer-events: all;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.dot');
        const prevButton = document.getElementById('prev-slide');
        const nextButton = document.getElementById('next-slide');
        let currentSlide = 0;
        let slideInterval;

        function showSlide(index) {
            // Hide all slides
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));

            // Show current slide
            slides[index].classList.add('active');
            dots[index].classList.add('active');
            currentSlide = index;
        }

        function nextSlide() {
            let next = currentSlide + 1;
            if (next >= slides.length) next = 0;
            showSlide(next);
        }

        function prevSlide() {
            let prev = currentSlide - 1;
            if (prev < 0) prev = slides.length - 1;
            showSlide(prev);
        }

        function startAutoSlide() {
            slideInterval = setInterval(nextSlide, 3000); // Ganti slide setiap 3 detik
        }

        function stopAutoSlide() {
            clearInterval(slideInterval);
        }

        // Event listeners
        nextButton.addEventListener('click', () => {
            nextSlide();
            stopAutoSlide();
            startAutoSlide();
        });

        prevButton.addEventListener('click', () => {
            prevSlide();
            stopAutoSlide();
            startAutoSlide();
        });

        // Dot click events
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                showSlide(index);
                stopAutoSlide();
                startAutoSlide();
            });
        });

        // Pause auto-slide on hover
        const slider = document.getElementById('hero-slider');
        slider.addEventListener('mouseenter', stopAutoSlide);
        slider.addEventListener('mouseleave', startAutoSlide);

        // Start auto-slide
        startAutoSlide();
    });
</script>

<?php include 'footer.php'; ?>