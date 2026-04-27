<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PartnerResource\Pages;
use App\Filament\Resources\PartnerResource\RelationManagers;
use App\Models\Partner;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Symfony\Component\Mime\Header\MailboxListHeader;

class PartnerResource extends Resource
{
    protected static ?string $model = Partner::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationGroup = 'Public Relations';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Partner Details')->schema([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(255),
                    FileUpload::make('logo_path')
                        ->label('Logo')
                        ->image()
                        ->directory('partners-logo')
                        ->required(),
                    DatePicker::make('partnership_start')
                        ->required(),
                    DatePicker::make('partnership_end')
                        ->label('Partnership End')
                        ->helperText('Kosongkan jika kontrak berjalan selamanya (Ongoing)'),
                    Toggle::make('is_active')
                        ->default(true)
                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo_path')
                    ->label('Logo')
                    ->square(),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('partnership_start')
                    ->date()
                    ->sortable(),
                TextColumn::make('partnership_end')
                    ->date()
                    ->placeholder('Ongoing')
                    ->badge()
                    ->color(fn($state) => $state == null ? 'success' : 'gray'),
                ToggleColumn::make('is_active'),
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
            'index' => Pages\ListPartners::route('/'),
            'create' => Pages\CreatePartner::route('/create'),
            'edit' => Pages\EditPartner::route('/{record}/edit'),
        ];
    }
}
