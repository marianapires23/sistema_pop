<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PopResource\Pages;
use App\Filament\Resources\PopResource\RelationManagers;
use App\Models\Pop;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PopResource extends Resource
{
    protected static ?string $model = Pop::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    
{
    return $form
        ->schema([
            // Seção Principal
            Forms\Components\Section::make('Informações do POP')
                ->schema([
                    Forms\Components\TextInput::make('Nome_POP')
                        ->label('Nome do POP')
                        ->required(),
                    
                    Forms\Components\Select::make('cd_setor')
                        ->label('Setor')
                        ->relationship('sector', 'nome_setor') // Relacionamento com a tabela Setor
                        ->required(),

                    Forms\Components\TextInput::make('controle_doc')
                        ->label('Controle de Documento'),
                ])->columns(2),

            // Seção de Revisão e Status
            Forms\Components\Section::make('Status e Vigência')
                ->schema([
                    Forms\Components\TextInput::make('Revisao')
                        ->label('Revisão nº')
                        ->numeric()
                        ->default(1),

                    Forms\Components\Select::make('status')
                        ->options([
                            'Ativo' => 'Ativo',
                            'Em Revisão' => 'Em Revisão',
                            'Obsoleto' => 'Obsoleto',
                        ])
                        ->required()
                        ->native(false),

                    Forms\Components\DatePicker::make('Ultima_Revisao')
                        ->label('Última Revisão'),
                    
                    Forms\Components\DatePicker::make('Proxima_Revisao')
                        ->label('Próxima Revisão'),
                ])->columns(2),

            // Observações e Treinamentos
            Forms\Components\Section::make('Detalhes Adicionais')
                ->schema([
                    Forms\Components\Textarea::make('treinamentos')
                        ->label('Treinamentos Necessários'),
                    
                    Forms\Components\RichEditor::make('observacoes')
                        ->label('Observações Gerais')
                        ->columnSpanFull(),
                ]),
        ]);
}
        
public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('Nome_POP')
                ->label('Nome')
                ->searchable() // Habilita campo de busca
                ->sortable(),

            Tables\Columns\TextColumn::make('sector.nome_setor')
                ->label('Setor'),

            Tables\Columns\TextColumn::make('status')
                ->badge() // Deixa o status com aparência de etiqueta
                ->color(fn (string $state): string => match ($state) {
                    'Ativo' => 'success',
                    'Em Revisão' => 'warning',
                    'Obsoleto' => 'danger',
                }),

            Tables\Columns\TextColumn::make('Revisao')
                ->label('Rev.'),

            Tables\Columns\TextColumn::make('Proxima_Revisao')
                ->label('Próxima Rev.')
                ->date('d/m/Y')
                ->sortable(),
        ])
        ->filters([
            // Filtro para achar POPs Obsoletos rapidamente
            Tables\Filters\SelectFilter::make('status')
                ->options([
                    'Ativo' => 'Ativo',
                    'Obsoleto' => 'Obsoleto',
                ]),
        ])
        ->actions([
            Tables\Actions\EditAction::make() // Este é o seu botão de UPDATE
                ->label('Editar'), 
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListPops::route('/'),
            'create' => Pages\CreatePop::route('/create'),
            'edit' => Pages\EditPop::route('/{record}/edit'),
        ];
    }
}
