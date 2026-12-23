<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User;

class Cliente extends User
{
    protected $fillable = ['nome', 'email', 'telefone', 'password', 'admin'];

    protected $hidden = ['password'];
}
