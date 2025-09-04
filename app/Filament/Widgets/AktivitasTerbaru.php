<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use App\Models\Aktivitas;

class AktivitasTerbaru extends BaseWidget
{
    public function table(Table $table): Table
    {
        return $table
            ->query(Aktivitas::query()->orderBy('tanggal', 'desc'))
            ->columns([
                Tables\Columns\TextColumn::make('judul')
                    ->label('Nama')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Jenis Aktivitas')
                    ->sortable(),
            ]);
    }
}
