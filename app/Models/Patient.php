<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    protected $fillable = [
        'cabinet_id', 'nom', 'prenom', 'cin', 'date_naissance',
        'sexe', 'telephone', 'adresse', 'type_couverture',
        'identifiant_cnam', 'groupe_sanguin', 'allergies', 'antecedents',
    ];

    protected $casts = [
        'date_naissance' => 'date',
    ];

    public function getNomCompletAttribute(): string
    {
        return "{$this->nom} {$this->prenom}";
    }

    public function cabinet(): BelongsTo
    {
        return $this->belongsTo(Cabinet::class);
    }

    public function rendezVous(): HasMany
    {
        return $this->hasMany(RendezVous::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }
}