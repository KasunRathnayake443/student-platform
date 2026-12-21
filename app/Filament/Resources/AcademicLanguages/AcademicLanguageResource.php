<?php

namespace App\Filament\Resources\AcademicLanguages;

use App\Filament\Resources\AcademicLanguages\Pages\CreateAcademicLanguage;
use App\Filament\Resources\AcademicLanguages\Pages\EditAcademicLanguage;
use App\Filament\Resources\AcademicLanguages\Pages\ListAcademicLanguages;
use App\Filament\Resources\AcademicLanguages\Pages\ViewAcademicLanguage;
use App\Filament\Resources\AcademicLanguages\Schemas\AcademicLanguageForm;
use App\Filament\Resources\AcademicLanguages\Schemas\AcademicLanguageInfolist;
use App\Filament\Resources\AcademicLanguages\Tables\AcademicLanguagesTable;
use App\Models\AcademicLanguage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AcademicLanguageResource extends Resource
{
    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $model = AcademicLanguage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLanguage;

    protected static string|\UnitEnum|null $navigationGroup = 'Past Papers';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Languages';

    protected static ?string $modelLabel = 'Language';

    protected static ?string $pluralModelLabel = 'Languages';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AcademicLanguageForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AcademicLanguageInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicLanguagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAcademicLanguages::route('/'),
            'create' => CreateAcademicLanguage::route('/create'),
            'view' => ViewAcademicLanguage::route('/{record}'),
            'edit' => EditAcademicLanguage::route('/{record}/edit'),
        ];
    }
}
