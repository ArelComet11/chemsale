<x-filament-panels::page>
    <div class="space-y-6">
        {{ $this->form }}

        @php $summary = $this->summary; @endphp
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
            <x-filament::section>
                <div class="text-xs font-medium text-gray-500 dark:text-gray-400">Pendapatan Valid (Paid–Selesai)</div>
                <div class="mt-1 text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                    Rp {{ number_format($summary['total_pendapatan'], 0, ',', '.') }}
                </div>
                <div class="mt-1 text-xs text-gray-500">{{ $summary['total_transaksi_valid'] }} transaksi dibayar</div>
            </x-filament::section>

            <x-filament::section>
                <div class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Semua Order</div>
                <div class="mt-1 text-2xl font-bold text-gray-950 dark:text-white">
                    {{ $summary['total_orders'] }}
                </div>
                <div class="mt-1 text-xs text-gray-500">Sesuai filter periode</div>
            </x-filament::section>

            <x-filament::section>
                <div class="text-xs font-medium text-gray-500 dark:text-gray-400">Pembelian Barang (PO Diterima)</div>
                <div class="mt-1 text-2xl font-bold text-amber-600 dark:text-amber-400">
                    Rp {{ number_format($summary['total_pembelian'], 0, ',', '.') }}
                </div>
                <div class="mt-1 text-xs text-gray-500">Total nilai PO sah diterima</div>
            </x-filament::section>

            <x-filament::section>
                <div class="text-xs font-medium text-gray-500 dark:text-gray-400">Produk Stok Menipis (&le; 10)</div>
                <div class="mt-1 text-2xl font-bold text-rose-600 dark:text-rose-400">
                    {{ $summary['stok_menipis'] }}
                </div>
                <div class="mt-1 text-xs text-gray-500">Perlu perhatian restock</div>
            </x-filament::section>
        </div>

        <x-filament::tabs>
            <x-filament::tabs.item :active="$activeTab === 'penjualan'" wire:click="$set('activeTab', 'penjualan')">
                Penjualan &amp; Pendapatan
            </x-filament::tabs.item>
            <x-filament::tabs.item :active="$activeTab === 'pembelian'" wire:click="$set('activeTab', 'pembelian')">
                Pembelian (PO)
            </x-filament::tabs.item>
            <x-filament::tabs.item :active="$activeTab === 'stok'" wire:click="$set('activeTab', 'stok')">
                Laporan Stok
            </x-filament::tabs.item>
            <x-filament::tabs.item :active="$activeTab === 'terlaris'" wire:click="$set('activeTab', 'terlaris')">
                Produk Terlaris
            </x-filament::tabs.item>
        </x-filament::tabs>

        @if ($activeTab === 'penjualan')
            <x-filament::section heading="Laporan Penjualan & Pendapatan">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-gray-200 dark:border-white/10 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="py-2 pr-4">Invoice</th>
                                <th class="py-2 pr-4">Tanggal</th>
                                <th class="py-2 pr-4">Customer</th>
                                <th class="py-2 pr-4">Produk</th>
                                <th class="py-2 pr-4">Pembayaran</th>
                                <th class="py-2 pr-4">Status</th>
                                <th class="py-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                            @forelse ($this->orders as $order)
                                <tr>
                                    <td class="py-2.5 pr-4 font-semibold">{{ $order->invoice }}</td>
                                    <td class="py-2.5 pr-4">{{ $order->tanggal?->format('d/m/Y H:i') }}</td>
                                    <td class="py-2.5 pr-4">{{ $order->customer?->nama ?? '-' }}</td>
                                    <td class="py-2.5 pr-4">{{ $order->items->pluck('product.nama_produk')->implode(', ') }}</td>
                                    <td class="py-2.5 pr-4">{{ $order->latestPayment?->payment_type ?? '-' }} ({{ $order->latestPayment?->status ?? '-' }})</td>
                                    <td class="py-2.5 pr-4">{{ ucfirst($order->status) }}</td>
                                    <td class="py-2.5 text-right font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="py-6 text-center text-gray-500">Tidak ada data transaksi pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-filament::section>
        @elseif ($activeTab === 'pembelian')
            <x-filament::section heading="Laporan Pembelian Barang (Purchase Order)">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-gray-200 dark:border-white/10 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="py-2 pr-4">Nomor PO</th>
                                <th class="py-2 pr-4">Tanggal</th>
                                <th class="py-2 pr-4">Supplier</th>
                                <th class="py-2 pr-4">Dibuat Oleh</th>
                                <th class="py-2 pr-4">Status</th>
                                <th class="py-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                            @forelse ($this->purchaseOrders as $po)
                                <tr>
                                    <td class="py-2.5 pr-4 font-semibold">{{ $po->nomor_po }}</td>
                                    <td class="py-2.5 pr-4">{{ $po->tanggal?->format('d/m/Y') }}</td>
                                    <td class="py-2.5 pr-4">{{ $po->supplier?->nama_supplier ?? '-' }}</td>
                                    <td class="py-2.5 pr-4">{{ $po->user?->name ?? '-' }}</td>
                                    <td class="py-2.5 pr-4">{{ ucfirst($po->status) }}</td>
                                    <td class="py-2.5 text-right font-semibold">Rp {{ number_format($po->total, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-6 text-center text-gray-500">Tidak ada Purchase Order pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-filament::section>
        @elseif ($activeTab === 'stok')
            <x-filament::section heading="Laporan Stok Produk">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-gray-200 dark:border-white/10 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="py-2 pr-4">Kode</th>
                                <th class="py-2 pr-4">Produk</th>
                                <th class="py-2 pr-4">Kategori</th>
                                <th class="py-2 pr-4">Status</th>
                                <th class="py-2 text-right">Stok</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                            @forelse ($this->stockProducts as $product)
                                <tr>
                                    <td class="py-2.5 pr-4 font-mono text-xs">{{ $product->kode_produk }}</td>
                                    <td class="py-2.5 pr-4 font-semibold">{{ $product->nama_produk }}</td>
                                    <td class="py-2.5 pr-4">{{ $product->category?->nama_kategori ?? '-' }}</td>
                                    <td class="py-2.5 pr-4">{{ ucfirst($product->status) }}</td>
                                    <td class="py-2.5 text-right font-semibold {{ $product->stok <= 10 ? 'text-rose-600' : '' }}">
                                        {{ $product->stok }} {{ $product->satuan }}
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-6 text-center text-gray-500">Belum ada produk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-filament::section>
        @elseif ($activeTab === 'terlaris')
            <x-filament::section heading="Laporan Produk Terlaris (Transaksi Valid)">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-gray-200 dark:border-white/10 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="py-2 pr-4">Kode</th>
                                <th class="py-2 pr-4">Nama Produk</th>
                                <th class="py-2 pr-4 text-right">Qty Terjual</th>
                                <th class="py-2 text-right">Total Omzet</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                            @forelse ($this->topProducts as $item)
                                <tr>
                                    <td class="py-2.5 pr-4 font-mono text-xs">{{ $item->kode_produk }}</td>
                                    <td class="py-2.5 pr-4 font-semibold">{{ $item->nama_produk }}</td>
                                    <td class="py-2.5 pr-4 text-right">{{ $item->total_qty }} {{ $item->satuan }}</td>
                                    <td class="py-2.5 text-right font-semibold">Rp {{ number_format($item->total_omzet, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-6 text-center text-gray-500">Belum ada produk terjual pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>
