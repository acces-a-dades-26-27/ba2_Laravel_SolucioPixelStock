<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    protected $table = 'categories';
    protected $fillable = ['nom'];

    public function productes(): HasMany
    {
        return $this->hasMany(Producte::class);
    }
}
