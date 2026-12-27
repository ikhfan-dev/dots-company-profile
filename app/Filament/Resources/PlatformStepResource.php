<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PlatformStepResource\Pages;
use App\Models\PlatformStep;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

class PlatformStepResource extends Resource
{
    protected static ?string $model = PlatformStep::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static string | UnitEnum | null $navigationGroup = 'Content Management';

    protected static ?string $navigationLabel = 'IoT Platform Steps';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Platform Infrastructure Step')
                    ->schema([
                        Forms\Components\TextInput::make('step_number')
                            ->label('Step Number')
                            ->numeric()
                            ->minValue(1)
                            ->default(1)
                            ->required(),

                        Forms\Components\TextInput::make('icon')
                            ->label('Icon Name')
                            ->default('cpu')
                            ->required(),

                        Forms\Components\TextInput::make('title.id')
                            ->label('Judul (ID)')
                            ->required(),
                        Forms\Components\TextInput::make('title.en')
                            ->label('Title (EN)')
                            ->required(),

                        Forms\Components\Textarea::make('description.id')
                            ->label('Deskripsi (ID)')
                            ->rows(3)
                            ->required(),
                        Forms\Components\Textarea::make('description.en')
                            ->label('Description (EN)')
                            ->rows(3)
                            ->required(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('step_number')
                    ->label('Step')
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('icon')
                    ->label('Icon'),
            ])
            ->defaultSort('step_number', 'asc')
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPlatformSteps::route('/'),
            'create' => Pages\CreatePlatformStep::route('/create'),
            'edit' => Pages\EditPlatformStep::route('/{record}/edit'),
        ];
    }
}
