<?php
namespace App\Filament\Resources;

use App\Filament\Resources\InsentifBulananResource\Pages;
use App\Models\InsentifBulanan;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Card;
use Filament\Tables\Table;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use App\Filament\Resources\InsentifBulananResource\Api\Transformers\InsentifBulananTransformer;

class InsentifBulananResource extends Resource implements HasShieldPermissions
{
    protected static ?string $model = InsentifBulanan::class;

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationGroup = 'Insentif';

    protected static ?string $navigationLabel = 'Insentif Bulanan';

    public static function form(Form $form): Form {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\Select::make('no_induk')
                            ->relationship('pegawai', 'nama_lengkap')
                            ->searchable()
                            ->required()
                        // Nonaktifkan saat edit untuk menjaga integritas data
                            ->disabledOn('edit'),

                        Forms\Components\DatePicker::make('periode')
                            ->required()
                            // Nonaktifkan saat edit
                            ->disabledOn('edit'),

                        Forms\Components\TextInput::make('jumlah_insentif_bruto')
                            ->label('Insentif Bruto')
                            ->required()
                            ->numeric()
                            ->prefix('Rp')
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $bruto = (float) $state ?: 0;
                                $potongan = (float) $get('total_potongan_insentif') ?: 0;
                                $netto = $bruto - $potongan;
                                $set('jumlah_insentif_netto', $netto);
                            }),

                        Forms\Components\TextInput::make('total_potongan_insentif')
                            ->label('Total Potongan')
                            ->numeric()
                            ->prefix('Rp')
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $potongan = (float) $state ?: 0;
                                $bruto = (float) $get('jumlah_insentif_bruto') ?: 0;
                                $netto = $bruto - $potongan;
                                $set('jumlah_insentif_netto', $netto);
                            }),

                        Forms\Components\TextInput::make('jumlah_insentif_netto')
                            ->label('Insentif Netto')
                            ->numeric()
                            ->prefix('Rp'),

                        Forms\Components\Select::make('status')
                            ->options([
                                'Draft' => 'Draft',
                                'Final' => 'Final',
                            ])
                            ->required()
                            ->disabled(),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('periode')
                    ->date('F Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('jumlah_insentif_bruto')
                    ->label('Insentif Bruto')
                    ->numeric(0, ',', '.')->sortable(),
                Tables\Columns\TextColumn::make('total_potongan_insentif')
                    ->label('Potongan')
                    ->numeric(0, ',', '.')
                    ->sortable(),
                Tables\Columns\TextColumn::make('jumlah_insentif_netto')
                    ->label('Insentif Netto')
                    ->numeric(0, ',', '.')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Draft'                           => 'warning',
                        'Final'                           => 'success',
                    }),
            ])
            ->filters([
                //filter by pegawai
                Tables\Filters\SelectFilter::make('pegawai.no_induk')
                    ->relationship('pegawai', 'nama_lengkap')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->multiple()
                    ->preload(),
            ])
            ->actions([
                Action::make('lihatDetail')
                    ->label('Lihat Detail')
                    ->icon('heroicon-o-eye')
                    ->color('secondary')
                    ->modalHeading('Detail Insentif Pegawai')
                    ->modalContent(fn($record) => view('filament.modals.detail-insentif', ['insentif' => $record]))
                    ->modalSubmitAction(false),
    
                Action::make('cetakSlipInsentif')
                    ->label('Cetak Slip')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->url(fn($record) => route('slip-insentif.cetak', $record->id))
                    ->openUrlInNewTab()
                    ->visible(fn($record) => $record->status === 'Final'),

                Tables\Actions\EditAction::make(),
                    // Tables\Actions\DeleteAction::make(),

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
            'index'  => Pages\ListInsentifBulanans::route('/'),
            'create' => Pages\CreateInsentifBulanan::route('/create'),
            'edit'   => Pages\EditInsentifBulanan::route('/{record}/edit'),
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

    public static function getApiTransformer()
    {
        return InsentifBulananTransformer::class;
    }
}
