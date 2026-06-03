<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NilaiResource\Pages;
use App\Models\Guru;
use App\Models\Nilai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class NilaiResource extends Resource
{
    protected static ?string $model = Nilai::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'Penilaian';
    protected static ?string $modelLabel = 'Nilai';
    protected static ?string $pluralModelLabel = 'Nilai';

    public static function form(Form $form): Form
    {
        $user = Auth::user();
        $isGuru = $user->isGuru();

        return $form->schema([
            Forms\Components\Section::make('Data Nilai')->schema([
                Forms\Components\Select::make('siswa_id')
                    ->label('Siswa')
                    ->relationship('siswa', 'nis')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nis} — {$record->nama}")
                    ->searchable()->preload()->required(),

                Forms\Components\Select::make('guru_id')
                    ->label('Guru / Mata Pelajaran')
                    ->relationship('guru', 'kode_guru')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->mata_pelajaran} ({$record->nama})")
                    // Guru: terkunci ke dirinya sendiri. Admin: bebas memilih.
                    ->default($isGuru ? $user->guru?->id : null)
                    ->disabled($isGuru)
                    ->dehydrated()
                    ->required(),

                Forms\Components\TextInput::make('nilai_tugas')
                    ->label('Nilai Tugas')->numeric()
                    ->minValue(0)->maxValue(100)->required(),
                Forms\Components\TextInput::make('nilai_uts')
                    ->label('Nilai UTS')->numeric()
                    ->minValue(0)->maxValue(100)->required(),
                Forms\Components\TextInput::make('nilai_uas')
                    ->label('Nilai UAS')->numeric()
                    ->minValue(0)->maxValue(100)->required(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('siswa.nis')->label('NIS')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('siswa.user.name')->label('Nama Siswa')->searchable(),
                Tables\Columns\TextColumn::make('guru.mata_pelajaran')->label('Mapel')->badge()->sortable(),
                Tables\Columns\TextColumn::make('nilai_tugas')->label('Tugas')->sortable(),
                Tables\Columns\TextColumn::make('nilai_uts')->label('UTS')->sortable(),
                Tables\Columns\TextColumn::make('nilai_uas')->label('UAS')->sortable(),
                Tables\Columns\TextColumn::make('nilai_akhir')->label('Nilai Akhir')->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->color(fn (string $state) => $state === 'Lulus' ? 'success' : 'danger'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('guru')
                    ->relationship('guru', 'mata_pelajaran')
                    ->label('Mata Pelajaran'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('rapor')
                ->label('Rapor')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->action(fn (\App\Models\Nilai $record) => \App\Support\RaporService::unduh($record->siswa)),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    /** Scoping: guru hanya melihat nilai mapelnya sendiri. Admin melihat semua. */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = Auth::user();

        if ($user->isGuru()) {
            $query->where('guru_id', $user->guru?->id);
        }

        return $query;
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListNilais::route('/'),
            'create' => Pages\CreateNilai::route('/create'),
            'edit'   => Pages\EditNilai::route('/{record}/edit'),
        ];
    }
}