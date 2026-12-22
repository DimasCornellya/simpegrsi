<?php
namespace App\Filament\Resources\PegawaiResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class RiwayatPendidikanRelationManager extends RelationManager {
    protected static string $relationship = 'riwayat_pendidikan';

    public function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\Select::make('jenjang')
                    ->label('Jenjang')
                    ->options([
                        'SD'            => 'SD',
                        'SLTP'          => 'SLTP',
                        'SLTA'          => 'SLTA',
                        'D1'            => 'D1',
                        'D2'            => 'D2',
                        'D3'            => 'D3',
                        'D4'            => 'D4',
                        'S1'            => 'S1',
                        'S2'            => 'S2',
                        'S3'            => 'S3',
                        'Profesi'       => 'Profesi',
                        'Spesialis'     => 'Spesialis',
                        'Sub Spesialis' => 'Sub Spesialis',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('jurusan')
                    ->label('Jurusan')
                    ->placeholder('Jurusan')
                    ->required(),
                Forms\Components\TextInput::make('lembaga')
                    ->label('Lembaga Pendidikan')
                    ->placeholder('Lembaga Pendidikan')
                    ->required(),
                Forms\Components\TextInput::make('tahun_lulus')
                    ->label('Tahun Lulus')
                    ->placeholder('Tahun Lulus')
                    ->numeric()
                    ->minValue(1900)
                    ->maxValue(date('Y'))
                    ->required(),
            ])->columns(1);
    }

    public function table(Table $table): Table {
        return $table
            ->recordTitleAttribute('no_induk')
            ->columns([
                Tables\Columns\TextColumn::make('jenjang')
                    ->label('Jenjang')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('jurusan')
                    ->label('Jurusan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('lembaga')
                    ->label('Lembaga Pendidikan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tahun_lulus')
                    ->label('Tahun Lulus')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                ->label('Tambah Riwayat Pendidikan'),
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
}
