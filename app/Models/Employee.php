<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'poste',
        'departement',
        'telephone',
    ];

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
