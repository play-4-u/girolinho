<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class funcionario extends Model
{
    protected $fillable = [
        'nome',
        'email',
        'cargo',
    ];
    public function cnh()
    {
        return $this->hasOne(Cnh::class);
    } 
}
