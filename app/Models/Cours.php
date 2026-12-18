<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    protected $table = 'cours';

    protected $fillable = ['titre', 'description', 'duree_heures', 'formateur_id'];

    public function formateur()
    {
        return $this->belongsTo(Formateur::class);
    }

    public function etudiants()
    {
        return $this->belongsToMany(Etudiant::class, 'enrollments')
            ->withPivot('date_inscription', 'status', 'payment_status', 'note')
            ->withTimestamps();
    }
}
