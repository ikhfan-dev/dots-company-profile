<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string | UnitEnum | null $navigationGroup = 'Settings & Config';

    protected static ?string $navigationLabel = 'Site Settings';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Setting Identification')
                    ->schema([
                        Forms\Components\TextInput::make('key')
                            ->label('Setting Key')
                            ->disabled()
                            ->required(),
                    ]),

                Section::make('Setting Values & Configurations')
                    ->schema(fn (?SiteSetting $record): array => match ($record?->key) {
                        'hero' => [
                            Forms\Components\TextInput::make('value.badge.id')
                                ->label('Badge (ID)')
                                ->required(),
                            Forms\Components\TextInput::make('value.badge.en')
                                ->label('Badge (EN)')
                                ->required(),
                            Forms\Components\TextInput::make('value.headline1.id')
                                ->label('Headline Baris 1 (ID)')
                                ->required(),
                            Forms\Components\TextInput::make('value.headline1.en')
                                ->label('Headline Line 1 (EN)')
                                ->required(),
                            Forms\Components\TextInput::make('value.headline2.id')
                                ->label('Headline Baris 2 (ID)')
                                ->required(),
                            Forms\Components\TextInput::make('value.headline2.en')
                                ->label('Headline Line 2 (EN)')
                                ->required(),
                            Forms\Components\Textarea::make('value.desc.id')
                                ->label('Deskripsi (ID)')
                                ->rows(3)
                                ->required(),
                            Forms\Components\Textarea::make('value.desc.en')
                                ->label('Description (EN)')
                                ->rows(3)
                                ->required(),
                            Forms\Components\TextInput::make('value.primary.id')
                                ->label('Tombol Utama (ID)')
                                ->required(),
                            Forms\Components\TextInput::make('value.primary.en')
                                ->label('Primary Button (EN)')
                                ->required(),
                            Forms\Components\TextInput::make('value.secondary.id')
                                ->label('Tombol Sekunder (ID)')
                                ->required(),
                            Forms\Components\TextInput::make('value.secondary.en')
                                ->label('Secondary Button (EN)')
                                ->required(),
                        ],
                        'about_stats' => [
                            Forms\Components\Repeater::make('value.id')
                                ->label('Statistik (ID)')
                                ->schema([
                                    Forms\Components\TextInput::make('value')->label('Angka')->required(),
                                    Forms\Components\TextInput::make('label')->label('Label')->required(),
                                ])
                                ->columns(2)
                                ->defaultItems(0),
                            Forms\Components\Repeater::make('value.en')
                                ->label('Statistics (EN)')
                                ->schema([
                                    Forms\Components\TextInput::make('value')->label('Value')->required(),
                                    Forms\Components\TextInput::make('label')->label('Label')->required(),
                                ])
                                ->columns(2)
                                ->defaultItems(0),
                        ],
                        'contact_info' => [
                            Forms\Components\Repeater::make('value.address')
                                ->label('Baris Alamat / Address Lines')
                                ->simple(Forms\Components\TextInput::make('line')->required())
                                ->defaultItems(0)
                                ->columnSpanFull(),
                            Forms\Components\TextInput::make('value.email')
                                ->label('Email')
                                ->email()
                                ->required(),
                            Forms\Components\TextInput::make('value.map_label')
                                ->label('Label Lokasi / Map Label'),
                            Forms\Components\TextInput::make('value.map_url')
                                ->label('Google Maps URL')
                                ->url()
                                ->nullable()
                                ->placeholder('https://maps.google.com/?q=...')
                                ->columnSpanFull(),
                            Forms\Components\Repeater::make('value.phones')
                                ->label('Nomor Telepon / Phone Numbers')
                                ->simple(Forms\Components\TextInput::make('phone')->required())
                                ->defaultItems(0)
                                ->columnSpanFull(),
                        ],
                        default => [
                            Forms\Components\KeyValue::make('value')
                                ->label('Setting Parameters (JSON Data)')
                                ->keyLabel('Parameter Key')
                                ->valueLabel('Parameter Value')
                                ->columnSpanFull(),
                        ],
                    })
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('key')
                    ->label('Setting Key')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'hero' => 'Hero Banner Settings',
                        'about_stats' => 'About Us Statistics',
                        'contact_info' => 'Contact & Address Information',
                        default => ucfirst(str_replace('_', ' ', $state)),
                    })
                    ->badge()
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                Actions\EditAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiteSettings::route('/'),
            'edit' => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }
}
