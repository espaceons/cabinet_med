<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConsultationResource\Pages;
use App\Models\Consultation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ConsultationResource extends Resource
{
    protected static ?string $model = Consultation::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationLabel = 'Consultations & Caisse';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Détails de la Consultation')->schema([
                Forms\Components\Select::make('cabinet_id')
                    ->relationship('cabinet', 'nom')
                    ->required()
                    ->default(1),
                Forms\Components\Select::make('medecin_id')
                    ->relationship('medecin', 'name')
                    ->label('Médecin')
                    ->required()
                    ->default(fn () => auth()->id()),
                Forms\Components\Select::make('patient_id')
                    ->relationship('patient', 'nom')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nom} {$record->prenom}")
                    ->searchable(['nom', 'prenom', 'telephone'])
                    ->preload()
                    ->label('Patient')
                    ->required(),
                Forms\Components\DateTimePicker::make('date_consultation')
                    ->label('Date')
                    ->default(now())
                    ->required(),
                Forms\Components\TextInput::make('motif')
                    ->label('Motif')
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('examen_clinique')
                    ->label('Examen clinique & constantes (Tension, Poids, Température)')
                    ->rows(3),
                Forms\Components\Textarea::make('diagnostic')
                    ->label('Diagnostic')
                    ->rows(3),
            ])->columns(2),

            Forms\Components\Section::make('Ordonnance Médicale')->relationship('ordonnance')->schema([
                Forms\Components\Hidden::make('cabinet_id')->default(1),
                Forms\Components\Hidden::make('patient_id')->default(fn (Forms\Get $get) => $get('../../patient_id')),
                Forms\Components\DatePicker::make('date_ordonnance')
                    ->label('Date de l\'ordonnance')
                    ->default(now())
                    ->required(),
                Forms\Components\Repeater::make('medicaments')
                    ->label('Liste des médicaments')
                    ->schema([
                        Forms\Components\TextInput::make('nom')->label('Médicament / Dosage')->required(),
                        Forms\Components\TextInput::make('posologie')->label('Posologie (ex: 1 cp x 3/j)')->required(),
                        Forms\Components\TextInput::make('duree')->label('Durée (ex: 7 jours)')->required(),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('recommandations')
                    ->label('Recommandations / Analyses complémentaires')
                    ->columnSpanFull(),
            ]),

            Forms\Components\Section::make('Honoraires & Suivi CNAM (en TND)')->schema([
                Forms\Components\TextInput::make('montant_total')
                    ->label('Montant Total (TND)')
                    ->numeric()
                    ->default(60.000),
                Forms\Components\TextInput::make('part_patient')
                    ->label('Part payée par le patient (TND)')
                    ->numeric()
                    ->default(60.000),
                Forms\Components\TextInput::make('part_cnam')
                    ->label('Part CNAM / Tiers-payant (TND)')
                    ->numeric()
                    ->default(0.000),
                Forms\Components\Select::make('mode_paiement')
                    ->label('Mode de paiement')
                    ->options([
                        'especes' => 'Espèces',
                        'cheque' => 'Chèque',
                        'carte' => 'Carte Bancaire (TPE)',
                        'gratuit' => 'Contrôle Gratuit',
                        'impaye' => 'Crédit / Impayé',
                    ])
                    ->default('especes'),
                Forms\Components\Toggle::make('cnam_rembourse')
                    ->label('Dossier CNAM réglé / remboursé'),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('date_consultation', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('date_consultation')->label('Date')->dateTime('d/m/Y H:i')->sortable(),
                Tables\Columns\TextColumn::make('patient.nom_complet')->label('Patient')->searchable(['nom', 'prenom']),
                Tables\Columns\TextColumn::make('diagnostic')->label('Diagnostic')->limit(30),
                Tables\Columns\TextColumn::make('montant_total')->label('Total (TND)')->money('TND'),
                Tables\Columns\TextColumn::make('mode_paiement')->label('Paiement')->badge(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListConsultations::route('/'),
            'create' => Pages\CreateConsultation::route('/create'),
            'edit' => Pages\EditConsultation::route('/{record}/edit'),
        ];
    }
}
