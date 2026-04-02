<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    use HasFactory;

    protected $table = 'utilisateurs';

   protected $fillable = [
    'nom',
    'prenom',
    'email',
    'password',
    'telephone',
    'actif',
    'google_id',  // ← ajouter
    'avatar',     // ← ajouter
];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
        'actif'    => 'boolean',
    ];
}
