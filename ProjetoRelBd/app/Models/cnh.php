<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cnh extends Model
{
    protected $fillable = [
        'numero',
        'validade',
        'categoria',
        'orgao_emissor',
        'funcionario_id',
    ];

    public function funcionario()
    {
        return $this->belongsTo(funcionario::class);
    }
}
