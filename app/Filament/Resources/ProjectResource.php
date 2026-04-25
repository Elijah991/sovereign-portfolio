<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Portfolio';

    protected static ?string $navigationLabel = 'Showcase projects';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Forms\Components\RichEditor::make('description')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('featured_image_path')
                    ->label('Featured image')
                    ->disk('public')
                    ->directory('showcase')
                    ->image()
                    ->imageEditor()
                    ->maxSize(5120)
                    ->columnSpanFull(),
                Forms\Components\TagsInput::make('tech_stack')
                    ->label('Tech stack')
                    ->placeholder('Add a tag and press Enter')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('github_url')
                    ->label('GitHub URL')
                    ->url()
                    ->maxLength(2048),
                Forms\Components\TextInput::make('demo_url')
                    ->label('Live demo URL')
                    ->url()
                    ->maxLength(2048),
                Forms\Components\TextInput::make('sort_order')
                    ->numeric()
                    ->default(0)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('featured_image_path')
                    ->disk('public')
                    ->label('Image'),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tech_stack')
                    ->label('Stack')
                    ->formatStateUsing(function (mixed $state): string {
                        if (is_array($state)) {
                            return $state !== [] ? implode(', ', $state) : '—';
                        }

                        if (is_string($state) && $state !== '') {
                            $decoded = json_decode($state, true);
                            if (is_array($decoded)) {
                                return $decoded !== [] ? implode(', ', $decoded) : '—';
                            }

                            return $state;
                        }

                        return '—';
                    })
                    ->wrap(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
