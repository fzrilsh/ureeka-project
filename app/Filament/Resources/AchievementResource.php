<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AchievementResource\Pages;
use App\Filament\Resources\AchievementResource\RelationManagers;
use App\Models\Achievement;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AchievementResource extends Resource
{
    protected static ?string $model = Achievement::class;

    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    protected static ?string $navigationGroup = 'Records';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Achievement Details')->schema([
                    TextInput::make('title')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('e.g. 1st Place National Hackathon'),
                    TextInput::make('organizer')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('e.g. Kementerian Kominfo'),
                    TextInput::make('performance')
                        ->maxLength(255)
                        ->placeholder('e.g. Gold Medalist, Finalist, First Winner'),
                    DatePicker::make('date')
                        ->required(),
                    Select::make('members')
                        ->relationship('members', 'name')
                        ->multiple()
                        ->preload()
                        ->searchable()
                        ->columnSpanFull()
                        ->helperText('Pilih anggota tim yang meraih penghargaan ini.'),
                    Textarea::make('description')
                        ->rows(4)
                        ->columnSpanFull(),
                    // FileUpload::make('image_path')
                    //     ->image()
                    //     ->imageEditor()
                    //     ->directory('achievements-photo')
                    //     ->columnSpanFull(),
                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // ImageColumn::make('image_path')
                //     ->label('Image')
                //     ->square(),
                TextColumn::make('title')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('performance')
                    ->badge()
                    ->color('warning'),
                TextColumn::make('date')
                    ->date()
                    ->sortable(),
                TextColumn::make('members_count')
                    ->counts('members')
                    ->label('Awardees')
                    ->badge(),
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
            ]);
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
            'index' => Pages\ListAchievements::route('/'),
            'create' => Pages\CreateAchievement::route('/create'),
            'edit' => Pages\EditAchievement::route('/{record}/edit'),
        ];
    }
}
