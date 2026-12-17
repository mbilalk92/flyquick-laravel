<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Filament\Resources\PageResource\RelationManagers\PageSectionsRelationManager;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Content';
    protected static ?int $navigationSort = 1;

    /**
     * Editors create/edit page content day to day, but deleting a page
     * (and its sections) is structural — admin-only.
     */
    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Page Details')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, Forms\Set $set) =>
                            $set('slug', \Illuminate\Support\Str::slug($state))
                        ),
                    Forms\Components\TextInput::make('slug')
                        ->required()
                        ->unique(Page::class, 'slug', ignoreRecord: true)
                        ->helperText('Use "/" for the homepage — e.g. "flights", "religious-tours/private-umrah"'),
                    Forms\Components\Select::make('template')
                        ->options([
                            'default'  => 'Default',
                            'home'     => 'Home',
                            'location' => 'Location',
                        ])
                        ->default('default')
                        ->required(),
                    Forms\Components\Toggle::make('is_published')
                        ->default(true)
                        ->label('Published')
                        ->inline(false),
                ])->columns(2),

            Forms\Components\Section::make('SEO')
                ->schema([
                    Forms\Components\TextInput::make('meta_title')
                        ->maxLength(70)
                        ->label('Meta Title'),
                    Forms\Components\Textarea::make('meta_description')
                        ->maxLength(500)
                        ->rows(3)
                        ->label('Meta Description'),
                ])->collapsed(),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('slug')->searchable(),
                Tables\Columns\TextColumn::make('page_sections_count')
                    ->counts('pageSections')
                    ->label('Sections'),
                Tables\Columns\TextColumn::make('template')->badge(),
                Tables\Columns\ToggleColumn::make('is_published')
                    ->label('Published')
                    ->afterStateUpdated(function (Page $record, $state) {
                        Notification::make()
                            ->title($state ? 'Page published' : 'Page unpublished')
                            ->body("\"{$record->title}\" is now " . ($state ? 'live.' : 'hidden from visitors.'))
                            ->success()
                            ->send();
                    }),
                Tables\Columns\TextColumn::make('updated_at')->dateTime()->sortable()->label('Updated'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_published')->label('Published'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('publish')
                    ->label('Publish')
                    ->icon('heroicon-o-eye')
                    ->color('success')
                    ->visible(fn (Page $record) => ! $record->is_published)
                    ->action(fn (Page $record) => $record->update(['is_published' => true])),
                Tables\Actions\Action::make('unpublish')
                    ->label('Unpublish')
                    ->icon('heroicon-o-eye-slash')
                    ->color('gray')
                    ->visible(fn (Page $record) => $record->is_published)
                    ->action(fn (Page $record) => $record->update(['is_published' => false])),
                Tables\Actions\Action::make('duplicate')
                    ->label('Duplicate')
                    ->icon('heroicon-o-document-duplicate')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->modalDescription('This copies the page and all of its sections under a new slug, unpublished so you can edit it safely.')
                    ->action(function (Page $record) {
                        $copy = $record->duplicate();

                        Notification::make()
                            ->title('Page duplicated')
                            ->body("Created \"{$copy->title}\" with slug \"{$copy->slug}\".")
                            ->success()
                            ->send();

                        return redirect(static::getUrl('edit', ['record' => $copy]));
                    }),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('publish')
                        ->label('Publish selected')
                        ->icon('heroicon-o-eye')
                        ->color('success')
                        ->action(fn ($records) => $records->each->update(['is_published' => true]))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('unpublish')
                        ->label('Unpublish selected')
                        ->icon('heroicon-o-eye-slash')
                        ->color('gray')
                        ->action(fn ($records) => $records->each->update(['is_published' => false]))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('updated_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            PageSectionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit'   => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
