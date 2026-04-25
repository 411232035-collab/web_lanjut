<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komunitas COVID-19 (Komintas C19)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .gradient-text { background: linear-gradient(135deg, #3B82F6 0%, #7C3AED 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .smooth-scroll { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-white smooth-scroll">

<!-- 🎯 NAVBAR PROFESIONAL -->
<nav class="fixed w-full top-0 z-50 bg-white/95 backdrop-blur shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <span class="text-3xl">�️</span>
                <span class="text-2xl font-bold gradient-text">KBGG C'19</span>
            </div>

            <!-- Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="#dashboard" class="text-gray-700 hover:text-blue-600 font-medium transition">Dashboard</a>
                <a href="#tentang" class="text-gray-700 hover:text-blue-600 font-medium transition">Tentang</a>
                <a href="#fitur" class="text-gray-700 hover:text-blue-600 font-medium transition">Fitur</a>
                <a href="#kontak" class="text-gray-700 hover:text-blue-600 font-medium transition">Kontak</a>
                <a href="/dashboard" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">Masuk</a>
            </div>

            <!-- Mobile Menu Button -->
            <button class="md:hidden p-2 rounded-lg hover:bg-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>
</nav>

<!-- 🎨 HERO SECTION -->
<section class="pt-20 pb-20 bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
        <div class="mb-8">
            <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold mb-6">
                🌍 Komunitas Indonesia
            </span>
        </div>

        <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6 leading-tight">
            Komunitas Bred Gojek <span class="gradient-text">Lawan COVID-19</span>
        </h1>

        <p class="text-xl text-gray-600 max-w-3xl mx-auto mb-8">
            KBGG C'19 adalah platform komunitas terpadu untuk monitoring kesehatan, program vaksinasi, 
            dan berbagi informasi akurat tentang COVID-19 secara transparan dan profesional di Jakarta Barat.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/dashboard" class="bg-blue-600 text-white px-8 py-4 rounded-lg hover:bg-blue-700 transition font-semibold text-lg shadow-lg hover:shadow-xl">
                🚀 Masuk Dashboard
            </a>
            <a href="#tentang" class="border-2 border-blue-600 text-blue-600 px-8 py-4 rounded-lg hover:bg-blue-50 transition font-semibold text-lg">
                📖 Pelajari Lebih Lanjut
            </a>
        </div>
    </div>

    <!-- Statistik Hero -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg p-6 shadow-lg text-center">
                <div class="text-4xl font-bold text-blue-600 mb-2">100K+</div>
                <div class="text-gray-600">Anggota Komunitas</div>
            </div>
            <div class="bg-white rounded-lg p-6 shadow-lg text-center">
                <div class="text-4xl font-bold text-green-600 mb-2">500+</div>
                <div class="text-gray-600">Program Vaksinasi</div>
            </div>
            <div class="bg-white rounded-lg p-6 shadow-lg text-center">
                <div class="text-4xl font-bold text-purple-600 mb-2">2500+</div>
                <div class="text-gray-600">Diskusi Aktif</div>
            </div>
        </div>
    </div>
</section>

<!-- 📋 FITUR UTAMA -->
<section id="fitur" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">✨ Fitur Unggulan</h2>
            <p class="text-xl text-gray-600">Platform lengkap untuk mengelola komunitas COVID-19</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Fitur 1: Dashboard -->
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-lg hover:shadow-xl transition">
                <div class="text-5xl mb-4">📊</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Dashboard Real-time</h3>
                <p class="text-gray-700">Pantau statistik kesehatan komunitas, kasus aktif, dan vaksinasi secara real-time dengan visualisasi data yang jelas.</p>
            </div>

            <!-- Fitur 2: Laporan Kasus -->
            <div class="bg-gradient-to-br from-red-50 to-red-100 p-8 rounded-lg hover:shadow-xl transition">
                <div class="text-5xl mb-4">🩺</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Laporan Kasus</h3>
                <p class="text-gray-700">Catat dan pantau laporan kasus COVID-19 dengan status lengkap, gejala, dan riwayat kesehatan anggota.</p>
            </div>

            <!-- Fitur 3: Program Vaksinasi -->
            <div class="bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-lg hover:shadow-xl transition">
                <div class="text-5xl mb-4">💉</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Program Vaksinasi</h3>
                <p class="text-gray-700">Kelola jadwal vaksinasi, lokasi pelaksanaan, kuota peserta, dan tracking status vaksinasi komunitas.</p>
            </div>

            <!-- Fitur 4: Forum Diskusi -->
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-8 rounded-lg hover:shadow-xl transition">
                <div class="text-5xl mb-4">💬</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Forum Diskusi</h3>
                <p class="text-gray-700">Wadah komunikasi anggota untuk berbagi pengalaman, tips kesehatan, dan saling mendukung.</p>
            </div>

            <!-- Fitur 5: Berita & Update -->
            <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 p-8 rounded-lg hover:shadow-xl transition">
                <div class="text-5xl mb-4">📰</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Berita & Update</h3>
                <p class="text-gray-700">Informasi terbaru dan akurat tentang COVID-19, kebijakan kesehatan, dan edukasi pencegahan.</p>
            </div>

            <!-- Fitur 6: Manajemen Anggota -->
            <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 p-8 rounded-lg hover:shadow-xl transition">
                <div class="text-5xl mb-4">👥</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Manajemen Anggota</h3>
                <p class="text-gray-700">Data lengkap anggota komunitas dengan tracking status kesehatan dan riwayat vaksinasi.</p>
            </div>
        </div>
    </div>
</section>

<!-- 🎯 TENTANG KAMI -->
<section id="tentang" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-4xl font-bold text-gray-900 mb-6">Tentang Komintas C19</h2>
                <p class="text-gray-700 text-lg mb-4">
                    Komintas C19 adalah inisiatif komunitas yang didirikan untuk memberikan solusi terpadu dalam menghadapi pandemi COVID-19. 
                    Kami percaya bahwa transparansi, edukasi, dan kebersamaan adalah kunci dalam melawan penyakit ini.
                </p>
                <p class="text-gray-700 text-lg mb-6">
                    Platform kami dirancang untuk memudahkan monitoring kesehatan komunitas, koordinasi program vaksinasi, 
                    dan penyebaran informasi akurat kepada seluruh anggota.
                </p>

                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <span class="text-2xl">✅</span>
                        <span class="text-gray-700"><strong>Transparan:</strong> Semua data dibagikan secara terbuka</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="text-2xl">✅</span>
                        <span class="text-gray-700"><strong>Profesional:</strong> Didukung oleh data dan bukti ilmiah</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="text-2xl">✅</span>
                        <span class="text-gray-700"><strong>Inklusif:</strong> Terbuka untuk semua kalangan masyarakat</span>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-blue-600 to-indigo-600 rounded-lg p-12 text-white">
                <h3 class="text-3xl font-bold mb-8">Misi Kami</h3>
                <div class="space-y-6">
                    <div>
                        <div class="text-2xl font-bold mb-2">🎯 Monitoring Kesehatan</div>
                        <p class="text-blue-100">Memantau status kesehatan komunitas secara real-time dan akurat</p>
                    </div>
                    <div>
                        <div class="text-2xl font-bold mb-2">💪 Edukasi Kesehatan</div>
                        <p class="text-blue-100">Menyediakan informasi akurat dan edukasi tentang COVID-19</p>
                    </div>
                    <div>
                        <div class="text-2xl font-bold mb-2">🤝 Kebersamaan</div>
                        <p class="text-blue-100">Membangun solidaritas dan saling mendukung antar anggota</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 📸 KEGIATAN & GALERI -->
<section id="kegiatan" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">🎉 Kegiatan Komunitas</h2>
            <p class="text-xl text-gray-600">Aksi nyata dan program yang sudah dilaksanakan</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition">
                <div class="bg-gradient-to-r from-blue-400 to-blue-600 h-40 flex items-center justify-center">
                    <span class="text-5xl">💉</span>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Program Vaksinasi Masif</h3>
                    <p class="text-gray-600 mb-4">Koordinasi program vaksinasi untuk semua anggota komunitas dengan jadwal teratur.</p>
                    <a href="#" class="text-blue-600 font-semibold hover:text-blue-800">Lihat Detail →</a>
                </div>
            </div>

            <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition">
                <div class="bg-gradient-to-r from-red-400 to-red-600 h-40 flex items-center justify-center">
                    <span class="text-5xl">🏥</span>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Sosialisasi Kesehatan</h3>
                    <p class="text-gray-600 mb-4">Edukasi dan sosialisasi tentang pencegahan COVID-19 kepada masyarakat luas.</p>
                    <a href="#" class="text-blue-600 font-semibold hover:text-blue-800">Lihat Detail →</a>
                </div>
            </div>

            <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition">
                <div class="bg-gradient-to-r from-green-400 to-green-600 h-40 flex items-center justify-center">
                    <span class="text-5xl">🤝</span>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Bantuan Sosial</h3>
                    <p class="text-gray-600 mb-4">Program pendampingan dan bantuan untuk anggota yang terdampak pandemi.</p>
                    <a href="#" class="text-blue-600 font-semibold hover:text-blue-800">Lihat Detail →</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 💬 TESTIMONI -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">⭐ Testimoni Anggota</h2>
            <p class="text-xl text-gray-600">Kisah nyata dari anggota komunitas</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <div class="flex items-center mb-4">
                    <span class="text-3xl mr-4">👨</span>
                    <div>
                        <div class="font-bold text-gray-900">Budi Santoso</div>
                        <div class="text-sm text-gray-600">Anggota Aktif</div>
                    </div>
                </div>
                <p class="text-gray-700 mb-4">"Platform ini sangat membantu dalam memantau kesehatan komunitas. Informasinya akurat dan transparan."</p>
                <div class="flex text-yellow-400">⭐⭐⭐⭐⭐</div>
            </div>

            <div class="bg-white p-8 rounded-lg shadow-lg">
                <div class="flex items-center mb-4">
                    <span class="text-3xl mr-4">👩</span>
                    <div>
                        <div class="font-bold text-gray-900">Siti Nurhaliza</div>
                        <div class="text-sm text-gray-600">Koordinator Vaksinasi</div>
                    </div>
                </div>
                <p class="text-gray-700 mb-4">"Sistem manajemen vaksinasi Komintas C19 membuat koordinasi program menjadi lebih mudah dan efisien."</p>
                <div class="flex text-yellow-400">⭐⭐⭐⭐⭐</div>
            </div>

            <div class="bg-white p-8 rounded-lg shadow-lg">
                <div class="flex items-center mb-4">
                    <span class="text-3xl mr-4">👨</span>
                    <div>
                        <div class="font-bold text-gray-900">Ahmad Wijaya</div>
                        <div class="text-sm text-gray-600">Peserta Forum</div>
                    </div>
                </div>
                <p class="text-gray-700 mb-4">"Forum diskusi di platform ini memberikan wadah yang aman untuk berbagi pengalaman dan saling mendukung."</p>
                <div class="flex text-yellow-400">⭐⭐⭐⭐⭐</div>
            </div>
        </div>
    </div>
</section>

<!-- 📞 KONTAK & CTA -->
<section id="kontak" class="py-20 bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">Mari Bergabung dengan Komintas C19</h2>
            <p class="text-xl text-blue-100">Bersama kita lebih kuat dalam menghadapi pandemi</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            <div class="text-center">
                <div class="text-5xl mb-4">📱</div>
                <h3 class="text-xl font-bold mb-2">WhatsApp</h3>
                <p class="text-blue-100">+62 8xx xxxx xxxx</p>
            </div>
            <div class="text-center">
                <div class="text-5xl mb-4">📧</div>
                <h3 class="text-xl font-bold mb-2">Email</h3>
                <p class="text-blue-100">admin@komunitasc19.com</p>
            </div>
            <div class="text-center">
                <div class="text-5xl mb-4">📍</div>
                <h3 class="text-xl font-bold mb-2">Lokasi</h3>
                <p class="text-blue-100">Seluruh Indonesia</p>
            </div>
        </div>

        <div class="text-center">
            <a href="/dashboard" class="inline-block bg-white text-blue-600 px-10 py-4 rounded-lg font-bold text-lg hover:bg-blue-50 transition shadow-lg">
                🚀 Masuk Sekarang
            </a>
        </div>
    </div>
</section>

<!-- ⬇️ FOOTER -->
<footer class="bg-gray-900 text-gray-400 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <span class="text-2xl">🏥</span>
                    <span class="text-xl font-bold text-white">Komintas C19</span>
                </div>
                <p class="text-sm">Platform komunitas terpadu untuk monitoring COVID-19 dan vaksinasi.</p>
            </div>

            <div>
                <h4 class="text-white font-bold mb-4">Menu</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="/dashboard" class="hover:text-white transition">Dashboard</a></li>
                    <li><a href="#tentang" class="hover:text-white transition">Tentang</a></li>
                    <li><a href="#fitur" class="hover:text-white transition">Fitur</a></li>
                    <li><a href="#kontak" class="hover:text-white transition">Kontak</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold mb-4">Fitur</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="/dashboard" class="hover:text-white transition">Dashboard</a></li>
                    <li><a href="/laporan-kasus" class="hover:text-white transition">Laporan Kasus</a></li>
                    <li><a href="/jadwal-vaksinasi" class="hover:text-white transition">Vaksinasi</a></li>
                    <li><a href="/forum-diskusi" class="hover:text-white transition">Forum</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold mb-4">Legal</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white transition">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-white transition">Terms of Service</a></li>
                    <li><a href="#" class="hover:text-white transition">Contact Us</a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-800 pt-8 text-center">
            <p class="text-sm">
                © 2026 Komunitas COVID-19 (Komintas C19). Semua hak dilindungi. 
                <span class="mx-2">|</span>
                Dibuat dengan ❤️ untuk Indonesia
            </p>
        </div>
    </div>
</footer>

</body>
</html>

<section class="event">
    <h2>Kegiatan Kami</h2>
    <div class="card-container">
        <div class="card">Kumpul Rutin</div>
        <div class="card">Touring</div>
        <div class="card">Bakti Sosial</div>
    </div>
</section>

<footer>
    <p>© 2026 Komunitas C19 | Dibuat oleh Agus</p>
</footer>

</body>
</html>