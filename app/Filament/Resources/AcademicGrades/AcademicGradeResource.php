<?php

namespace App\Filament\Resources\AcademicGrades;

use App\Filament\Resources\AcademicGrades\Pages\CreateAcademicGrade;
use App\Filament\Resources\AcademicGrades\Pages\EditAcademicGrade;
use App\Filament\Resources\AcademicGrades\Pages\ListAcademicGrades;
use App\Filament\Resources\AcademicGrades\Pages\ViewAcademicGrade;
use App\Filament\Resources\AcademicGrades\RelationManagers\AcademicSubjectsRelationManager;
use App\Filament\Resources\AcademicGrades\Schemas\AcademicGradeForm;
use App\Filament\Resources\AcademicGrades\Schemas\AcademicGradeInfolist;
use App\Filament\Resources\AcademicGrades\Tables\AcademicGradesTable;
use App\Models\AcademicGrade;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AcademicGradeResource extends Resource
{
    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $model = AcademicGrade::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentArrowDown;

    protected static string|\UnitEnum|null $navigationGroup = 'Content Management';

    protected static ?int $navigationSort = 20;

    protected static ?string $navigationLabel = 'Past Papers';

    protected static ?string $modelLabel = 'Grade';

    protected static ?string $pluralModelLabel = 'Past Papers';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AcademicGradeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AcademicGradeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicGradesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            AcademicSubjectsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAcademicGrades::route('/'),
            'create' => CreateAcademicGrade::route('/create'),
            'view' => ViewAcademicGrade::route('/{record}'),
            'edit' => EditAcademicGrade::route('/{record}/edit'),
        ];
    }
}
