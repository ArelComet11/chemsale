<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use App\Services\MidtransService;
use App\Services\OrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['customer', 'shipping', 'latestPayment']))
            ->columns([
                TextColumn::make('invoice')
                    ->label('Invoice')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('customer.nama')
                    ->label('Customer')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('total')
                    ->label('Total')
                    ->money('IDR', decimalPlaces: 0)
                    ->sortable(),
                TextColumn::make('latestPayment.status')
                    ->label('Pembayaran')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'settlement', 'capture' => 'success',
                        'pending' => 'warning',
                        'deny', 'cancel', 'expire', 'failure' => 'danger',
                        default => 'gray',
                    })
                    ->placeholder('-'),
                TextColumn::make('status')
                    ->label('Status Pesanan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'paid' => 'info',
                        'packing' => 'warning',
                        'dikirim' => 'primary',
                        'selesai' => 'success',
                        'dibatalkan' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                TextColumn::make('shipping.resi')
                    ->label('Resi')
                    ->placeholder('-')
                    ->toggleable(),
            ])
            ->defaultSort('tanggal', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Pesanan')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'packing' => 'Packing',
                        'dikirim' => 'Dikirim',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ]),
                SelectFilter::make('payment_status')
                    ->label('Status Pembayaran')
                    ->options([
                        'pending' => 'Pending',
                        'settlement' => 'Settlement',
                        'capture' => 'Capture',
                        'expire' => 'Expire',
                        'cancel' => 'Cancel',
                        'deny' => 'Deny',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (empty($data['value'])) {
                            return $query;
                        }

                        return $query->whereHas('latestPayment', fn (Builder $p) => $p->where('status', $data['value']));
                    }),
                Filter::make('rentang_tanggal')
                    ->label('Rentang Tanggal')
                    ->schema([
                        DatePicker::make('dari_tanggal')->label('Dari Tanggal'),
                        DatePicker::make('sampai_tanggal')->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['dari_tanggal'] ?? null, fn (Builder $q, $date) => $q->whereDate('tanggal', '>=', $date))
                            ->when($data['sampai_tanggal'] ?? null, fn (Builder $q, $date) => $q->whereDate('tanggal', '<=', $date));
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                ActionGroup::make([
                    self::makeUpdateStatusAction(),
                    self::makeSyncMidtransAction(),
                    self::makePrintInvoiceAction(),
                ]),
            ]);
    }

    public static function makeUpdateStatusAction(): Action
    {
        return Action::make('ubahStatus')
            ->label('Proses Status')
            ->icon('heroicon-o-arrow-path')
            ->color('primary')
            ->visible(function (Order $record): bool {
                $allowed = OrderService::ALLOWED_ADMIN_TRANSITIONS[$record->status] ?? [];

                return $allowed !== [] && (auth()->user()?->can('update', $record) ?? false);
            })
            ->schema(function (Order $record): array {
                $allowed = OrderService::ALLOWED_ADMIN_TRANSITIONS[$record->status] ?? [];
                $options = collect($allowed)->mapWithKeys(fn (string $s): array => [$s => ucfirst($s)])->all();

                return [
                    Select::make('status')
                        ->label('Status Baru')
                        ->options($options)
                        ->required()
                        ->live(),
                    TextInput::make('kurir')
                        ->label('Kurir')
                        ->default($record->shipping?->kurir)
                        ->visible(fn (Get $get): bool => $get('status') === Order::STATUS_DIKIRIM),
                    TextInput::make('resi')
                        ->label('Nomor Resi')
                        ->default($record->shipping?->resi)
                        ->visible(fn (Get $get): bool => $get('status') === Order::STATUS_DIKIRIM),
                ];
            })
            ->action(function (Order $record, array $data): void {
                try {
                    app(OrderService::class)->updateStatus($record, $data['status'], [
                        'kurir' => $data['kurir'] ?? null,
                        'resi' => $data['resi'] ?? null,
                    ]);

                    Notification::make()
                        ->success()
                        ->title('Status transaksi diperbarui menjadi '.ucfirst($data['status']).'.')
                        ->send();
                } catch (ValidationException $e) {
                    Notification::make()
                        ->danger()
                        ->title('Gagal mengubah status')
                        ->body(collect($e->errors())->flatten()->first() ?? $e->getMessage())
                        ->send();
                }
            });
    }

    public static function makeSyncMidtransAction(): Action
    {
        return Action::make('syncMidtrans')
            ->label('Cek Status Midtrans')
            ->icon('heroicon-o-arrow-path-rounded-square')
            ->color('info')
            ->visible(fn (Order $record): bool => $record->status === Order::STATUS_PENDING
                && $record->payments()->whereNotNull('midtrans_order_id')->exists()
                && (auth()->user()?->can('update', $record) ?? false))
            ->requiresConfirmation()
            ->action(function (Order $record): void {
                $updated = app(MidtransService::class)->syncStatus($record);

                Notification::make()
                    ->info()
                    ->title('Sinkronisasi Midtrans selesai')
                    ->body('Status pesanan saat ini: '.ucfirst($updated->status))
                    ->send();
            });
    }

    public static function makePrintInvoiceAction(): Action
    {
        return Action::make('cetakInvoice')
            ->label('Cetak Invoice PDF')
            ->icon('heroicon-o-printer')
            ->color('gray')
            ->action(function (Order $record) {
                $order = $record->load(['items.product', 'customer', 'shipping', 'latestPayment']);
                $pdf = Pdf::loadView('pdf.invoice', compact('order'));

                return response()->streamDownload(
                    fn () => print ($pdf->output()),
                    "Invoice-{$order->invoice}.pdf"
                );
            });
    }
}
