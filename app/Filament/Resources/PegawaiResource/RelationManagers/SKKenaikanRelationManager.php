<?php

namespace App\Filament\Resources\PegawaiResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SKKenaikanRelationManager extends RelationManager
{
    protected static string $relationship = 'SK_Kenaikan';
    protected static ?string $title = 'SK Kenaikan';
    protected static ?string $modelLabel = 'SK Kenaikan';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_berkas')
                    ->label('Nama Berkas')
                    ->required()
                    ->maxLength(255),
                Forms\Components\DatePicker::make('tgl_kenaikan_berikutnya')
                    ->label('Tanggal Kenaikan Berikutnya')
                    ->required(),
                Forms\Components\FileUpload::make('file')
                    ->label('File')
                    ->required()
                    ->maxSize(1024)
                    ->acceptedFileTypes(['application/pdf'])
                    ->directory('sk_kenaikan'),
            ])->columns(1);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('sk_kenaikan')
            ->heading('SK Kenaikan')
            ->columns([
                Tables\Columns\TextColumn::make('nama_berkas')
                    ->label('Nama Berkas')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tgl_kenaikan_berikutnya')
                    ->label('Tanggal Kenaikan Berikutnya')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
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
