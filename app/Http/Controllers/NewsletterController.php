<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ], [
            'email.required' => 'El email es obligatorio.',
            'email.email'    => 'Ingresa un email válido.',
        ]);

        $subscriber = NewsletterSubscriber::firstOrCreate(
            ['email' => $request->email],
            ['activo' => true]
        );

        if (!$subscriber->wasRecentlyCreated && $subscriber->activo) {
            return response()->json([
                'success' => false,
                'message' => 'Este email ya está suscrito al newsletter.',
            ]);
        }

        if (!$subscriber->wasRecentlyCreated && !$subscriber->activo) {
            $subscriber->update(['activo' => true]);
        }

        return response()->json([
            'success' => true,
            'message' => '¡Suscripción exitosa! Gracias por unirte.',
        ]);
    }
}
