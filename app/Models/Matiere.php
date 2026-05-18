<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Matiere extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom_matiere',
        'description',
        'filiere',
        'annee',
    ];

    public function seances()
    {
        return $this->hasMany(Seance::class);
    }

    public function liensVideos()
    {
        return $this->hasMany(LienVideo::class);
    }

    public function scopeFiliere($query, $filiere)
    {
        return $query->where('filiere', $filiere);
    }
}
