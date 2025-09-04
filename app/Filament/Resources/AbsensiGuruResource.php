<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AbsensiGuruResource\Pages;
use App\Models\AbsensiGuru;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AbsensiGuruResource extends Resource
{
    protected static ?string $model = AbsensiGuru::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationGroup = 'Manajemen Akademik';

    protected static ?string $navigationLabel = 'Absensi Guru';

    protected static ?string $pluralModelLabel = 'Absensi Guru';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user && $user->guru_id) {
            // Teacher can only see their own attendance records
            $query->where('guru_id', $user->guru_id);
        }
        // Admin can see all records

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Absensi')
                    ->description('Lengkapi informasi absensi guru')
                    ->schema([
                        Forms\Components\Select::make('guru_id')
                            ->label('Guru')
                            ->relationship('guru', 'nama')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->rules([
                                function () {
                                    return function (string $attribute, $value, \Closure $fail) {
                                        $tanggal = request()->input('tanggal');
                                        $jadwalId = request()->input('jadwal_id');
                                        $recordId = request()->route('record')?->getKey();

                                        if ($tanggal && $jadwalId) {
                                            // Check for lesson-specific attendance
                                            $exists = \App\Models\AbsensiGuru::where('guru_id', $value)
                                                ->where('tanggal', $tanggal)
                                                ->where('jadwal_id', $jadwalId)
                                                ->when($recordId, fn($q) => $q->where('id', '!=', $recordId))
                                                ->exists();
                                        } else {
                                            // Check for daily attendance (no schedule)
                                            $exists = \App\Models\AbsensiGuru::where('guru_id', $value)
                                                ->where('tanggal', $tanggal)
                                                ->whereNull('jadwal_id')
                                                ->when($recordId, fn($q) => $q->where('id', '!=', $recordId))
                                                ->exists();
                                        }

                                        if ($exists) {
                                            $fail('Absensi untuk guru ini pada tanggal tersebut sudah ada.');
                                        }
                                    };
                                },
                            ]),

                        Forms\Components\Select::make('jadwal_id')
                            ->label('Jadwal Pelajaran (Opsional)')
                            ->relationship('jadwal', 'id', function ($query) {
                                $query->with(['mapel', 'kelas', 'guru']);
                            })
                            ->getOptionLabelFromRecordUsing(fn ($record) =>
                                $record->mapel->nama_mapel . ' - ' .
                                $record->kelas->nama_kelas . ' - ' .
                                $record->guru->nama . ' (' .
                                $record->hari . ' ' . $record->jam_mulai . '-' . $record->jam_selesai . ')'
                            )
                            ->searchable()
                            ->preload()
                            ->helperText('Opsional: Kosongkan untuk absensi harian, atau pilih jadwal untuk absensi per pelajaran'),

                        Forms\Components\DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->required()
                            ->default(now()),

                        Forms\Components\TimePicker::make('jam_masuk')
                            ->label('Jam Masuk')
                            ->seconds(false),

                        Forms\Components\TimePicker::make('jam_keluar')
                            ->label('Jam Keluar')
                            ->seconds(false),

                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'hadir' => 'Hadir',
                                'sakit' => 'Sakit',
                                'izin' => 'Izin',
                                'alpha' => 'Alpha',
                                'cuti' => 'Cuti',
                                'tugas_luar' => 'Tugas Luar',
                            ])
                            ->default('hadir')
                            ->required(),

                        Forms\Components\Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->maxLength(500)
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('guru.nama')
                    ->label('Guru')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('jadwal.mapel.nama_mapel')
                    ->label('Mata Pelajaran')
                    ->searchable()
                    ->sortable()
                    ->placeholder('-')
                    ->formatStateUsing(function ($state, $record) {
                        if ($record->jadwal_id == 0) {
                            return 'Absensi Harian';
                        }
                        return $state ?? '-';
                    }),

                Tables\Columns\TextColumn::make('jadwal.kelas.nama_kelas')
                    ->label('Kelas')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->placeholder('-')
                    ->formatStateUsing(function ($state, $record) {
                        if ($record->jadwal_id == 0) {
                            return 'Harian';
                        }
                        return $state ?? '-';
                    }),

                Tables\Columns\TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('jam_masuk')
                    ->label('Jam Masuk')
                    ->time('H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('jam_keluar')
                    ->label('Jam Keluar')
                    ->time('H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'hadir' => 'success',
                        'sakit' => 'warning',
                        'izin' => 'info',
                        'alpha' => 'danger',
                        'cuti' => 'gray',
                        'tugas_luar' => 'primary',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'hadir' => 'Hadir',
                        'sakit' => 'Sakit',
                        'izin' => 'Izin',
                        'alpha' => 'Alpha',
                        'cuti' => 'Cuti',
                        'tugas_luar' => 'Tugas Luar',
                    }),

                Tables\Columns\TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(30)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 30) {
                            return null;
                        }
                        return $state;
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('guru')
                    ->label('Guru')
                    ->relationship('guru', 'nama'),

                Tables\Filters\SelectFilter::make('jadwal')
                    ->label('Jadwal')
                    ->options(function () {
                        $options = [];
                        // Add daily attendance option
                        $options['0'] = 'Absensi Harian';

                        // Add regular schedule options
                        $jadwals = \App\Models\Jadwal::with(['mapel', 'kelas'])->get();
                        foreach ($jadwals as $jadwal) {
                            $options[$jadwal->id] = "{$jadwal->mapel->nama_mapel} - {$jadwal->kelas->nama_kelas}";
                        }
                        return $options;
                    })
                    ->query(function ($query, $data) {
                        if ($data['value'] === '0') {
                            return $query->where('jadwal_id', 0);
                        } elseif ($data['value']) {
                            return $query->where('jadwal_id', $data['value']);
                        }
                        return $query;
                    }),

                Tables\Filters\SelectFilter::make('tipe_absensi')
                    ->label('Tipe Absensi')
                    ->options([
                        'harian' => 'Absensi Harian',
                        'per_pelajaran' => 'Absensi Per Pelajaran',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $tipe = $data['value'] ?? null;
                        if ($tipe === 'harian') {
                            return $query->where('jadwal_id', 0);
                        } elseif ($tipe === 'per_pelajaran') {
                            return $query->where('jadwal_id', '!=', 0)->whereNotNull('jadwal_id');
                        }
                        return $query;
                    }),

                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'hadir' => 'Hadir',
                        'sakit' => 'Sakit',
                        'izin' => 'Izin',
                        'alpha' => 'Alpha',
                        'cuti' => 'Cuti',
                        'tugas_luar' => 'Tugas Luar',
                    ]),

                Tables\Filters\Filter::make('tanggal')
                    ->form([
                        Forms\Components\DatePicker::make('tanggal_dari')
                            ->label('Tanggal Dari'),
                        Forms\Components\DatePicker::make('tanggal_sampai')
                            ->label('Tanggal Sampai'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['tanggal_dari'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '>=', $date),
                            )
                            ->when(
                                $data['tanggal_sampai'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '<=', $date),
                            );
                    }),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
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
            ->defaultSort('tanggal', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAbsensiGurus::route('/'),
            'create' => Pages\CreateAbsensiGuru::route('/create'),
            'edit' => Pages\EditAbsensiGuru::route('/{record}/edit'),
        ];
    }
}
