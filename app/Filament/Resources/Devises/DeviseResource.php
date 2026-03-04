<?php

namespace App\Filament\Resources\Devises;

use App\Filament\Resources\Devises\Pages\CreateDevise;
use App\Filament\Resources\Devises\Pages\EditDevise;
use App\Filament\Resources\Devises\Pages\ListDevises;
use App\Filament\Resources\Devises\Schemas\DeviseForm;
use App\Filament\Resources\Devises\Tables\DevisesTable;
use App\Models\Devise;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DeviseResource extends Resource
{
    protected static ?string $model = Devise::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::CurrencyBangladeshi;

    protected static ?string $recordTitleAttribute = 'Devise';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return DeviseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DevisesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ExchangeRatesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDevises::route('/'),
            'create' => CreateDevise::route('/create'),
            'edit' => EditDevise::route('/{record}/edit'),
        ];
    }
}
