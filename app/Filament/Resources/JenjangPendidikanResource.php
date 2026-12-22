<?php
namespace App\Filament\Resources;

use App\Filament\Resources\JenjangPendidikanResource\Pages;
use App\Models\JenjangPendidikan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class JenjangPendidikanResource extends Resource {
    protected static ?string $model = JenjangPendidikan::class;

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationGroup = 'Master Data';

    protected static ?string $navigationLabel = 'Jenjang Pendidikan';

    public static function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_jenjang_pendidikan')
                    ->label('Nama Jenjang Pendidikan')
                    ->columnSpan(2)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_jenjang_pendidikan')
                    ->label('Nama Jenjang Pendidikan')
                    ->searchable()
                    ->sortable(),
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

    public static function getRelations(): array {
        return [
            //
        ];
    }

    public static function getPages(): array {
        return [
            'index'  => Pages\ListJenjangPendidikans::route('/'),
            'create' => Pages\CreateJenjangPendidikan::route('/create'),
            'edit'   => Pages\EditJenjangPendidikan::route('/{record}/edit'),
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
