<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Artikel')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Textarea::make('excerpt')
                    ->label('Ringkasan Artikel')
                    ->helperText('Ringkasan singkat yang ditampilkan pada daftar artikel.')
                    ->rows(3)
                    ->maxLength(500)
                    ->columnSpanFull(),

                RichEditor::make('content')
                    ->label('Isi Artikel')
                    ->required()
                    ->columnSpanFull(),

                FileUpload::make('image')
                    ->label('Gambar Artikel')
                    ->image()
                    ->disk('public')
                    ->directory('articles')
                    ->imageEditor()
                    ->maxSize(2048),

                Toggle::make('is_published')
                    ->label('Publikasikan Artikel')
                    ->default(false),

                DateTimePicker::make('published_at')
                    ->label('Tanggal Publikasi')
                    ->seconds(false),
            ]);
    }
}