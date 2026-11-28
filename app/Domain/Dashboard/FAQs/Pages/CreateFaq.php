<?php

namespace App\Domain\Dashboard\FAQs\Pages;

use Illuminate\Database\Eloquent\Model;
use App\Domain\Dashboard\FAQs\FaqResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFaq extends CreateRecord
{
    protected static string $resource = FaqResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $record = static::getModel()::create([
            'question' => $data['question'],
            'answer' => $data['answer'],
            'order' => $data['order'] ?? 0,
            'is_active' => $data['is_active'] ?? true,
        ]);

        return $record;
    }
}

