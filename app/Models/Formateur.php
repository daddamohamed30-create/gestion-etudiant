<?php


// app/Models/Formateur.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formateur extends Model
{
    use HasFactory;
    // User::factory()->count(10)->create();

    protected $fillable = ['nom', 'prenom', 'email'];

    public function etudiants()
    {
        return $this->hasMany(Etudiant::class);
    }
}
