<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContaPagarResource\Pages;
use App\Filament\Resources\ContaPagarResource\RelationManagers;
use App\Models\ContaPagar;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContaPagarResource extends Resource
{
    protected static ?string $model = ContaPagar::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    
    protected static ?string $navigationLabel = 'Contas a Pagar';
    
    protected static ?string $modelLabel = 'conta a pagar';
    
    protected static ?string $pluralModelLabel = 'contas a pagar';
    
    protected static ?string $navigationGroup = 'Financeiro';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informações da Conta')
                    ->schema([
                        Forms\Components\TextInput::make('descricao')
                            ->label('Descrição')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('valor')
                            ->label('Valor')
                            ->required()
                            ->numeric()
                            ->prefix('R$')
                            ->step(0.01),
                        Forms\Components\Select::make('categoria')
                            ->label('Categoria')
                            ->options([
                                'alimentacao' => 'Alimentação',
                                'transporte' => 'Transporte',
                                'saude' => 'Saúde',
                                'educacao' => 'Educação',
                                'lazer' => 'Lazer',
                                'casa' => 'Casa',
                                'trabalho' => 'Trabalho',
                                'outros' => 'Outros',
                            ])
                            ->required(),
                    ])->columns(3),
                    
                Forms\Components\Section::make('Datas e Status')
                    ->schema([
                        Forms\Components\DatePicker::make('data_vencimento')
                            ->label('Data de Vencimento')
                            ->required()
                            ->native(false),
                        Forms\Components\DatePicker::make('data_pagamento')
                            ->label('Data de Pagamento')
                            ->native(false),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'pendente' => 'Pendente',
                                'pago' => 'Pago',
                                'vencido' => 'Vencido',
                            ])
                            ->default('pendente')
                            ->required(),
                    ])->columns(3),
                    
                Forms\Components\Section::make('Responsável e Observações')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('Responsável')
                            ->relationship('user', 'name')
                            ->required(),
                        Forms\Components\Textarea::make('observacoes')
                            ->label('Observações')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('descricao')
                    ->label('Descrição')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('valor')
                    ->label('Valor')
                    ->money('BRL')
                    ->sortable(),
                Tables\Columns\TextColumn::make('categoria')
                    ->label('Categoria')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'alimentacao' => 'success',
                        'transporte' => 'info',
                        'saude' => 'warning',
                        'educacao' => 'primary',
                        'lazer' => 'secondary',
                        'casa' => 'gray',
                        'trabalho' => 'info',
                        'outros' => 'gray',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('data_vencimento')
                    ->label('Vencimento')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('data_pagamento')
                    ->label('Data Pagamento')
                    ->date('d/m/Y')
                    ->placeholder('Não pago')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->color(fn (string $state): string => match ($state) {
                        'pendente' => 'warning',
                        'pago' => 'success',
                        'vencido' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pendente' => 'Pendente',
                        'pago' => 'Pago',
                        'vencido' => 'Vencido',
                        default => 'Desconhecido',
                    }),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Responsável')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pendente' => 'Pendente',
                        'pago' => 'Pago',
                        'vencido' => 'Vencido',
                    ]),
                Tables\Filters\SelectFilter::make('categoria')
                    ->label('Categoria')
                    ->options([
                        'alimentacao' => 'Alimentação',
                        'transporte' => 'Transporte',
                        'saude' => 'Saúde',
                        'educacao' => 'Educação',
                        'lazer' => 'Lazer',
                        'casa' => 'Casa',
                        'trabalho' => 'Trabalho',
                        'outros' => 'Outros',
                    ]),
                Tables\Filters\Filter::make('vencidas')
                    ->label('Contas Vencidas')
                    ->query(fn (Builder $query): Builder => $query->where('data_vencimento', '<', now())->where('status', '!=', 'pago')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('marcar_pago')
                    ->label('Marcar como Pago')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->action(function (ContaPagar $record): void {
                        $record->update([
                            'status' => 'pago',
                            'data_pagamento' => now(),
                        ]);
                    })
                    ->visible(fn (ContaPagar $record): bool => $record->status !== 'pago'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('marcar_pago')
                        ->label('Marcar como Pago')
                        ->icon('heroicon-o-check')
                        ->color('success')
                        ->action(function (\Illuminate\Database\Eloquent\Collection $records): void {
                            $records->each(function (ContaPagar $record): void {
                                $record->update([
                                    'status' => 'pago',
                                    'data_pagamento' => now(),
                                ]);
                            });
                        }),
                ]),
            ])
            ->defaultSort('data_vencimento', 'asc');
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
            'index' => Pages\ListContaPagars::route('/'),
            'create' => Pages\CreateContaPagar::route('/create'),
            'edit' => Pages\EditContaPagar::route('/{record}/edit'),
        ];
    }
}
