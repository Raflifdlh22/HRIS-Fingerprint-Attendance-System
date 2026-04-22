<?php

namespace App\Filament\Admin\Resources\ShiftTypes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class ShiftTypesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama Shift')->searchable(),
                TextColumn::make('start_time')->label('Jam Masuk')->formatStateUsing(fn($state) => date('H:i', strtotime($state))),
                TextColumn::make('end_time')->label('Jam Pulang')->formatStateUsing(fn($state) => date('H:i', strtotime($state))),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
