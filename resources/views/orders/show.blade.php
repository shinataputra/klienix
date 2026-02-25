<x-layouts.app title="Detail Order">
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded border bg-white p-4 lg:col-span-2">
            <h1 class="text-xl font-semibold">Detail Order {{ $order->order_number }}</h1>
            <p class="mb-4 text-sm text-slate-500">Tanggal order: {{ $order->order_date->format('d-m-Y') }}</p>

            <div class="grid gap-3 text-sm md:grid-cols-2">
                <div><span class="font-semibold">Nama Klien:</span> {{ $order->client_name }}</div>
                <div><span class="font-semibold">Kontak:</span> {{ $order->contact_whatsapp }}</div>
                <div><span class="font-semibold">Jenis Klien:</span> {{ strtoupper($order->client_type) }}</div>
                <div><span class="font-semibold">Judul Aplikasi:</span> {{ $order->app_title }}</div>
                <div><span class="font-semibold">Deadline:</span> {{ $order->deadline->format('d-m-Y') }}</div>
                <div><span class="font-semibold">Paket:</span> {{ $order->package->name }}</div>
                <div><span class="font-semibold">Total Poin:</span> {{ $order->total_points }}</div>
                <div><span class="font-semibold">Harga Paket:</span> Rp {{ number_format((float) $order->package_price, 0, ',', '.') }}</div>
                <div><span class="font-semibold">Penyesuaian Spesifikasi:</span> Rp {{ number_format((float) $order->spec_adjustment_fee, 0, ',', '.') }}</div>
                <div><span class="font-semibold">Add-on Fitur Kompleks:</span> Rp {{ number_format((float) $order->feature_addon_fee, 0, ',', '.') }}</div>
                <div><span class="font-semibold">Setup Server:</span> Rp {{ number_format((float) $order->server_setup_fee, 0, ',', '.') }}</div>
                <div><span class="font-semibold">Total Pembayaran:</span> Rp {{ number_format((float) $order->total_payment, 0, ',', '.') }}</div>
                <div><span class="font-semibold">DP:</span> Rp {{ number_format((float) $order->down_payment, 0, ',', '.') }}</div>
                <div><span class="font-semibold">Database:</span> {{ strtoupper($order->database_type ?? '-') }}</div>
                <div><span class="font-semibold">Framework:</span> {{ $order->framework_preference ? ucwords(str_replace('-', ' ', $order->framework_preference)) : '-' }}</div>
                <div><span class="font-semibold">Deploy:</span> {{ $order->deployment_type ? ucwords(str_replace('-', ' ', $order->deployment_type)) : '-' }}</div>
                <div><span class="font-semibold">Hosting:</span> {{ $order->hosting_package ? ucwords(str_replace('-', ' ', $order->hosting_package)) : '-' }}</div>
            </div>

            <div class="mt-4 text-sm">
                <p class="font-semibold">Masalah Utama</p>
                <p>{{ $order->main_problem }}</p>
            </div>
            <div class="mt-4 text-sm">
                <p class="font-semibold">Target Pengguna</p>
                <p>{{ $order->target_users }}</p>
            </div>
            <div class="mt-4 text-sm">
                <p class="font-semibold">Fitur Terpilih</p>
                <ul class="list-disc pl-5">
                    @forelse ($order->features as $feature)
                        <li>{{ $feature->pivot->feature_name_snapshot }} (+{{ $feature->pivot->points_snapshot }})</li>
                    @empty
                        <li>Tidak ada fitur.</li>
                    @endforelse
                </ul>
            </div>
            <div class="mt-4 text-sm">
                <p class="font-semibold">Catatan Teknis Developer</p>
                <p><strong>Alur dari brief klien:</strong> {{ $order->app_flow_brief ?: '-' }}</p>
                <p><strong>Sistem lama:</strong> {{ $order->existing_system ?: '-' }}</p>
                <p><strong>Modul inti:</strong> {{ $order->core_modules ?: '-' }}</p>
                <p><strong>Integrasi:</strong> {{ $order->integrations ?: '-' }}</p>
                <p><strong>Referensi:</strong> {{ $order->reference_examples ?: '-' }}</p>
                <p><strong>Catatan teknis:</strong> {{ $order->technical_notes ?: '-' }}</p>
            </div>
            @if (!empty($order->feature_scope_details))
                <div class="mt-4 text-sm">
                    <p class="font-semibold">Detail Tambahan Checklist</p>
                    @foreach ($order->feature_scope_details as $label => $value)
                        @if ($value)
                            <p><strong>{{ ucwords(str_replace('_', ' ', $label)) }}:</strong> {{ $value }}</p>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        <div class="rounded border bg-white p-4">
            <h2 class="mb-3 font-semibold">Aksi</h2>
            <div class="space-y-2">
                <a href="{{ route('orders.edit', $order) }}" class="block rounded bg-amber-500 px-3 py-2 text-center text-sm text-white">Edit Order</a>
                <a href="{{ route('orders.nota', $order) }}" class="block rounded bg-slate-900 px-3 py-2 text-center text-sm text-white">Cetak Nota PDF</a>
                <form action="{{ route('orders.prompt.regenerate', $order) }}" method="POST">
                    @csrf
                    <button class="w-full rounded bg-slate-700 px-3 py-2 text-sm text-white">Generate Ulang Prompt</button>
                </form>
                <form action="{{ route('orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Hapus order ini? Tindakan tidak bisa dibatalkan.')">
                    @csrf
                    @method('DELETE')
                    <button class="w-full rounded bg-red-600 px-3 py-2 text-sm text-white">Hapus Order</button>
                </form>
            </div>
        </div>
    </div>

    <div class="mt-6 rounded border bg-white p-4">
        <h2 class="mb-1 font-semibold">Prompt Vibe Coding (Teknis)</h2>
        <p class="mb-2 text-xs text-slate-500">Prompt ini tidak memuat identitas klien dan tidak memuat data harga transaksi.</p>
        <textarea rows="16" class="w-full rounded border bg-slate-50 p-3 text-sm" readonly>{{ $order->prompt?->content }}</textarea>
    </div>
</x-layouts.app>
