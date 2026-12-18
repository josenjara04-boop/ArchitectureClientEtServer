<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formateur extends Model
{
    protected $fillable = ['nom', 'prenom', 'email', 'specialite'];

    public function cours()
    {
        return $this->hasMany(Cours::class);
    }
}
