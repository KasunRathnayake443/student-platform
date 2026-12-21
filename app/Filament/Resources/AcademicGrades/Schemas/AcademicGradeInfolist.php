<?php

namespace App\Filament\Resources\AcademicGrades\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AcademicGradeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->label('Grade Name'),

                TextEntry::make('subjects_count')
                    ->label('Subjects')
                    ->counts('subjects'),

                TextEntry::make('past_papers_count')
                    ->label('Past Papers')
                    ->counts('pastPapers'),

                TextEntry::make('sort_order')
                    ->label('Sort Order'),

                IconEntry::make('is_active')
                    ->label('Active')
                    ->boolean(),

                TextEntry::make('created_at')
                    ->dateTime(),
            ]);
    }
}
