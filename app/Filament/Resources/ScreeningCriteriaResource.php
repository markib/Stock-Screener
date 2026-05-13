<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\ScreeningCriteriaResource\Pages;
use App\Models\ScreeningCriteria;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ScreeningCriteriaResource extends Resource
{
    protected static ?string $model = ScreeningCriteria::class;
    protected static ?string $label = 'Criteria';
    protected static ?string $pluralLabel = 'Screening Criteria';
    protected static ?string $slug = 'screening-criteria';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Criteria Details')->schema([
                TextInput::make('name')->required()->maxLength(255),
                Select::make('field')
                    ->required()
                    ->options([
                        'market_cap' => 'Market Cap',
                        'pe_ratio' => 'P/E Ratio',
                        'dividend_yield' => 'Dividend Yield',
                        'price' => 'Current Price',
                        'volume' => 'Volume',
                        'week_52_high' => '52-Week High',
                        'week_52_low' => '52-Week Low',
                    ]),
                Select::make('operator')
                    ->required()
                    ->options([
                        'gt' => 'Greater Than',
                        'gte' => 'Greater Than or Equal',
                        'lt' => 'Less Than',
                        'lte' => 'Less Than or Equal',
                        'eq' => 'Equal',
                        'neq' => 'Not Equal',
                        'between' => 'Between',
                    ]),
            ]),
            Section::make('Values')->schema([
                TextInput::make('value')->required()->numeric(),
                TextInput::make('value_to')->numeric()->label('Value To (for Between)'),
            ]),
            Section::make('Grouping')->schema([
                TextInput::make('group_name')->default('default')->maxLength(100),
                Select::make('condition')
                    ->options(['and' => 'AND', 'or' => 'OR'])
                    ->default('and'),
            ]),
            Toggle::make('is_active')->label('Active')->default(true),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Criteria Details')->schema([
                TextEntry::make('name'),
                TextEntry::make('field'),
                TextEntry::make('operator'),
            ]),
            Section::make('Values')->schema([
                TextEntry::make('value'),
                TextEntry::make('value_to'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('field')->badge()->sortable(),
            Tables\Columns\TextColumn::make('operator')->sortable(),
            Tables\Columns\TextColumn::make('value')->sortable(),
            Tables\Columns\TextColumn::make('value_to')->sortable(),
            Tables\Columns\TextColumn::make('condition')->sortable(),
            Tables\Columns\IconColumn::make('is_active')->boolean()->sortable(),
            Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
        ])
        ->filters([
            Tables\Filters\TernaryFilter::make('is_active'),
        ])
        ->headerActions([
            Actions\CreateAction::make(),
        ])
        ->actions([
            Actions\Action::make('view')->label('View')->icon('heroicon-m-eye')->color('gray'),
            Actions\Action::make('edit')->label('Edit')->icon('heroicon-m-pencil')->color('warning'),
            Actions\Action::make('delete')->label('Delete')->icon('heroicon-m-trash')->color('danger')->requiresConfirmation(),
        ])
        ->bulkActions([
            Actions\Action::make('deleteSelected')->label('Delete Selected')->icon('heroicon-m-trash')->color('danger')->requiresConfirmation()->action(fn ($records) => $records->each->delete()),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListScreeningCriteria::route('/'),
            'create' => Pages\CreateScreeningCriteria::route('/create'),
            'view' => Pages\ViewScreeningCriteria::route('/{record}'),
            'edit' => Pages\EditScreeningCriteria::route('/{record}/edit'),
        ];
    }
}