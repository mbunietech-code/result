<?php

namespace App\Filament\Admin\Resources\SchoolSubscriptions;

use App\Filament\Admin\Resources\SchoolSubscriptions\Pages\CreateSchoolSubscription;
use App\Filament\Admin\Resources\SchoolSubscriptions\Pages\EditSchoolSubscription;
use App\Filament\Admin\Resources\SchoolSubscriptions\Pages\ListSchoolSubscriptions;
use App\Filament\Admin\Resources\SchoolSubscriptions\Schemas\SchoolSubscriptionForm;
use App\Filament\Admin\Resources\SchoolSubscriptions\Tables\SchoolSubscriptionsTable;
use App\Models\SchoolSubscription;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SchoolSubscriptionResource extends Resource
{
    protected static ?string $model = SchoolSubscription::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return SchoolSubscriptionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SchoolSubscriptionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSchoolSubscriptions::route('/'),
            'create' => CreateSchoolSubscription::route('/create'),
            'edit' => EditSchoolSubscription::route('/{record}/edit'),
        ];
    }
}
