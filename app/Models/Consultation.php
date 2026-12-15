<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Consultation extends Model
{
    protected $fillable = [
        'cabinet_id', 'patient_id', 'medecin_id', 'rendez_vous_id',
        'date_consultation', 'motif', 'examen_clinique', 'diagnostic',
        'notes_privees', 'montant_total', 'part_patient', 'part_cnam',
        'mode_paiement', 'cnam_rembourse',
    ];

    protected $casts = [
        'date_consultation' => 'datetime',
        'cnam_rembourse' => 'boolean',
    ];

    public function cabinet(): BelongsTo
    {
        return $this->belongsTo(Cabinet::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function medecin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'medecin_id');
    }

    public function ordonnance(): HasOne
    {
        return $this->hasOne(Ordonnance::class);
    }
}