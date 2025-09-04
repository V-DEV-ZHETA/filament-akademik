<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JadwalResource\Pages;
use App\Filament\Resources\JadwalResource\RelationManagers;
use App\Models\Jadwal;
use App\Models\Siswa;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class JadwalResource extends Resource
{
    protected static ?string $model = Jadwal::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationGroup = 'Manajemen Akademik';

    protected static ?string $navigationLabel = 'Jadwal Pelajaran';

    protected static ?string $pluralModelLabel = 'Jadwal Pelajaran';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user && $user->guru_id) {
            // Teacher can only see their own schedules
            $query->where('guru_id', $user->guru_id);
        } elseif ($user && $user->siswa_id) {
            // Student can only see schedules for their class
            $siswa = Siswa::find($user->siswa_id);
            if ($siswa && $siswa->kelas_id) {
                $query->where('kelas_id', $siswa->kelas_id);
            } else {
                // If student has no class assigned, show no schedules
                $query->whereRaw('1 = 0'); // This will return no results
            }
        }
        // Admin can see all records

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Dasar')
                    ->description('Data utama jadwal pelajaran')
                    ->schema([
                        Forms\Components\Select::make('mapel_id')
                            ->label('Mata Pelajaran')
                            ->relationship('mapel', 'nama_mapel')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(2),
                        
                        Forms\Components\Select::make('guru_id')
                            ->label('Guru Pengampu')
                            ->relationship('guru', 'nama')
                            ->searchable()
                            ->preload()
                            ->required(),
                        
                        Forms\Components\Select::make('kelas_id')
                            ->label('Kelas')
                            ->relationship('kelas', 'nama_kelas')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ])
                    ->columns(3),
                
                Forms\Components\Section::make('Waktu dan Tempat')
                    ->description('Jadwal waktu dan lokasi pelajaran')
                    ->schema([
                        Forms\Components\Select::make('hari')
                            ->label('Hari')
                            ->options([
                                'Senin' => 'Senin',
                                'Selasa' => 'Selasa',
                                'Rabu' => 'Rabu',
                                'Kamis' => 'Kamis',
                                'Jumat' => 'Jumat',
                                'Sabtu' => 'Sabtu',
                            ])
                            ->required()
                            ->columnSpan(1),
                        
                        Forms\Components\TimePicker::make('jam_mulai')
                            ->label('Jam Mulai')
                            ->required()
                            ->seconds(false)
                            ->columnSpan(1),
                        
                        Forms\Components\TimePicker::make('jam_selesai')
                            ->label('Jam Selesai')
                            ->required()
                            ->seconds(false)
                            ->columnSpan(1),
                        
                        Forms\Components\TextInput::make('ruangan')
                            ->label('Ruangan')
                            ->maxLength(50)
                            ->placeholder('Contoh: R. 101, Lab Komputer')
                            ->columnSpan(2),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('mapel.nama_mapel')
                    ->label('Mata Pelajaran')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('hari')
                    ->label('Hari')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Senin' => 'primary',
                        'Selasa' => 'success',
                        'Rabu' => 'warning',
                        'Kamis' => 'danger',
                        'Jumat' => 'info',
                        'Sabtu' => 'gray',
                    }),
                
                Tables\Columns\TextColumn::make('jam_mulai')
                    ->label('Jam')
                    ->formatStateUsing(fn ($record) => 
                        $record->jam_mulai . ' - ' . $record->jam_selesai
                    )
                    ->sortable(['jam_mulai']),
                
                Tables\Columns\TextColumn::make('kelas.nama_kelas')
                    ->label('Kelas')
                    ->searchable()
                    ->sortable()
                    ->badge(),
                
                Tables\Columns\TextColumn::make('guru.nama')
                    ->label('Guru')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('ruangan')
                    ->label('Ruangan')
                    ->searchable()
                    ->placeholder('-'),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('hari')
                    ->label('Hari')
                    ->options([
                        'Senin' => 'Senin',
                        'Selasa' => 'Selasa',
                        'Rabu' => 'Rabu',
                        'Kamis' => 'Kamis',
                        'Jumat' => 'Jumat',
                        'Sabtu' => 'Sabtu',
                    ]),
                
                Tables\Filters\SelectFilter::make('kelas')
                    ->label('Kelas')
                    ->relationship('kelas', 'nama_kelas'),
                
                Tables\Filters\SelectFilter::make('guru')
                    ->label('Guru')
                    ->relationship('guru', 'nama'),
                
                Tables\Filters\SelectFilter::make('mapel')
                    ->label('Mata Pelajaran')
                    ->relationship('mapel', 'nama_mapel'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->color('primary'),
                Tables\Actions\DeleteAction::make()
                    ->color('danger'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('hari', 'asc')
            ->defaultSort('jam_mulai', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\AbsensisRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJadwals::route('/'),
            'create' => Pages\CreateJadwal::route('/create'),
            'edit' => Pages\EditJadwal::route('/{record}/edit'),
        ];
    }
}
