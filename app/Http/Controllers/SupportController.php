<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function index()
    {
        return view('pages.soporte');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'      => 'required|string|max:255',
            'email'       => 'required|email|max:255',
            'empresa'     => 'nullable|string|max:255',
            'asunto'      => 'required|string|max:255',
            'descripcion' => 'required|string|min:10|max:5000',
            'prioridad'   => 'required|in:baja,media,alta,critica',
            'canal'       => 'required|in:chat,email,telefono,ticket',
        ], [
            'nombre.required'      => 'El nombre es obligatorio.',
            'email.required'       => 'El email es obligatorio.',
            'asunto.required'      => 'El asunto es obligatorio.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.min'      => 'La descripción debe tener al menos 10 caracteres.',
        ]);

        $ticket = SupportTicket::create($validated);

        return response()->json([
            'success' => true,
            'message' => "Ticket #{$ticket->codigo} creado exitosamente. Te contactaremos pronto.",
            'codigo'  => $ticket->codigo,
        ]);
    }
}
