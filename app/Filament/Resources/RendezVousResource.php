<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RendezVousResource\Pages;
use App\Models\RendezVous;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RendezVousResource extends Resource
{
    protected static ?string $model = RendezVous::class;
    protected static ?string $navigationIcon = 'heroicon-o-clock';
    protected static ?string $navigationLabel = 'Salle d\'attente & RDV';
    protected static ?string $modelLabel = 'Rendez-vous';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('cabinet_id')
                ->relationship('cabinet', 'nom')
                ->required()
                ->default(1),
            Forms\Components\Select::make('patient_id')
                ->relationship('patient', 'nom')
                ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nom} {$record->prenom} ({$record->telephone})")
                ->searchable(['nom', 'prenom', 'telephone', 'cin'])
                ->preload()
                ->label('Patient')
                ->required(),
            Forms\Components\DateTimePicker::make('date_heure')
                ->label('Date et heure')
                ->default(now())
                ->required(),
            Forms\Components\Select::make('statut')
                ->label('Statut actuel')
                ->options([
                    'planifie' => 'Planifié',
                    'en_salle_attente' => 'En salle d\'attente',
                    'en_consultation' => 'En consultation',
                    'termine' => 'Terminé',
                    'annule' => 'Annulé',
                ])
                ->default('en_salle_attente')
                ->required(),
            Forms\Components\TextInput::make('ordre_passage')
                ->label('N° de passage')
                ->numeric(),
            Forms\Components\TextInput::make('motif')
                ->label('Motif de visite'),
            Forms\Components\Textarea::make('notes_secretaire')
                ->label('Notes de la secrétaire')
                ->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->poll('5s') // Actualisation automatique toutes les 5 secondes entre secrétaire et médecin !
            ->defaultSort('date_heure', 'asc')
            ->columns([
                Tables\Columns\TextColumn::make('ordre_passage')
                    ->label('N°')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_heure')
                    ->label('Heure')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('patient.nom_complet')
                    ->label('Patient')
                    ->searchable(['nom', 'prenom']),
                Tables\Columns\TextColumn::make('patient.telephone')
                    ->label('Téléphone'),
                Tables\Columns\TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'planifie' => 'gray',
                        'en_salle_attente' => 'warning',
                        'en_consultation' => 'info',
                        'termine' => 'success',
                        'annule' => 'danger',
                    }),
                Tables\Columns\TextColumn::make('motif')->label('Motif'),
            ])
            ->actions([
                // Bouton rapide pour faire entrer le patient chez le médecin :
                Tables\Actions\Action::make('appeler')
                    ->label('Appeler')
                    ->icon('heroicon-o-megaphone')
                    ->color('info')
                    ->visible(fn (RendezVous $record) => $record->statut === 'en_salle_attente')
                    ->action(fn (RendezVous $record) => $record->update(['statut' => 'en_consultation'])),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRendezVouses::route('/'),
            'create' => Pages\CreateRendezVous::route('/create'),
            'edit' => Pages\EditRendezVous::route('/{record}/edit'),
        ];
    }
}
