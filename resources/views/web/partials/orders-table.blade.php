{{-- Tabel pesanan (desktop) + kartu (mobile) --}}
<div class="hidden md:block">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Invoice</th><th>Tanggal</th><th>Item</th><th>Total</th><th>Status</th><th class="text-right"><span class="sr-only">Aksi</span></th></tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td class="font-mono text-sm font-semibold text-heading">{{ $order->invoice }}</td>
                        <td class="text-ink-muted">{{ $order->tanggal?->translatedFormat('d M Y, H:i') }}</td>
                        <td class="text-ink-muted">{{ $order->items_count ?? $order->items()->count() }} produk</td>
                        <td class="font-semibold text-heading"><x-ui.price :value="$order->total" /></td>
                        <td><x-ui.status-badge :status="$order->status" /></td>
                        <td class="text-right">
                            <a href="{{ route('order.detail', $order->invoice) }}" class="btn btn-secondary btn-sm">
                                {{ $order->status === 'pending' ? 'Bayar' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<ul class="space-y-3 md:hidden">
    @foreach ($orders as $order)
        <li>
            <a href="{{ route('order.detail', $order->invoice) }}" class="card card-hover block p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-mono text-sm font-semibold text-heading">{{ $order->invoice }}</p>
                        <p class="mt-0.5 text-xs text-ink-muted">{{ $order->tanggal?->translatedFormat('d M Y, H:i') }}</p>
                    </div>
                    <x-ui.status-badge :status="$order->status" />
                </div>
                <div class="mt-3 flex items-center justify-between border-t border-line pt-3 text-sm">
                    <span class="text-ink-muted">{{ $order->items_count ?? $order->items()->count() }} produk</span>
                    <x-ui.price :value="$order->total" class="font-display font-bold text-heading" />
                </div>
            </a>
        </li>
    @endforeach
</ul>
