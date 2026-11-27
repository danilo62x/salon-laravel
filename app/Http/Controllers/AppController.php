<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Painel']);
    }

    public function agenda(): View
    {
        return view('pages.app.agenda', ['pageTitle' => 'Agenda']);
    }

    public function commands(): View
    {
        return view('pages.app.commands', ['pageTitle' => 'Comandas']);
    }

    public function services(): View
    {
        return view('pages.app.services', ['pageTitle' => 'Serviços']);
    }

    public function professionals(): View
    {
        return view('pages.app.professionals', ['pageTitle' => 'Profissionais']);
    }

    public function clients(): View
    {
        return view('pages.app.clients', ['pageTitle' => 'Clientes']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
