<?php

namespace App\Filament\Resources\PastPapers\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PastPaperInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title')
                    ->label('Paper Title')
                    ->columnSpanFull(),

                TextEntry::make('subject.grade.name')
                    ->label('Grade')
                    ->placeholder('—'),

                TextEntry::make('subject.name')
                    ->label('Subject')
                    ->placeholder('—'),

                TextEntry::make('language.name')
                    ->label('Language / Medium')
                    ->placeholder('—'),

                TextEntry::make('year')
                    ->label('Year')
                    ->placeholder('—'),

                TextEntry::make('exam_type')
                    ->label('Exam Type')
                    ->placeholder('—'),

                TextEntry::make('description')
                    ->label('Description')
                    ->placeholder('—')
                    ->columnSpanFull(),

                TextEntry::make('original_name')
                    ->label('File')
                    ->url(fn ($record) => $record->url)
                    ->openUrlInNewTab(),

                TextEntry::make('file_size_for_display')
                    ->label('File Size'),

                IconEntry::make('is_published')
                    ->label('Published')
                    ->boolean(),

                TextEntry::make('created_at')
                    ->dateTime(),
            ])
            ->columns(2);
    }
}
