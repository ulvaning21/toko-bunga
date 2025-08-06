<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bunga Mawar - BungaIndah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
        }
    </style>
</head>
<body class="bg-pink-50 text-gray-800">

    <!-- HEADER -->
    <header class="bg-white shadow-md py-4">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-pink-600">🌸 BungaIndah</h1>
            <nav>
                <a href="/" class="text-gray-600 hover:text-pink-600 mx-2">Beranda</a>
                <a href="/produk" class="text-gray-600 hover:text-pink-600 mx-2">Produk</a>
                <a href="/kontak" class="text-gray-600 hover:text-pink-600 mx-2">Kontak</a>
            </nav>
        </div>
    </header>

    <!-- DETAIL PRODUK -->
    <main class="container mx-auto px-4 py-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <!-- Gambar -->
            <div>
                <img src="{{ asset('images/mawarmerah.jpeg') }}" alt="Buket Mawar Merah" class="w-full h-auto rounded-xl shadow-md">
            </div>
            <!-- Deskripsi -->
            <div>
                <h2 class="text-3xl font-bold text-pink-700 mb-4">Buket Mawar Merah</h2>
                <p class="text-gray-700 mb-4">Buket mawar merah yang indah dan harum ini menjadi simbol cinta yang abadi. Cocok untuk hadiah ulang tahun, pernikahan, atau momen romantis lainnya.</p>
                <ul class="list-disc list-inside mb-4 text-gray-600">
                    <li>Isi: 12 tangkai mawar merah segar</li>
                    <li>Dekorasi elegan dengan pita satin</li>
                    <li>Tersedia kartu ucapan gratis</li>
                </ul>
                <p class="text-2xl font-bold text-pink-600 mb-6">Rp 120.000</p>
                <button class="bg-pink-500 hover:bg-pink-600 text-white py-3 px-6 rounded-lg shadow-md transition">Pesan Sekarang</button>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-white mt-16 py-6 shadow-inner">
        <div class="text-center text-sm text-gray-500">
            &copy; 2025 BungaIndah. Semua hak dilindungi.
        </div>
    </footer>
</body>
</html>
