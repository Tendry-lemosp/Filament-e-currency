<?php

namespace App\Filament\Resources\Devises\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ExchangeRatesRelationManager extends RelationManager
{
    protected static string $relationship = 'exchangeRates';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('rate')
                    ->numeric()
                    ->required(),
                
                DatePicker::make('effective_date')
                ->default(now())
                ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->modifyQueryUsing(fn (Builder $query) =>
                $query->orderBy('created_at', 'desc')
            )
            ->columns([
                TextColumn::make('devise.name')
                    ->searchable(),
                TextColumn::make('rate')
                    ->formatStateUsing(function ($state, $record) {
                        return $record->devise->symbol . ' ' . number_format($state, 0, ',', ' ');
                    }),
                TextColumn::make('effective_date')
                    ->label('Effective date')
                    ->date('d/m/Y')
                    ->sortable()
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
                AssociateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DissociateAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
