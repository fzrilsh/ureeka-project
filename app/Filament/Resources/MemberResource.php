<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MemberResource\Pages;
use App\Filament\Resources\MemberResource\RelationManagers;
use App\Models\Member;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Symfony\Component\Clock\DatePoint;

use function Symfony\Component\Clock\now;

class MemberResource extends Resource
{
    protected static ?string $model = Member::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Organization';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Group::make()->schema([
                    Section::make('General Information')->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('role')
                            ->required()
                            ->placeholder('e.g. Frontend Developer')
                            ->maxLength(255),
                        Select::make('division_id')
                            ->relationship('division', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ])->columns(2),

                    Section::make('Profile Details')->schema([
                        Textarea::make('bio')
                            ->rows(4)
                            ->columnSpanFull(),
                        KeyValue::make('social_links')
                            ->keyLabel('Platform (e.g. LinkedIn)')
                            ->valueLabel('URL')
                            ->addActionLabel('Add Social Link')
                            ->columnSpanFull(),
                    ]),
                ])->columnSpan(['lg' => 2]),

                Group::make()->schema([
                    Section::make('media')->schema([
                        FileUpload::make('photo_path')
                            ->image()
                            ->imageEditor()
                            ->imageCropAspectRatio('3:4')
                            ->imageResizeMode('cover')
                            ->imageResizeTargetWidth('600')
                            ->imageResizeTargetHeight('800')
                            ->directory('members-photo'),
                    ]),

                    Section::make('Status & Organization')->schema([
                        Toggle::make('is_leader')
                            ->label('Is a Division Leader?')
                            ->inline(false),
                        Toggle::make('is_active')
                            ->label('Active Member')
                            ->default(true)
                            ->inline(false),
                        DatePicker::make('join_date')
                            ->default(fn() => (new DatePoint())->format('Y-m-d'))
                            ->required(),
                    ]),
                ])->columnSpan(['lg' => 1]),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo_url')
                    ->label('Photo')
                    ->height(80)
                    ->defaultImageUrl(url('https://ui-avatars.com/api/?name=Member&color=7F9CF5&background=EBF4FF')),
                TextColumn::make('name')
                    ->searchable()
                    ->weight('bold')
                    ->sortable(),
                TextColumn::make('role')
                    ->searchable(),
                TextColumn::make('division.name')
                    ->badge()
                    ->sortable(),
                IconColumn::make('is_leader')
                    ->label('Leader')
                    ->boolean()
                    ->trueIcon('heroicon-o-star')
                    ->trueColor('warning'),
                ToggleColumn::make('is_active')
                    ->label('Active'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('division_id')
                    ->relationship('division', 'name')
                    ->label('Filter by Division'),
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
            'index' => Pages\ListMembers::route('/'),
            'create' => Pages\CreateMember::route('/create'),
            'edit' => Pages\EditMember::route('/{record}/edit'),
        ];
    }
}
