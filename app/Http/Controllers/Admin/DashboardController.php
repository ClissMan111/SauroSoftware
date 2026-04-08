<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Download;
use App\Models\NewsletterSubscriber;
use App\Models\SupportTicket;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'contacts_total'    => Contact::count(),
            'contacts_nuevos'   => Contact::where('estado', 'nuevo')->count(),
            'tickets_total'     => SupportTicket::count(),
            'tickets_abiertos'  => SupportTicket::where('estado', 'abierto')->count(),
            'downloads_total'   => Download::sum('descargas_count'),
            'downloads_activos' => Download::where('activo', true)->count(),
            'newsletter_total'  => NewsletterSubscriber::where('activo', true)->count(),
        ];

        $recent_contacts = Contact::latest()->take(5)->get();
        $recent_tickets  = SupportTicket::latest()->take(5)->get();

        // Descargas por mes (últimos 6 meses) — usando created_at como aproximación
        $downloads_by_month = Download::selectRaw('MONTH(created_at) as mes, SUM(descargas_count) as total')
            ->whereYear('created_at', now()->year)
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recent_contacts',
            'recent_tickets',
            'downloads_by_month'
        ));
    }
}
