<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MerchController extends Controller
{
    public function mostrar()
    {
        return view('merch.formulario');
    }

    public function procesar(Request $request)
    {
        // lógica para procesar el formulario
        return redirect()->route('merch.mostrar')->with('success', 'Formulario enviado correctamente.');
    }
}
?>