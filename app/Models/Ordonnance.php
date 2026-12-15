<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ordonnance extends Model
{
    protected $fillable = [
        'cabinet_id',
        'consultation_id',
        'patient_id',
        'date_ordonnance',
        'medicaments',
        'recommandations',
    ];

    protected $casts = [
        'date_ordonnance' => 'date',
        'medicaments' => 'array',
    ];

    public function cabinet(): BelongsTo
    {
        return $this->belongsTo(Cabinet::class);
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
