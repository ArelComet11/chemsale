<?php

namespace App\Filament\Pages;

use App\Exports\ProductsExport;
use App\Exports\ReportExport;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\PurchaseOrder;
use BackedEnum;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use UnitEnum;

class Reports extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBarSquare;

    protected static string|UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?string $navigationLabel = 'Laporan';

    protected static ?string $title = 'Laporan Administrasi';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.reports';

    public ?array $filters = [];

    public string $activeTab = 'penjualan';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null
            && $user->is_active
            && in_array($user->role, ['admin', 'staff'], true)
            && $user->checkPermissionTo('laporan.lihat', 'web');
    }

    public function mount(): void
    {
        $this->form->fill([
            'dari_tanggal' => now()->startOfMonth()->toDateString(),
            'sampai_tanggal' => now()->toDateString(),
            'customer_id' => null,
            'status' => null,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('filters')
            ->components([
                Section::make('Filter Periode & Data')
                    ->schema([
                        DatePicker::make('dari_tanggal')
                            ->label('Dari Tanggal')
                            ->live(),
                        DatePicker::make('sampai_tanggal')
                            ->label('Sampai Tanggal')
                            ->live(),
                        Select::make('customer_id')
                            ->label('Customer')
                            ->options(fn (): array => Customer::query()->orderBy('nama')->pluck('nama', 'id')->all())
                            ->searchable()
                            ->placeholder('Semua Customer')
                            ->live(),
                        Select::make('status')
                            ->label('Status Pesanan')
                            ->options([
                                'pending' => 'Pending',
                                'paid' => 'Paid',
                                'packing' => 'Packing',
                                'dikirim' => 'Dikirim',
                                'selesai' => 'Selesai',
                                'dibatalkan' => 'Dibatalkan',
                            ])
                            ->placeholder('Semua Status')
                            ->live(),
                    ])
                    ->columns(4),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportSalesPdf')
                ->label('Export PDF Penjualan')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action(function () {
                    $orders = $this->filteredOrdersQuery()->get();
                    $pdf = Pdf::loadView('pdf.sales-report', compact('orders'));

                    return response()->streamDownload(
                        fn () => print ($pdf->output()),
                        'laporan-penjualan-'.now()->format('Ymd-His').'.pdf'
                    );
                }),
            Action::make('exportSalesExcel')
                ->label('Export Excel Penjualan')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action(fn () => Excel::download(
                    new ReportExport($this->filters ?? []),
                    'laporan-penjualan-'.now()->format('Ymd-His').'.xlsx'
                )),
            Action::make('exportStockExcel')
                ->label('Export Excel Stok')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('info')
                ->action(fn () => Excel::download(
                    new ProductsExport,
                    'laporan-stok-produk-'.now()->format('Ymd-His').'.xlsx'
                )),
        ];
    }

    protected function filteredOrdersQuery(): Builder
    {
        $f = $this->filters ?? [];

        return Order::query()
            ->with(['customer', 'items.product', 'latestPayment'])
            ->when(! empty($f['dari_tanggal']), fn (Builder $q) => $q->whereDate('tanggal', '>=', $f['dari_tanggal']))
            ->when(! empty($f['sampai_tanggal']), fn (Builder $q) => $q->whereDate('tanggal', '<=', $f['sampai_tanggal']))
            ->when(! empty($f['customer_id']), fn (Builder $q) => $q->where('customer_id', $f['customer_id']))
            ->when(! empty($f['status']), fn (Builder $q) => $q->where('status', $f['status']))
            ->latest('tanggal');
    }

    public function getSummaryProperty(): array
    {
        $validStatuses = [Order::STATUS_PAID, Order::STATUS_PACKING, Order::STATUS_DIKIRIM, Order::STATUS_SELESAI];
        $f = $this->filters ?? [];

        $validOrders = $this->filteredOrdersQuery()->whereIn('status', $validStatuses);
        $totalOrders = $this->filteredOrdersQuery()->count();
        $totalPendapatan = (float) (clone $validOrders)->sum('total');
        $totalTransaksiValid = (clone $validOrders)->count();

        $totalPembelian = (float) PurchaseOrder::query()
            ->where('status', 'diterima')
            ->when(! empty($f['dari_tanggal']), fn (Builder $q) => $q->whereDate('tanggal', '>=', $f['dari_tanggal']))
            ->when(! empty($f['sampai_tanggal']), fn (Builder $q) => $q->whereDate('tanggal', '<=', $f['sampai_tanggal']))
            ->sum('total');

        $stokMenipis = Product::query()->where('stok', '<=', 10)->count();

        return [
            'total_orders' => $totalOrders,
            'total_transaksi_valid' => $totalTransaksiValid,
            'total_pendapatan' => $totalPendapatan,
            'total_pembelian' => $totalPembelian,
            'stok_menipis' => $stokMenipis,
        ];
    }

    public function getOrdersProperty(): Collection
    {
        return $this->filteredOrdersQuery()->limit(100)->get();
    }

    public function getPurchaseOrdersProperty(): Collection
    {
        $f = $this->filters ?? [];

        return PurchaseOrder::query()
            ->with(['supplier', 'user'])
            ->when(! empty($f['dari_tanggal']), fn (Builder $q) => $q->whereDate('tanggal', '>=', $f['dari_tanggal']))
            ->when(! empty($f['sampai_tanggal']), fn (Builder $q) => $q->whereDate('tanggal', '<=', $f['sampai_tanggal']))
            ->latest('tanggal')
            ->limit(100)
            ->get();
    }

    public function getStockProductsProperty(): Collection
    {
        return Product::query()
            ->with('category')
            ->orderBy('stok')
            ->get();
    }

    public function getTopProductsProperty(): Collection
    {
        $f = $this->filters ?? [];

        return OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->whereIn('orders.status', [Order::STATUS_PAID, Order::STATUS_PACKING, Order::STATUS_DIKIRIM, Order::STATUS_SELESAI])
            ->when(! empty($f['dari_tanggal']), fn ($q) => $q->whereDate('orders.tanggal', '>=', $f['dari_tanggal']))
            ->when(! empty($f['sampai_tanggal']), fn ($q) => $q->whereDate('orders.tanggal', '<=', $f['sampai_tanggal']))
            ->select(
                'products.kode_produk',
                'products.nama_produk',
                'products.satuan',
                DB::raw('SUM(order_items.qty) as total_qty'),
                DB::raw('SUM(order_items.subtotal) as total_omzet')
            )
            ->groupBy('products.id', 'products.kode_produk', 'products.nama_produk', 'products.satuan')
            ->orderByDesc('total_qty')
            ->limit(25)
            ->get();
    }
}
