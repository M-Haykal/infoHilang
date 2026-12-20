<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnimalBreed extends Model
{
    protected $fillable = ['animal_type_id', 'name'];

    public function animalType()
    {
        return $this->belongsTo(AnimalType::class);
    }
}
