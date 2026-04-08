<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::latest();

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nombre', 'like', "%$s%")
                  ->orWhere('email',  'like', "%$s%")
                  ->orWhere('asunto', 'like', "%$s%");
            });
        }

        $contacts = $query->paginate(15)->withQueryString();
        return view('admin.contacts.index', compact('contacts'));
    }

    public function show(Contact $contact)
    {
        // Marcar como visto si estaba "nuevo"
        if ($contact->estado === 'nuevo') {
            $contact->update(['estado' => 'en_proceso']);
        }
        return view('admin.contacts.show', compact('contact'));
    }

    public function updateEstado(Request $request, Contact $contact)
    {
        $request->validate(['estado' => 'required|in:nuevo,en_proceso,respondido,cerrado']);
        $contact->update(['estado' => $request->estado]);
        return back()->with('success', 'Estado actualizado correctamente.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('admin.contacts.index')
            ->with('success', 'Mensaje eliminado.');
    }
}
