<?php

namespace App\Filament\Resources\Subscriptions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SubscriptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Email')
                    ->relationship('user', 'email')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('service_id')
                    ->label('Layanan')
                    ->relationship('service', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('customer_name')
                    ->label('Nama Pelanggan')
                    ->required()
                    ->maxLength(255),

                TextInput::make('phone')
                    ->label('Nomor Telepon')
                    ->tel()
                    ->required()
                    ->maxLength(20)
                    ->minLength(8)
                    ->rule('regex:/^[0-9]+$/')
                    ->validationMessages([
                        'regex' => 'Nomor telepon hanya boleh berisi angka.',
                    ]),

                Textarea::make('installation_address')
                    ->label('Alamat Pemasangan')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),

                Textarea::make('notes')
                    ->label('Catatan Tambahan')
                    ->rows(3)
                    ->columnSpanFull(),

                Select::make('status')
                    ->label('Status Pengajuan')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->default('pending')
                    ->required(),
            ]);
    }
}
