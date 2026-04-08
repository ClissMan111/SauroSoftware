<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = SupportTicket::latest();

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        if ($request->filled('prioridad')) {
            $query->where('prioridad', $request->prioridad);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('codigo', 'like', "%$s%")
                  ->orWhere('nombre', 'like', "%$s%")
                  ->orWhere('email',  'like', "%$s%")
                  ->orWhere('asunto', 'like', "%$s%");
            });
        }

        $tickets = $query->paginate(15)->withQueryString();
        return view('admin.tickets.index', compact('tickets'));
    }

    public function show(SupportTicket $ticket)
    {
        return view('admin.tickets.show', compact('ticket'));
    }

    public function update(Request $request, SupportTicket $ticket)
    {
        $request->validate([
            'estado'   => 'required|in:abierto,en_proceso,resuelto,cerrado',
            'prioridad'=> 'required|in:baja,media,alta,critica',
        ]);
        $ticket->update($request->only('estado', 'prioridad'));
        return back()->with('success', 'Ticket actualizado correctamente.');
    }

    public function destroy(SupportTicket $ticket)
    {
        $ticket->delete();
        return redirect()->route('admin.tickets.index')
            ->with('success', 'Ticket eliminado.');
    }
}
