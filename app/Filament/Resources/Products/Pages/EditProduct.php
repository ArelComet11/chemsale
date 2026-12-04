<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('Arsipkan'),
            RestoreAction::make(),
            ForceDeleteAction::make()
                ->before(function (ForceDeleteAction $action, Product $record): void {
                    if ($record->orderItems()->exists() || $record->purchaseItems()->exists()) {
                        Notification::make()
                            ->danger()
                            ->title('Produk memiliki riwayat transaksi')
                            ->body('Produk tidak boleh dihapus permanen agar histori order/PO tetap utuh.')
                            ->send();
                        $action->cancel();
                    }
                }),
        ];
    }
}
