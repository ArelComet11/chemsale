<?php

namespace App\Filament\Resources\PurchaseOrders\Tables;

use App\Models\PurchaseOrder;
use App\Services\PurchaseOrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

class PurchaseOrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['supplier', 'user']))
            ->columns([
                TextColumn::make('nomor_po')
                    ->label('Nomor PO')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('supplier.nama_supplier')
                    ->label('Supplier')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('total')
                    ->label('Total')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'dipesan' => 'info',
                        'diterima' => 'success',
                        'dibatalkan' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                TextColumn::make('user.name')
                    ->label('Dibuat Oleh')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('tanggal', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status PO')
                    ->options([
                        'draft' => 'Draft',
                        'dipesan' => 'Dipesan',
                        'diterima' => 'Diterima',
                        'dibatalkan' => 'Dibatalkan',
                    ]),
                SelectFilter::make('supplier_id')
                    ->label('Supplier')
                    ->relationship('supplier', 'nama_supplier')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                ActionGroup::make([
                    Action::make('markDipesan')
                        ->label('Tandai Dipesan')
                        ->icon('heroicon-o-paper-airplane')
                        ->color('info')
                        ->visible(fn (PurchaseOrder $record): bool => $record->status === 'draft' && (auth()->user()?->can('update', $record) ?? false))
                        ->requiresConfirmation()
                        ->action(fn (PurchaseOrder $record) => self::transitionStatus($record, 'dipesan', 'Status PO diubah menjadi Dipesan.')),
                    Action::make('terimaBarang')
                        ->label('Terima Barang (Tambah Stok)')
                        ->icon('heroicon-o-check-badge')
                        ->color('success')
                        ->visible(fn (PurchaseOrder $record): bool => in_array($record->status, ['draft', 'dipesan'], true) && (auth()->user()?->can('update', $record) ?? false))
                        ->requiresConfirmation()
                        ->modalHeading('Konfirmasi Penerimaan Barang')
                        ->modalDescription('Stok produk akan otomatis bertambah sesuai item PO. Setelah diterima, PO tidak dapat diubah atau diterima ulang.')
                        ->action(fn (PurchaseOrder $record) => self::transitionStatus($record, 'diterima', 'Barang diterima dan stok produk telah diperbarui.')),
                    Action::make('batalkanPo')
                        ->label('Batalkan PO')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->visible(fn (PurchaseOrder $record): bool => in_array($record->status, ['draft', 'dipesan'], true) && (auth()->user()?->can('update', $record) ?? false))
                        ->requiresConfirmation()
                        ->action(fn (PurchaseOrder $record) => self::transitionStatus($record, 'dibatalkan', 'Purchase Order dibatalkan.')),
                    Action::make('cetakPdf')
                        ->label('Cetak PDF')
                        ->icon('heroicon-o-printer')
                        ->color('gray')
                        ->action(function (PurchaseOrder $record) {
                            $purchaseOrder = $record->load(['items.product', 'supplier', 'user']);
                            $pdf = Pdf::loadView('pdf.purchase-order', compact('purchaseOrder'));

                            return response()->streamDownload(
                                fn () => print ($pdf->output()),
                                "PO-{$purchaseOrder->id}.pdf"
                            );
                        }),
                    DeleteAction::make(),
                ]),
            ]);
    }

    public static function transitionStatus(PurchaseOrder $record, string $status, string $successTitle): void
    {
        try {
            app(PurchaseOrderService::class)->updateStatus($record, $status);
            Notification::make()->success()->title($successTitle)->send();
        } catch (ValidationException $e) {
            Notification::make()
                ->danger()
                ->title('Gagal memperbarui status PO')
                ->body(collect($e->errors())->flatten()->first() ?? $e->getMessage())
                ->send();
        }
    }
}
