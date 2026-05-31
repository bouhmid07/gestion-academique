<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    protected $fillable = [
        'etudiant_id', 'cours_id', 'note_td', 'note_exam', 'note_finale'
    ];

    protected $casts = [
        'note_td'     => 'decimal:2',
        'note_exam'   => 'decimal:2',
        'note_finale' => 'decimal:2',
    ];

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function cours(): BelongsTo
    {
        return $this->belongsTo(Cours::class);
    }
}
