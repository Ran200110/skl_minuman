<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Order Saya - MyShop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- HEADER -->
<header class="bg-orange-500 shadow-md">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <h1 class="text-white text-xl font-bold">
            Order Saya
        </h1>

        <a href="{{ route('landing.index') }}"
           class="bg-white text-orange-500 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-100 transition">
            Kembali Belanja
        </a>
    </div>
</header>

<main class="max-w-7xl mx-auto px-4 py-8">

    <!-- SUMMARY -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <!-- Total Order -->
        <div class="bg-white border border-orange-100 p-6 rounded-xl shadow-sm">
            <p class="text-orange-500 text-sm font-medium">Total Order</p>
            <p class="text-2xl font-bold text-orange-600 mt-2">
                {{ $orders->count() }}
            </p>
        </div>

        <!-- Total Item -->
        <div class="bg-white border border-orange-100 p-6 rounded-xl shadow-sm">
            <p class="text-orange-500 text-sm font-medium">Total Item Dibeli</p>
            <p class="text-2xl font-bold text-orange-600 mt-2">
                {{ $orders->sum('qty') }}
            </p>
        </div>

        <!-- Total Belanja -->
        <div class="bg-white border border-orange-100 p-6 rounded-xl shadow-sm">
            <p class="text-orange-500 text-sm font-medium">Total Belanja</p>
            <p class="text-2xl font-bold text-orange-600 mt-2">
                Rp {{ number_format($orders->sum(fn($o) => ($o->minuman->price ?? 0) * $o->qty), 0, ',', '.') }}
            </p>
        </div>

    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="w-full text-sm">
            <thead class="bg-orange-50 text-orange-600 uppercase text-xs tracking-wider">
                <tr>
                    <th class="text-left px-6 py-4">Produk</th>
                    <th class="text-left px-6 py-4">Harga</th>
                    <th class="text-left px-6 py-4">Jumlah</th>
                    <th class="text-left px-6 py-4">Pembayaran</th>
                    <th class="text-left px-6 py-4">Total</th>
                    <th class="text-left px-6 py-4">Tanggal</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse ($orders as $order)
                <tr class="hover:bg-orange-50 transition">

                    <!-- Nama Produk -->
                    <td class="px-6 py-4 font-medium text-gray-800">
                        {{ $order->minuman->name ?? '-' }}
                    </td>

                    <!-- Harga -->
                    <td class="px-6 py-4 text-gray-600">
                        Rp {{ number_format($order->minuman->price ?? 0, 0, ',', '.') }}
                    </td>

                    <!-- Qty -->
                    <td class="px-6 py-4 text-gray-600">
                        {{ $order->qty }}
                    </td>

                    <!-- Payment -->
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs rounded-full
                            @if($order->payment == 'cod')
                                bg-orange-100 text-orange-600
                            @elseif($order->payment == 'qris')
                                bg-green-100 text-green-600
                            @else
                                bg-blue-100 text-blue-600
                            @endif">
                            {{ strtoupper($order->payment) }}
                        </span>
                    </td>

                    <!-- Total -->
                    <td class="px-6 py-4 font-bold text-orange-600">
                        Rp {{ number_format(($order->minuman->price ?? 0) * $order->qty, 0, ',', '.') }}
                    </td>

                    <!-- Tanggal -->
                    <td class="px-6 py-4 text-gray-500">
                        {{ $order->created_at->format('d M Y, H:i') }}
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-10 text-orange-500">
                        Belum ada order
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>

    </div>

</main>

</body>
</html>
