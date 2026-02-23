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

      <div class="relative text-xl cursor-pointer" >
        <a href="{{route('orders.list')}}">

          🛒
        </a>
      <span class="absolute -top-2 -right-2 bg-red-500 text-xs px-1 rounded-full">
        {{ count($orders ?? []) }}
      </span>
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
          <button 
          onclick="openModal('{{ $item->id }}','{{ $item->name }}','{{ $item->price }}')" 
          class="w-full bg-orange-500 text-white py-2 rounded hover:bg-orange-600 transition">
          Beli
          </button>

        </div>
      </div>
        @endforeach
    

    </div>
  </section>
  <!-- MODAL ORDER -->
<div id="orderModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
  <div class="bg-white w-96 rounded-xl shadow-lg p-6 relative">

    <!-- CLOSE BUTTON -->
    <button onclick="closeModal()" 
      class="absolute top-2 right-3 text-gray-500 text-xl">
      &times;
    </button>

    <h2 class="text-xl font-bold mb-4">Form Order</h2>

    <form action="{{ route('order.make') }}" method="POST" class="space-y-4">
      
    @csrf

    <!-- hidden minuman_id -->
    <input type="hidden" name="minuman_id" id="minumanId">

    <!-- Nama Produk -->
    <div>
    <label class="block text-sm font-semibold">Produk</label>
    <input type="text" id="productName"
    class="w-full border rounded px-3 py-2 bg-gray-100" readonly>
    </div>

    <!-- Harga -->
    <div>
    <label class="block text-sm font-semibold">Harga</label>
    <input type="text" id="productPrice"
    class="w-full border rounded px-3 py-2 bg-gray-100" readonly>
    </div>

    <!-- Qty -->
    <div>
    <label class="block text-sm font-semibold">Jumlah</label>
    <input type="number" name="qty" min="1" value="1"
    class="w-full border rounded px-3 py-2">
    </div>

    <!-- Payment -->
    <div>
    <label class="block text-sm font-semibold">Metode Pembayaran</label>
    <select name="payment"
    class="w-full border rounded px-3 py-2">
    <option value="qris">QRIS</option>
    <option value="transfer">Transfer</option>
    <option value="cod">COD</option>
    </select>
    </div>

    <button type="submit"
    class="w-full bg-orange-500 text-white py-2 rounded">
    Pesan Sekarang
    </button>

    </form>


  </div>
</div>



<script>
function openModal(id, name, price) {
    document.getElementById("orderModal").classList.remove("hidden");
    document.getElementById("orderModal").classList.add("flex");

    document.getElementById("minumanId").value = id;
    document.getElementById("productName").value = name;
    document.getElementById("productPrice").value = price;
}

function closeModal() {
    document.getElementById("orderModal").classList.add("hidden");
    document.getElementById("orderModal").classList.remove("flex");
}


</script>


</body>
</html>
