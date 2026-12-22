<?php
namespace App\Filament\Resources;

use App\Filament\Resources\DokumenKepegawaianResource\Pages;
use App\Models\DokumenKepegawaian;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DokumenKepegawaianResource extends Resource implements HasShieldPermissions {
    protected static ?string $model = DokumenKepegawaian::class;

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationGroup = 'Master Data';

    protected static ?string $navigationLabel = 'Dokumen Kepegawaian';

    public static function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_dokumen')
                    ->label('Nama Dokumen')
                    ->required()
                    ->maxLength(255),
                Forms\Components\FileUpload::make('file_path')
                    ->label('File')
                    ->required()
                    ->maxSize(10240)
                    ->acceptedFileTypes(['application/pdf'])
                    ->directory('dokumen_kepegawaian')
                    ->downloadable()
                    ->preserveFilenames(),
            ])->columns(1);
    }

    public static function table(Table $table): Table {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_dokumen')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('download')
                    ->label('Download File')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function ($record) {
                        return response()->streamDownload(
                            function () use ($record) {
                                echo file_get_contents(storage_path('app/public/' . $record->file_path));
                            },
                            $record->nama_dokumen . '.pdf'
                        );
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array {
        return [
            //
        ];
    }

    public static function getPages(): array {
        return [
            'index'  => Pages\ListDokumenKepegawaians::route('/'),
            'create' => Pages\CreateDokumenKepegawaian::route('/create'),
            'edit'   => Pages\EditDokumenKepegawaian::route('/{record}/edit'),
        ];
    }

    public static function getPermissionPrefixes(): array {
        return [
            'view',
            'view_any',
            'create',
            'update',
            'delete',
            'delete_any',
        ];
    }
}
