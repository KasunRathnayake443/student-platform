<?php

namespace App\Filament\Resources\AcademicSubjects\RelationManagers;

use App\Filament\Resources\PastPapers\PastPaperResource;
use App\Models\AcademicLanguage;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class PastPapersRelationManager extends RelationManager
{
    protected static string $relationship = 'pastPapers';

    protected static ?string $title = 'Past Papers';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('academic_language_id')
                    ->label('Language / Medium')
                    ->options(
                        AcademicLanguage::query()
                            ->where('academic_subject_id', $this->getOwnerRecord()->getKey())
                            ->where('is_active', true)
                            ->orderBy('sort_order')
                            ->orderBy('name')
                            ->pluck('name', 'id')
                    )
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('title')
                    ->label('Paper Title')
                    ->placeholder('e.g. 2024 Final Examination Paper')
                    ->required()
                    ->maxLength(255),

                TextInput::make('year')
                    ->label('Year')
                    ->numeric()
                    ->integer()
                    ->minValue(1900)
                    ->maxValue(2100),

                TextInput::make('exam_type')
                    ->label('Exam Type')
                    ->placeholder('e.g. Final, Trial, Midterm')
                    ->maxLength(100),

                Textarea::make('description')
                    ->label('Description')
                    ->rows(2)
                    ->maxLength(1000)
                    ->columnSpanFull(),

                FileUpload::make('file_path')
                    ->label('Paper File (PDF or Word)')
                    ->disk('public')
                    ->directory('past-papers')
                    ->acceptedFileTypes([
                        'application/pdf',
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    ])
                    ->maxSize(51200)
                    ->storeFileNamesIn('original_name')
                    ->required()
                    ->columnSpanFull(),

                Toggle::make('is_published')
                    ->label('Published')
                    ->default(true),

                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->integer()
                    ->default(0)
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Paper')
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
            ])
            ->defaultSort('year', 'desc')
            ->headerActions([
                \Filament\Actions\CreateAction::make()
                    ->label('Upload Past Paper')
                    ->icon('heroicon-o-plus'),
            ])
            ->recordActions([
                Action::make('openPaper')
                    ->label('Open')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn ($record) => $record->url)
                    ->openUrlInNewTab(),

                ViewAction::make()
                    ->url(fn ($record) => PastPaperResource::getUrl('view', ['record' => $record])),

                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
