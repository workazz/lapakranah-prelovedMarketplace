<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapak Ranah - Footer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .content {
            flex: 1;
            padding: 2rem;
        }

        .footer-link {
            transition: all 0.3s ease;
        }

        .footer-link:hover {
            transform: translateX(5px);
        }

        .social-icon {
            transition: all 0.3s ease;
        }

        .social-icon:hover {
            transform: translateY(-3px);
        }
    </style>
</head>

<body>
    <!-- Footer -->
    <footer class="bg-gray-900 border-t border-gray-800 mt-20">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Brand Section -->
                <div class="lg:col-span-2">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4 shadow-lg overflow-hidden border-2 border-[#5800d4]">
                            <img src="uploads/gambar.png" alt="Lapak Ranah" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-white">Lapak Ranah</h3>
                            <p class="text-gray-400 text-sm">Premium Secondhand Marketplace</p>
                        </div>
                    </div>
                    <p class="text-gray-400 leading-relaxed max-w-md mb-6">
                        Marketplace barang bekas premium khusus Sumatera Barat. Temukan barang berkualitas dengan harga terjangkau dan ramah lingkungan.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="social-icon bg-gray-800 w-10 h-10 rounded-full flex items-center justify-center text-gray-400 hover:text-white hover:bg-[#5800d4]">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon bg-gray-800 w-10 h-10 rounded-full flex items-center justify-center text-gray-400 hover:text-white hover:bg-[#5800d4]">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-icon bg-gray-800 w-10 h-10 rounded-full flex items-center justify-center text-gray-400 hover:text-white hover:bg-[#5800d4]">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon bg-gray-800 w-10 h-10 rounded-full flex items-center justify-center text-gray-400 hover:text-white hover:bg-[#5800d4]">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold text-white mb-4 pb-2 border-b border-gray-800">Tautan Cepat</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="footer-link text-gray-400 hover:text-[#5800d4] flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-[#5800d4]"></i> Beranda</a></li>
                        <li><a href="tentang.php" class="footer-link text-gray-400 hover:text-[#5800d4] flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-[#5800d4]"></i> Tentang Kami</a></li>
                        <li><a href="#" class="footer-link text-gray-400 hover:text-[#5800d4] flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-[#5800d4]"></i> Cara Berjualan</a></li>
                        <li><a href="#" class="footer-link text-gray-400 hover:text-[#5800d4] flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-[#5800d4]"></i> Cara Membeli</a></li>
                        <li><a href="#" class="footer-link text-gray-400 hover:text-[#5800d4] flex items-center"><i class="fas fa-chevron-right text-xs mr-2 text-[#5800d4]"></i> Kategori Barang</a></li>
                    </ul>
                </div>

                <!-- Contact & Location -->
                <div>
                    <h3 class="text-lg font-semibold text-white mb-4 pb-2 border-b border-gray-800">Kontak & Lokasi</h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="w-8 h-8 bg-[#5800d4] rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                                <i class="fas fa-envelope text-white text-xs"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 font-medium">Email</p>
                                <p class="text-gray-300">info@lapakranah.com</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-8 h-8 bg-[#5800d4] rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                                <i class="fas fa-phone text-white text-xs"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 font-medium">Telepon</p>
                                <p class="text-gray-300">+62 812-3456-7890</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-8 h-8 bg-[#5800d4] rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-white text-xs"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 font-medium">Lokasi</p>
                                <p class="text-gray-300">Sumatera Barat, Indonesia</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Section -->
            <div class="border-t border-gray-800 mt-8 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-center md:text-left mb-4 md:mb-0">
                    &copy; 2024 Lapak Ranah. All rights reserved.
                </p>
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-400 hover:text-[#5800d4] transition-colors duration-300 text-sm">Syarat & Ketentuan</a>
                    <a href="#" class="text-gray-400 hover:text-[#5800d4] transition-colors duration-300 text-sm">Kebijakan Privasi</a>
                    <a href="#" class="text-gray-400 hover:text-[#5800d4] transition-colors duration-300 text-sm">Peta Situs</a>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>