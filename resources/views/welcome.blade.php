<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Toko Bunga - BungaIndah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- Font -->
    <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
        }
    </style>
</head>

<body class="bg-pink-50 text-gray-800">

    <!-- === HEADER === -->
    <header class="bg-white shadow-md py-4">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-pink-600">🌸 BungaIndah</h1>
            <nav>
                <a href="#" class="text-gray-600 hover:text-pink-600 mx-2">Beranda</a>
                <a href="#" class="text-gray-600 hover:text-pink-600 mx-2">Produk</a>
                <a href="#" class="text-gray-600 hover:text-pink-600 mx-2">Kontak</a>
            </nav>
        </div>
    </header>

    <!-- === CAROUSEL === -->
    <div class="swiper mySwiper h-[300px] md:h-[400px] lg:h-[500px] w-full mt-4">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <img src="{{ asset('images/anggrek.jpeg') }}" class="w-full h-full object-cover" alt="Slide 1">
            </div>
            <div class="swiper-slide">
                <img src="images/gambar2.jpeg" class="w-full h-full object-cover" alt="Slide 2">
            </div>
            <div class="swiper-slide">
                <img src="images/gambar3.jpeg" class="w-full h-full object-cover" alt="Slide 3">
            </div>
        </div>
        <div class="swiper-button-next text-pink-600"></div>
        <div class="swiper-button-prev text-pink-600"></div>
        <div class="swiper-pagination"></div>
    </div>

    <!-- === PRODUK === -->
    <main class="container mx-auto px-4 py-10">
        <h2 class="text-3xl font-semibold text-center text-pink-700 mb-8">Koleksi Bunga Terbaru</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            <!-- Produk 1 -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                <img src="../images/mawarmerah.jpeg" alt="Buket Mawar" class="w-full h-48 object-cover">
                <div class="p-4">
                    <h3 class="text-lg font-semibold">Buket Mawar Merah</h3>
                    <p class="text-sm text-gray-600">Simbol cinta yang abadi</p>
                    <p class="mt-2 text-pink-600 font-bold text-lg">Rp 120.000</p>
                    <button class="mt-4 w-full bg-pink-500 hover:bg-pink-600 text-white py-2 rounded-lg">Pesan Sekarang</button>
                </div>
            </div>

            <!-- Produk 2 -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                <img src="../images/bungamatahari.jpeg" alt="Bunga Matahari" class="w-full h-48 object-cover">
                <div class="p-4">
                    <h3 class="text-lg font-semibold">Bunga Matahari Ceria</h3>
                    <p class="text-sm text-gray-600">Mencerahkan hari-harimu</p>
                    <p class="mt-2 text-pink-600 font-bold text-lg">Rp 95.000</p>
                    <button class="mt-4 w-full bg-pink-500 hover:bg-pink-600 text-white py-2 rounded-lg">Pesan Sekarang</button>
                </div>
            </div>

            <!-- Produk 3 -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                <img src="../images/lily.jpeg" alt="Lily Putih" class="w-full h-48 object-cover">
                <div class="p-4">
                    <h3 class="text-lg font-semibold">Lily Putih Elegan</h3>
                    <p class="text-sm text-gray-600">Keindahan dan kemurnian</p>
                    <p class="mt-2 text-pink-600 font-bold text-lg">Rp 110.000</p>
                    <button class="mt-4 w-full bg-pink-500 hover:bg-pink-600 text-white py-2 rounded-lg">Pesan Sekarang</button>
                </div>
            </div>

            <!-- Produk 4 -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                <img src="../images/anggrek.jpeg" alt="Anggrek Eksotis" class="w-full h-48 object-cover">
                <div class="p-4">
                    <h3 class="text-lg font-semibold">Anggrek Eksotis</h3>
                    <p class="text-sm text-gray-600">Cantik dan menawan</p>
                    <p class="mt-2 text-pink-600 font-bold text-lg">Rp 135.000</p>
                    <button class="mt-4 w-full bg-pink-500 hover:bg-pink-600 text-white py-2 rounded-lg">Pesan Sekarang</button>
                </div>
            </div>


        </div>
    </main>

    <!-- === FOOTER === -->
    <footer class="bg-white mt-16 py-6 shadow-inner">
        <div class="text-center text-sm text-gray-500">
            &copy; 2025 BungaIndah. Semua hak dilindungi.
        </div>
    </footer>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const swiper = new Swiper(".mySwiper", {
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });
    </script>
</body>

</html>