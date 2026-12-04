<?php

namespace App\Filament\Resources\PurchaseOrders\Pages;

use App\Filament\Resources\PurchaseOrders\PurchaseOrderResource;
use App\Filament\Resources\PurchaseOrders\Tables\PurchaseOrdersTable;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPurchaseOrder extends ViewRecord
{
    protected static string $resource = PurchaseOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            Action::make('markDipesan')
                ->label('Tandai Dipesan')
                ->icon('heroicon-o-paper-airplane')
                ->color('info')
                ->visible(fn (): bool => $this->record->status === 'draft' && (auth()->user()?->can('update', $this->record) ?? false))
                ->requiresConfirmation()
                ->action(fn () => PurchaseOrdersTable::transitionStatus($this->record, 'dipesan', 'Status PO diubah menjadi Dipesan.')),
            Action::make('terimaBarang')
                ->label('Terima Barang')
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->visible(fn (): bool => in_array($this->record->status, ['draft', 'dipesan'], true) && (auth()->user()?->can('update', $this->record) ?? false))
                ->requiresConfirmation()
                ->modalHeading('Konfirmasi Penerimaan Barang')
                ->modalDescription('Stok produk akan otomatis bertambah sesuai item PO dan tidak dapat diterima dua kali.')
                ->action(fn () => PurchaseOrdersTable::transitionStatus($this->record, 'diterima', 'Barang diterima dan stok produk telah diperbarui.')),
            Action::make('batalkanPo')
                ->label('Batalkan PO')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn (): bool => in_array($this->record->status, ['draft', 'dipesan'], true) && (auth()->user()?->can('update', $this->record) ?? false))
                ->requiresConfirmation()
                ->action(fn () => PurchaseOrdersTable::transitionStatus($this->record, 'dibatalkan', 'Purchase Order dibatalkan.')),
            Action::make('cetakPdf')
                ->label('Cetak PDF')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->action(function () {
                    $purchaseOrder = $this->record->load(['items.product', 'supplier', 'user']);
                    $pdf = Pdf::loadView('pdf.purchase-order', compact('purchaseOrder'));

                    return response()->streamDownload(
                        fn () => print ($pdf->output()),
                        "PO-{$purchaseOrder->id}.pdf"
                    );
                }),
        ];
    }
}
