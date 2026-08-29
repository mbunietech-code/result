<?php

namespace App\Filament\School\Resources\AuditLogs\Pages;

use App\Filament\School\Resources\AuditLogs\AuditLogResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAuditLog extends CreateRecord
{
    protected static string $resource = AuditLogResource::class;
}
