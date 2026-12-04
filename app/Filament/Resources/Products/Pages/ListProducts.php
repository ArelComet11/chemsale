<?php

namespace App\Filament\Resources\Products\Pages;

use App\Exports\ProductsExport;
use App\Filament\Resources\Products\ProductResource;
use App\Imports\ProductsImport;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportPdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action(function () {
                    $products = Product::with('category')->latest()->get();
                    $pdf = Pdf::loadView('pdf.products', compact('products'));

                    return response()->streamDownload(
                        fn () => print ($pdf->output()),
                        'daftar-produk-'.now()->format('Ymd-His').'.pdf'
                    );
                }),
            Action::make('exportExcel')
                ->label('Export Excel')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action(fn () => Excel::download(
                    new ProductsExport,
                    'daftar-produk-'.now()->format('Ymd-His').'.xlsx'
                )),
            Action::make('importExcel')
                ->label('Import Excel')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('info')
                ->visible(fn (): bool => auth()->user()?->can('create', Product::class) ?? false)
                ->schema([
                    FileUpload::make('file')
                        ->label('File Excel / CSV')
                        ->disk('local')
                        ->directory('imports')
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-excel',
                            'text/csv',
                        ])
                        ->helperText('Kolom: kode_produk, nama_produk, kategori, harga, stok, satuan, status')
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $path = $data['file'];

                    try {
                        Excel::import(new ProductsImport, $path, 'local');
                        Notification::make()
                            ->success()
                            ->title('Produk berhasil diimpor dari Excel.')
                            ->send();
                    } finally {
                        Storage::disk('local')->delete($path);
                    }
                }),
            CreateAction::make(),
        ];
    }
}
