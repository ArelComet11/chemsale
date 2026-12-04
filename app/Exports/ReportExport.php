<?php

namespace App\Exports;

use App\Models\Order;
use App\Support\Brand;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithProperties;
use Maatwebsite\Excel\Concerns\WithTitle;

class ReportExport implements FromQuery, WithHeadings, WithMapping, WithProperties, WithTitle
{
    /** Metadata file Excel (Properties) dengan identitas MOLECORA. */
    public function properties(): array
    {
        return [
            'creator' => Brand::NAME,
            'lastModifiedBy' => Brand::NAME,
            'company' => Brand::NAME,
            'title' => 'Laporan Penjualan — '.Brand::NAME,
            'description' => Brand::NAME.' | '.Brand::TAGLINE,
        ];
    }

    public function title(): string
    {
        return 'Laporan Penjualan';
    }

    public function __construct(protected array $filters = []) {}

    public function query(): Builder
    {
        return Order::query()
            ->with(['customer', 'items.product', 'latestPayment'])
            ->when(! empty($this->filters['tanggal']), fn (Builder $q) => $q->whereDate('tanggal', $this->filters['tanggal']))
            ->when(! empty($this->filters['dari_tanggal']), fn (Builder $q) => $q->whereDate('tanggal', '>=', $this->filters['dari_tanggal']))
            ->when(! empty($this->filters['sampai_tanggal']), fn (Builder $q) => $q->whereDate('tanggal', '<=', $this->filters['sampai_tanggal']))
            ->when(! empty($this->filters['bulan']), fn (Builder $q) => $q->whereMonth('tanggal', $this->filters['bulan']))
            ->when(! empty($this->filters['tahun']), fn (Builder $q) => $q->whereYear('tanggal', $this->filters['tahun']))
            ->when(! empty($this->filters['customer_id']), fn (Builder $q) => $q->where('customer_id', $this->filters['customer_id']))
            ->when(! empty($this->filters['status']), fn (Builder $q) => $q->where('status', $this->filters['status']))
            ->latest('tanggal');
    }

    public function headings(): array
    {
        return [
            'Invoice',
            'Tanggal',
            'Customer',
            'Produk',
            'Subtotal',
            'Ongkir',
            'Total',
            'Metode Bayar',
            'Status Pembayaran',
            'Status Pesanan',
        ];
    }

    public function map($order): array
    {
        return [
            $order->invoice,
            $order->tanggal?->format('d/m/Y H:i') ?? '-',
            $order->customer?->nama ?? '-',
            $order->items->map(fn ($item) => "{$item->product?->nama_produk} ({$item->qty})")->implode(', '),
            (float) $order->subtotal,
            (float) $order->ongkir,
            (float) $order->total,
            $order->latestPayment?->payment_type ?? '-',
            $order->latestPayment?->status ?? '-',
            ucfirst($order->status),
        ];
    }
}
