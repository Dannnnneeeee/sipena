<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GuruResource\Pages;
use App\Models\Guru;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GuruResource extends Resource
{
    protected static ?string $model = Guru::class;
    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $modelLabel = 'Guru';
    protected static ?string $pluralModelLabel = 'Guru';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Akun Login')->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nama')->required()->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->email()->required()->maxLength(255)
                    ->unique(table: 'users', column: 'email', ignorable: fn (?Guru $record) => $record?->user),
                Forms\Components\TextInput::make('password')
                    ->password()->revealable()
                    ->required(fn (string $operation) => $operation === 'create')
                    ->dehydrated(fn ($state) => filled($state))
                    ->helperText('Saat edit, kosongkan bila tidak ingin mengubah password.'),
            ])->columns(2),

            Forms\Components\Section::make('Data Guru')->schema([
                Forms\Components\TextInput::make('kode_guru')
                    ->label('Kode Guru')->required()
                    ->default(fn () => \App\Models\Guru::generateKode())
                    ->unique(table: 'gurus', column: 'kode_guru', ignoreRecord: true),
                Forms\Components\Select::make('mata_pelajaran')
                    ->label('Mata Pelajaran')->required()
                    ->options([
                        'Matematika' => 'Matematika',
                        'IPA' => 'IPA',
                        'Bahasa Indonesia' => 'Bahasa Indonesia',
                    ]),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode_guru')
                    ->label('Kode Guru')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('mata_pelajaran')
                    ->badge()->searchable()->sortable(),
                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')->searchable()->toggleable(),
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListGurus::route('/'),
            'create' => Pages\CreateGuru::route('/create'),
            'edit'   => Pages\EditGuru::route('/{record}/edit'),
        ];
    }
}