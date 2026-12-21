<?php

namespace App\Filament\Resources\AcademicSubjects;

use App\Filament\Resources\AcademicSubjects\Pages\CreateAcademicSubject;
use App\Filament\Resources\AcademicSubjects\Pages\EditAcademicSubject;
use App\Filament\Resources\AcademicSubjects\Pages\ListAcademicSubjects;
use App\Filament\Resources\AcademicSubjects\Pages\ViewAcademicSubject;
use App\Filament\Resources\AcademicSubjects\RelationManagers\PastPapersRelationManager;
use App\Filament\Resources\AcademicSubjects\Schemas\AcademicSubjectForm;
use App\Filament\Resources\AcademicSubjects\Schemas\AcademicSubjectInfolist;
use App\Filament\Resources\AcademicSubjects\Tables\AcademicSubjectsTable;
use App\Models\AcademicSubject;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AcademicSubjectResource extends Resource
{
    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $model = AcademicSubject::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|\UnitEnum|null $navigationGroup = 'Past Papers';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Subjects';

    protected static ?string $modelLabel = 'Subject';

    protected static ?string $pluralModelLabel = 'Subjects';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AcademicSubjectForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AcademicSubjectInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicSubjectsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            PastPapersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAcademicSubjects::route('/'),
            'create' => CreateAcademicSubject::route('/create'),
            'view' => ViewAcademicSubject::route('/{record}'),
            'edit' => EditAcademicSubject::route('/{record}/edit'),
        ];
    }
}
