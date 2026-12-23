<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function atualizar(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:120',
            'telefone' => 'nullable|string|max:20',
        ]);

        $request->user()->update($request->all());

        return back();
    }
}
