<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormularioController extends Controller
{
    //
}
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormularioController extends Controller
{
    public function mostrar()
    {
        return view('merch.formulario');
    }

    public function procesar(Request $request)
    {
        // Validar y procesar datos
        $datos = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'comment' => 'nullable|string',
            'gender' => 'required|in:female,male,other'
        ]);

        // Guardar, enviar por mail o procesar a gusto
        return back()->with('success', '¡Gracias por tu pedido!');
    }
}
