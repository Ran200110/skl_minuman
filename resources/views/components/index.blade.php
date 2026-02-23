<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>E-Commerce App</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

  <!-- NAVBAR -->
  <nav class="bg-orange-500 text-white">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-4">
      <h1 class="text-2xl font-bold">MyShop</h1>

      <div class="flex-1">
        <input type="text" placeholder="Cari produk..."
          class="w-full px-4 py-2 rounded text-black focus:outline-none">
      </div>

      <div class="relative text-xl">
        🛒
        <span class="absolute -top-2 -right-2 bg-red-500 text-xs px-1 rounded-full">3</span>
      </div>
    </div>
  </nav>

  <!-- BANNER -->
  <section class="max-w-7xl mx-auto px-4 mt-6">
    <div class="grid grid-cols-3 gap-4">
      <div class="col-span-2 bg-orange-400 rounded-xl p-8 text-white">
        <h2 class="text-3xl font-bold mb-2">Belanja Produk Lokal</h2>
        <p class="mb-4">Diskon hingga 15%</p>
        <button class="bg-white text-orange-500 px-4 py-2 rounded font-semibold">
          Belanja Sekarang
        </button>
      </div>

      <div class="bg-red-500 rounded-xl p-6 text-white">
        <h3 class="text-xl font-bold">Produk Original</h3>
        <p class="mt-2">Diskon s/d 50%</p>
      </div>
    </div>
  </section>

  <!-- MENU FITUR -->
  <section class="max-w-7xl mx-auto px-4 mt-8">
    <div class="grid grid-cols-5 gap-6 text-center">
      <div class="bg-white p-4 rounded-lg shadow">🏬<p>Shopee Mall</p></div>
      <div class="bg-white p-4 rounded-lg shadow">⚡<p>Flash Sale</p></div>
      <div class="bg-white p-4 rounded-lg shadow">📱<p>Pulsa</p></div>
      <div class="bg-white p-4 rounded-lg shadow">🚚<p>Gratis Ongkir</p></div>
      <div class="bg-white p-4 rounded-lg shadow">🎁<p>Voucher</p></div>
    </div>
  </section>

  <!-- KATEGORI -->
  <section class="max-w-7xl mx-auto px-4 mt-10">
    <h2 class="text-xl font-bold mb-4">Kategori</h2>
    <div class="grid grid-cols-6 gap-4">
      <div class="bg-white p-4 rounded text-center">📺 Elektronik</div>
      <div class="bg-white p-4 rounded text-center">💻 Komputer</div>
      <div class="bg-white p-4 rounded text-center">📱 Handphone</div>
      <div class="bg-white p-4 rounded text-center">👕 Pakaian</div>
      <div class="bg-white p-4 rounded text-center">👟 Sepatu</div>
      <div class="bg-white p-4 rounded text-center">🎒 Tas</div>
    </div>
  </section>

  <!-- PRODUK -->
  <section class="max-w-7xl mx-auto px-4 mt-12 mb-16">
    <h2 class="text-xl font-bold mb-6">Produk Terbaru</h2>

    <div class="grid grid-cols-5 gap-6">
        @foreach ($minuman as $item)
      <!-- CARD -->
      <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
        <div class="relative">
          <img src="https://picsum.photos/300/200?1"
            class="w-full">
        
          </span>
          <span class="absolute top-2 right-2 text-white bg-black/50 px-2 rounded">
            5%
          </span>
        </div>
        <div class="p-4">
          <h3 class="text-sm font-semibold mb-1">
            {{ $item->name}}
          </h3>
          <div class="flex items-center text-yellow-400 text-sm mb-1">
            ⭐⭐⭐⭐☆
            <span class="text-gray-500 text-xs ml-2">(999+)</span>
          </div>
          {{ $item->price}}
          <button class="w-full bg-orange-500 text-white py-2 rounded hover:bg-orange-600 transition">
            Tambah ke Keranjang
          </button>
        </div>
      </div>
        @endforeach
    

    </div>
  </section>

</body>
</html>
