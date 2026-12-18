<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $fillable = ['matricule', 'nom', 'prenom', 'email'];

    public function cours()
    {
        return $this->belongsToMany(Cours::class, 'enrollments')
            ->withPivot('date_inscription', 'status', 'payment_status', 'note')
            ->withTimestamps();
    }
}
