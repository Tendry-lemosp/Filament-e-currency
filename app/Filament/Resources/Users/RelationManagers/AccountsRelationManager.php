<?php

namespace App\Filament\Resources\Users\RelationManagers;

use App\Models\Account;
use App\Models\Devise;
use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AccountsRelationManager extends RelationManager
{
    protected static string $relationship = 'accounts';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('number')
                    ->label('Account Number')
                    ->default(fn() => Account::generateAccountNumber())
                    ->disabled()
                    ->dehydrated(),
                Select::make('devise_id')
                    ->label('Devise')
                    ->relationship('devise', 'code')
                    ->default(fn() => Devise::where('is_default', true)->value('id'))
                    ->searchable()
                    ->preload()
                    ->disabledOn('edit')
                    ->required(),
                TextInput::make('balance')
                    ->label('Balance')
                    ->default(0)
                    ->required()
                    ->numeric(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Account')
            ->columns([
                TextColumn::make('number')
                    ->searchable(),
                TextColumn::make('balance')
                    ->label('Pay')
                    ->searchable(false)
                    ->formatStateUsing(function ($state, $record) {
                        return $record->devise->symbol . ' ' . number_format($state, 0, ',', ' ');
                    }),
                TextColumn::make('created_at')
                    ->label('Creation date')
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
