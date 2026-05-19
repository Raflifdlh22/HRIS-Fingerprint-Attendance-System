<?php

namespace App\Filament\Admin\Resources\ShiftTypes;

use App\Filament\Admin\Resources\ShiftTypes\Pages\CreateShiftType;
use App\Filament\Admin\Resources\ShiftTypes\Pages\EditShiftType;
use App\Filament\Admin\Resources\ShiftTypes\Pages\ListShiftTypes;
use App\Filament\Admin\Resources\ShiftTypes\Pages\ViewShiftType;
use App\Filament\Admin\Resources\ShiftTypes\Schemas\ShiftTypeForm;
use App\Filament\Admin\Resources\ShiftTypes\Schemas\ShiftTypeInfolist;
use App\Filament\Admin\Resources\ShiftTypes\Tables\ShiftTypesTable;
use App\Models\ShiftType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ShiftTypeResource extends Resource
{

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $model = ShiftType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return ShiftTypeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ShiftTypeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ShiftTypesTable::configure($table);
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
            'index' => ListShiftTypes::route('/'),
            'create' => CreateShiftType::route('/create'),
            'view' => ViewShiftType::route('/{record}'),
            'edit' => EditShiftType::route('/{record}/edit'),
        ];
    }
}
