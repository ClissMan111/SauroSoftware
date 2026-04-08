<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contacto');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'     => 'required|string|max:255',
            'empresa'    => 'nullable|string|max:255',
            'email'      => 'required|email|max:255',
            'telefono'   => 'required|string|max:50',
            'asunto'     => 'required|string|max:100',
            'presupuesto'=> 'nullable|string|max:50',
            'mensaje'    => 'required|string|min:10|max:5000',
        ], [
            'nombre.required'   => 'El nombre es obligatorio.',
            'email.required'    => 'El email es obligatorio.',
            'email.email'       => 'El email no tiene un formato válido.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'asunto.required'   => 'El asunto es obligatorio.',
            'mensaje.required'  => 'El mensaje es obligatorio.',
            'mensaje.min'       => 'El mensaje debe tener al menos 10 caracteres.',
        ]);

        Contact::create($validated);

        return response()->json([
            'success' => true,
            'message' => '¡Mensaje enviado con éxito! Te contactaremos pronto.',
        ]);
    }
}
