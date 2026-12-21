<?php

namespace App\Filament\Resources\AcademicLanguages\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AcademicLanguageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('subject.grade.name')
                    ->label('Grade')
                    ->placeholder('—'),

                TextEntry::make('subject.name')
                    ->label('Subject')
                    ->placeholder('—'),

                TextEntry::make('name')
                    ->label('Language / Medium'),

                TextEntry::make('code')
                    ->label('Code')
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
