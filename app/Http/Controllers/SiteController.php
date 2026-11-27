<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['pageTitle' => null]);
    }

    public function services(): View
    {
        return view('pages.services', ['pageTitle' => 'Serviços']);
    }

    public function professionals(): View
    {
        return view('pages.professionals', ['pageTitle' => 'Profissionais']);
    }

    public function booking(): View
    {
        return view('pages.booking', ['pageTitle' => 'Agendar']);
    }

    public function about(): View
    {
        return view('pages.about', ['pageTitle' => 'Sobre']);
    }

    public function contact(): View
    {
        return view('pages.contact', ['pageTitle' => 'Contato']);
    }
}
