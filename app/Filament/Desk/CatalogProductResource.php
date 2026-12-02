<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CatalogProductResource\Pages;
use App\Models\CatalogProduct;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CatalogProductResource extends Resource
{
    protected static ?string $model = CatalogProduct::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationLabel = 'Catalog';

    protected static ?string $modelLabel = 'Product Catalog';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('name')->label('Product')->required()->maxLength(180),
                Forms\Components\TextInput::make('price')->label('Price')->numeric(),
                Forms\Components\TextInput::make('unit')->label('Unit')->required()->maxLength(180),
                Forms\Components\Toggle::make('for_sale')->label('For sale'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Product')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('price')->label('Price')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('unit')->label('Unit')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('for_sale')->label('For sale')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
