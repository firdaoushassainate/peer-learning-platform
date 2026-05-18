<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LienVideo extends Model
{
    use HasFactory;

    protected $table = 'liens_videos';

    protected $fillable = [
        'titre',
        'lien',
        'matiere_id',
    ];

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }
}
