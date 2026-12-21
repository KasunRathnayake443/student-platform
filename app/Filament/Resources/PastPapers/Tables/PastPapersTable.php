<?php

namespace App\Filament\Resources\PastPapers\Tables;

use App\Models\AcademicLanguage;
use App\Models\AcademicSubject;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class PastPapersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Paper')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('subject.grade.name')
                    ->label('Grade')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('subject.name')
                    ->label('Subject')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('language.name')
                    ->label('Language')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('year')
                    ->label('Year')
                    ->sortable(),

                Tables\Columns\TextColumn::make('exam_type')
                    ->label('Exam Type')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('file_size_for_display')
                    ->label('File Size'),

                Tables\Columns\IconColumn::make('is_published')
                    ->label('Published')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('academic_subject_id')
                    ->label('Subject')
                    ->options(
                        AcademicSubject::query()
                            ->with('grade')
                            ->orderBy('academic_grade_id')
                            ->orderBy('sort_order')
                            ->orderBy('name')
                            ->get()
                            ->mapWithKeys(fn (AcademicSubject $subject) => [
                                $subject->getKey() => ($subject->grade?->name
                                    ? $subject->grade->name.' — '
                                    : '').$subject->name,
                            ])
                    )
                    ->searchable()
                    ->preload(),

                SelectFilter::make('academic_language_id')
                    ->label('Language / Medium')
                    ->options(
                        AcademicLanguage::query()
                            ->with('subject.grade')
                            ->orderBy('sort_order')
                            ->orderBy('name')
                            ->get()
                            ->mapWithKeys(fn (AcademicLanguage $language) => [
                                $language->getKey() => ($language->subject?->grade?->name
                                    ? $language->subject->grade->name.' — '
                                    : '').($language->subject?->name
                                    ? $language->subject->name.' — '
                                    : '').$language->name,
                            ])
                    )
                    ->searchable()
                    ->preload(),

                TernaryFilter::make('is_published')
                    ->label('Published'),
            ])
            ->defaultSort('year', 'desc')
            ->recordActions([
                Action::make('openPaper')
                    ->label('Open')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn ($record) => $record->url)
                    ->openUrlInNewTab(),

                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
