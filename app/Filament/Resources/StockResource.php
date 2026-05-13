<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\StockResource\Pages;
use App\Models\Stock;
use Filament\Actions;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StockResource extends Resource
{
    protected static ?string $model = Stock::class;
    protected static ?string $label = 'Stocks';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Stock Information')->schema([
                TextInput::make('symbol')
                    ->required()
                    ->maxLength(10)
                    ->extraAttributes(['oninput' => 'this.value = this.value.toUpperCase()']),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
            ]),
            Section::make('Classification')->schema([
                TextInput::make('sector')->maxLength(100),
                TextInput::make('industry')->maxLength(100),
            ]),
            Section::make('Financial Metrics')->schema([
                TextInput::make('market_cap')->numeric()->prefix('$'),
                TextInput::make('pe_ratio')->numeric()->label('P/E Ratio'),
                TextInput::make('dividend_yield')->numeric()->suffix('%')->label('Dividend Yield'),
            ]),
            Section::make('52-Week Range')->schema([
                TextInput::make('week_52_high')->numeric()->prefix('$')->label('52-Week High'),
                TextInput::make('week_52_low')->numeric()->prefix('$')->label('52-Week Low'),
            ]),
            Toggle::make('is_active')->label('Active')->default(true),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Stock Information')->schema([
                TextEntry::make('symbol')->badge()->color('primary'),
                TextEntry::make('name'),
                TextEntry::make('sector'),
                TextEntry::make('industry'),
            ]),
            Section::make('Financial Metrics')->schema([
                TextEntry::make('market_cap'),
                TextEntry::make('pe_ratio'),
                TextEntry::make('dividend_yield')->suffix('%'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('symbol')->searchable()->sortable()->badge(),
            Tables\Columns\TextColumn::make('name')->searchable()->sortable()->wrap(),
            Tables\Columns\TextColumn::make('sector')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('market_cap')->sortable(),
            Tables\Columns\TextColumn::make('pe_ratio')->sortable(),
            Tables\Columns\IconColumn::make('is_active')->boolean()->sortable(),
            Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable()->toggleable(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('sector')->searchable()->preload(),
            Tables\Filters\TernaryFilter::make('is_active')->label('Active Status'),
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
            'index' => Pages\ListStocks::route('/'),
            'create' => Pages\CreateStock::route('/create'),
            'view' => Pages\ViewStock::route('/{record}'),
            'edit' => Pages\EditStock::route('/{record}/edit'),
        ];
    }
}