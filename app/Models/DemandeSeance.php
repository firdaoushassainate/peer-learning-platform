<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DemandeSeance extends Model
{
    use HasFactory;

    protected $table = 'demandes';

    const STATUT_EN_ATTENTE = 'en_attente';
    const STATUT_ACCEPTEE   = 'acceptee';
    const STATUT_REFUSEE    = 'refusee';

    protected $fillable = [
        'sujet',
        'description',
        'date_demande',
        'statut_demande',
        'user_id',
        'seance_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seance()
    {
        return $this->belongsTo(Seance::class);
    }
}
