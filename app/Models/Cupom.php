<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cupom extends Model
{
    protected $table = 'cupons';

    protected $fillable = ['codigo', 'tipo', 'valor', 'limite_usos', 'usos', 'expira_em'];

    protected $casts = ['expira_em' => 'datetime'];
}
