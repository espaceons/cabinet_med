<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PatientResource\Pages;
use App\Models\Patient;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PatientResource extends Resource
{
    protected static ?string $model = Patient::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Patients';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Identité du Patient')->schema([
                Forms\Components\Select::make('cabinet_id')
                    ->relationship('cabinet', 'nom')
                    ->label('Cabinet')
                    ->required()
                    ->default(1),
                Forms\Components\TextInput::make('nom')
                    ->label('Nom')
                    ->required(),
                Forms\Components\TextInput::make('prenom')
                    ->label('Prénom')
                    ->required(),
                Forms\Components\TextInput::make('cin')
                    ->label('N° CIN')
                    ->maxLength(8),
                Forms\Components\DatePicker::make('date_naissance')
                    ->label('Date de naissance'),
                Forms\Components\Select::make('sexe')
                    ->label('Sexe')
                    ->options(['M' => 'Masculin', 'F' => 'Féminin']),
                Forms\Components\TextInput::make('telephone')
                    ->label('Téléphone')
                    ->tel()
                    ->required(),
                Forms\Components\TextInput::make('adresse')
                    ->label('Adresse'),
            ])->columns(2),

            Forms\Components\Section::make('Couverture Sociale & Dossier Médical')->schema([
                Forms\Components\Select::make('type_couverture')
                    ->label('Régime de couverture')
                    ->options([
                        'prive' => 'Privé (Sans prise en charge)',
                        'cnam_public' => 'CNAM - Filière Publique',
                        'cnam_remboursement' => 'CNAM - Remboursement',
                        'cnam_tiers_payant' => 'CNAM - Tiers Payant',
                        'assurance_privee' => 'Assurance Privée',
                    ])
                    ->default('prive')
                    ->required(),
                Forms\Components\TextInput::make('identifiant_cnam')
                    ->label('Identifiant Unique CNAM'),
                Forms\Components\Select::make('groupe_sanguin')
                    ->label('Groupe Sanguin')
                    ->options([
                        'A+' => 'A+', 'A-' => 'A-', 'B+' => 'B+', 'B-' => 'B-',
                        'AB+' => 'AB+', 'AB-' => 'AB-', 'O+' => 'O+', 'O-' => 'O-',
                    ]),
                Forms\Components\Textarea::make('allergies')
                    ->label('Allergies connues')
                    ->rows(2),
                Forms\Components\Textarea::make('antecedents')
                    ->label('Antécédents médicaux / chirurgicaux')
                    ->rows(3)
                    ->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom')->label('Nom')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('prenom')->label('Prénom')->searchable(),
                Tables\Columns\TextColumn::make('telephone')->label('Téléphone')->searchable(),
                Tables\Columns\TextColumn::make('cin')->label('CIN')->searchable(),
                Tables\Columns\TextColumn::make('type_couverture')
                    ->label('Couverture')
                    ->badge(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type_couverture')
                    ->label('Couverture')
                    ->options([
                        'prive' => 'Privé',
                        'cnam_remboursement' => 'CNAM Remboursement',
                        'cnam_tiers_payant' => 'CNAM Tiers Payant',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPatients::route('/'),
            'create' => Pages\CreatePatient::route('/create'),
            'edit' => Pages\EditPatient::route('/{record}/edit'),
        ];
    }
}
