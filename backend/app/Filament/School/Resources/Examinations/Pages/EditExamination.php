<?php

namespace App\Filament\School\Resources\Examinations\Pages;

use App\Filament\School\Resources\Examinations\ExaminationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditExamination extends EditRecord
{
    protected static string $resource = ExaminationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
