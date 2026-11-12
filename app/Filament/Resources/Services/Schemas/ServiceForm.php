<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Layanan')
                    ->required()
                    ->maxLength(255),

                TextInput::make('speed')
                    ->label('Kecepatan')
                    ->numeric()
                    ->suffix('Mbps')
                    ->required()
                    ->minValue(0),

                TextInput::make('price')
                    ->label('Harga per Bulan')
                    ->numeric()
                    ->prefix('Rp')
                    ->required()
                    ->minValue(0),

                Textarea::make('description')
                    ->label('Deskripsi Layanan')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),

                FileUpload::make('image')
                    ->label('Gambar Layanan')
                    ->image()
                    ->disk('public')
                    ->directory('services')
                    ->imageEditor()
                    ->maxSize(2048),

                Toggle::make('is_active')
                    ->label('Layanan Aktif')
                    ->default(true),
            ]);
    }
}
