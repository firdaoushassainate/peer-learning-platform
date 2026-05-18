<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Seance extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'date_seance',
        'heure_seance',
        'duree',
        'lieu',
        'statut',
        'user_id',
        'matiere_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }


    public function demandesSeances()
    {
        return $this->hasMany(DemandeSeance::class);
    }

    public function scopeActive($query)
    {
        return $query->where('statut', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('statut', 'expiree');
    }

    public function scopeAnnulee($query)
    {
        return $query->where('statut', 'annulee');
    }
}
