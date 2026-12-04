<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateArticle extends CreateRecord
{
    protected static string $resource = ArticleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        if (($data['status'] ?? null) === 'terbit' && empty($data['tanggal_terbit'])) {
            $data['tanggal_terbit'] = now();
        }

        return $data;
    }
}
