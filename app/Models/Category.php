<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // L'Khana li msmou7 n3mrouha
    protected $fillable = ['name'];

    // Catégorie fiha bzaf dyal l'événements
    public function events()
    {
        return $this->hasMany(Event::class);
    }
}