<?php

namespace App\Filament\Resources\AcademicSubjects\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AcademicSubjectInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->label('Subject Name'),

                TextEntry::make('grade.name')
                    ->label('Grade')
                    ->placeholder('—'),

                TextEntry::make('past_papers_count')
                    ->label('Past Papers')
                    ->counts('pastPapers'),

                TextEntry::make('sort_order')
                    ->label('Sort Order'),

                IconEntry::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ]);
    }
}
