<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SaleResource\Pages;
use App\Filament\Resources\SaleResource\RelationManagers;
use App\Models\Sale;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SaleResource extends Resource
{
    protected static ?string $model = Sale::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('cliente')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('valor')
                ->numeric()
                ->prefix('R$')
                ->required(),

            Forms\Components\Select::make('status')
                ->options([
                    'pago' => 'Pago',
                    'pendente' => 'Pendente',
                ])
                ->required(),
        ]);
}

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            // Coluna de Texto simples
            Tables\Columns\TextColumn::make('cliente')
                ->searchable() // Permite pesquisar por nome
                ->sortable(),  // Permite ordenar (A-Z)

            // Coluna de Valor Monetário
            Tables\Columns\TextColumn::make('valor')
                ->money('BRL') // Formata como R$
                ->sortable(),

            // Coluna de Status com Badge (colorido)
            Tables\Columns\TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'pago' => 'success',
                    'pendente' => 'warning',
                    'cancelado' => 'danger',
                    default => 'gray',
                }),

            // Coluna de Data
            Tables\Columns\TextColumn::make('created_at')
                ->label('Data de Cadastro')
                ->dateTime('d/m/Y H:i'),
        ])
        ->filters([
            // Exemplo: Filtro rápido para ver só os "Pagos"
            Tables\Filters\SelectFilter::make('status')
                ->options([
                    'pago' => 'Pago',
                    'pendente' => 'Pendente',
                ]),
        ]);
        // ... restante do código (actions, bulkActions)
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
            'index' => Pages\ListSales::route('/'),
            'create' => Pages\CreateSale::route('/create'),
            'edit' => Pages\EditSale::route('/{record}/edit'),
        ];
    }
}
