<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProdukResource\Pages;
use App\Models\Produk;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProdukResource extends Resource
{
    protected static ?string $model = Produk::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\FileUpload::make('thumb')
                    ->image()
                    ->directory('produks')
                    ->maxSize(2048)
                    ->required(),
                Forms\Components\Textarea::make('about')
                    ->required(),
                Forms\Components\TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('IDR'),
                Forms\Components\TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->prefix('PCS'),
                Forms\Components\Select::make('is_popular')
                    ->label('Is Popular')
                    ->options([
                        '1' => 'Yes',
                        '0' => 'No',
                    ]),
                Forms\Components\Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required(),
                Forms\Components\Select::make('brand_id')
                    ->relationship('brand', 'name')
                    ->required(),
                Forms\Components\Repeater::make('sizes')
                    ->relationship()
                    ->schema([
                        Forms\Components\TextInput::make('size')
                            ->required()
                    ]),
                Forms\Components\Repeater::make('photos')
                    ->relationship()
                    ->schema([
                        Forms\Components\FileUpload::make('photo')
                            ->image()
                            ->directory('photos')
                            ->maxSize(2048)
                            ->required(),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\ImageColumn::make('thumb')
                    ->label('Thumbnail')
                    ->disk('public')
                    ->height(50)
                    ->width(50),
                Tables\Columns\TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('sizes')
                    ->label('Ukuran')
                    ->formatStateUsing(fn($record) => $record->sizes     ->pluck('size')->join(', ')),
                Tables\Columns\TextColumn::make('photos')
                    ->label('Foto Produk')
                    ->formatStateUsing(fn($record) => $record->photos->count()),
                Tables\Columns\TextColumn::make('stock')
                    ->label('Stok')
                    ->sortable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->sortable(),
                Tables\Columns\TextColumn::make('brand.name')
                    ->label('Brand')
                    ->sortable(),
                Tables\Columns\BooleanColumn::make('is_popular')
                    ->label('Populer')
            ])
            ->filters([
                //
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProduks::route('/'),
            'create' => Pages\CreateProduk::route('/create'),
            'edit' => Pages\EditProduk::route('/{record}/edit'),
        ];
    }
}
