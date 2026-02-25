<x-layouts.app title="Dashboard">
    <div class="grid gap-4 md:grid-cols-4">
        <div class="rounded border bg-white p-4">
            <p class="text-sm text-slate-500">Total Order</p>
            <p class="text-2xl font-semibold">{{ $totalOrders }}</p>
        </div>
        <div class="rounded border bg-white p-4 md:col-span-2">
            <p class="text-sm text-slate-500">Total Omzet</p>
            <p class="text-2xl font-semibold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="rounded border bg-white p-4">
            <p class="text-sm text-slate-500">Aksi Cepat</p>
            <a href="{{ route('orders.create') }}" class="mt-2 inline-block rounded bg-slate-900 px-3 py-2 text-sm text-white">Buat Order</a>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded border bg-white p-4">
            <h2 class="mb-3 font-semibold">Order per Paket</h2>
            <table class="w-full text-sm">
                <thead>
                <tr class="text-left text-slate-500">
                    <th class="py-2">Paket</th>
                    <th class="py-2">Jumlah</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($ordersPerPackage as $row)
                    <tr class="border-t">
                        <td class="py-2">{{ $row->name }}</td>
                        <td class="py-2">{{ $row->total }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="rounded border bg-white p-4">
            <h2 class="mb-3 font-semibold">Order per Bulan</h2>
            <table class="w-full text-sm">
                <thead>
                <tr class="text-left text-slate-500">
                    <th class="py-2">Bulan</th>
                    <th class="py-2">Jumlah</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($ordersPerMonth as $row)
                    <tr class="border-t">
                        <td class="py-2">{{ $row->month_key }}</td>
                        <td class="py-2">{{ $row->total }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6 rounded border bg-white p-4">
        <h2 class="mb-3 font-semibold">Order Terbaru</h2>
        <table class="w-full text-sm">
            <thead>
            <tr class="text-left text-slate-500">
                <th class="py-2">No Order</th>
                <th class="py-2">Klien</th>
                <th class="py-2">Paket</th>
                <th class="py-2">Harga</th>
                <th class="py-2"></th>
            </tr>
            </thead>
            <tbody>
            @forelse ($latestOrders as $order)
                <tr class="border-t">
                    <td class="py-2">{{ $order->order_number }}</td>
                    <td class="py-2">{{ $order->client_name }}</td>
                    <td class="py-2">{{ $order->package->name }}</td>
                    <td class="py-2">Rp {{ number_format((float) $order->package_price, 0, ',', '.') }}</td>
                    <td class="py-2">
                        <a href="{{ route('orders.show', $order) }}" class="text-blue-600">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-4 text-center text-slate-500">Belum ada order.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
