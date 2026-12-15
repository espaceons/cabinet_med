<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CabinetResource\Pages;
use App\Models\Cabinet;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CabinetResource extends Resource
{
    protected static ?string $model = Cabinet::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationLabel = 'Cabinets';
    protected static ?int $navigationSort = 4;

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informations du Cabinet')->schema([
                Forms\Components\TextInput::make('nom')
                    ->label('Nom du cabinet')
                    ->placeholder('ex: Cabinet Dr. Ben Ali')
                    ->required(),
                Forms\Components\TextInput::make('specialite')
                    ->label('Spécialité')
                    ->placeholder('ex: Médecine Générale, Dentiste...'),
                Forms\Components\TextInput::make('telephone')
                    ->label('Téléphone')
                    ->tel(),
                Forms\Components\TextInput::make('ville')
                    ->label('Ville')
                    ->placeholder('ex: Tunis, Sousse, Sfax'),
                Forms\Components\TextInput::make('adresse')
                    ->label('Adresse complète')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('matricule_fiscal')
                    ->label('Matricule Fiscal'),
                Forms\Components\TextInput::make('code_cnam')
                    ->label('Code Conventionnel CNAM'),
                Forms\Components\Toggle::make('actif')
                    ->label('Cabinet actif')
                    ->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom')->label('Cabinet')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('specialite')->label('Spécialité'),
                Tables\Columns\TextColumn::make('ville')->label('Ville'),
                Tables\Columns\TextColumn::make('telephone')->label('Téléphone'),
                Tables\Columns\IconColumn::make('actif')->label('Actif')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCabinets::route('/'),
            'create' => Pages\CreateCabinet::route('/create'),
            'edit' => Pages\EditCabinet::route('/{record}/edit'),
        ];
    }
}
