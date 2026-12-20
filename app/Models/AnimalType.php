<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnimalType extends Model
{
    protected $fillable = ['name'];

    public function breeds()
    {
        return $this->hasMany(AnimalBreed::class);
    }
}
