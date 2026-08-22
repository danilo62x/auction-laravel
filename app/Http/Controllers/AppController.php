<?php

namespace App\Http\Controllers;

use App\Support\AuData;
use Illuminate\View\View;

class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Visão geral']);
    }

    public function auctions(): View
    {
        return view('pages.app.auctions', ['pageTitle' => 'Pregões']);
    }

    public function lots(): View
    {
        return view('pages.app.lots', ['pageTitle' => 'Lotes']);
    }

    public function lotEditor(string $id): View
    {
        $lot = AuData::lotById((int) $id);

        return view('pages.app.lot-editor', [
            'pageTitle' => $lot ? $lot['title'] : 'Editor de lote',
            'lotId' => (int) $id,
        ]);
    }

    public function awards(): View
    {
        return view('pages.app.awards', ['pageTitle' => 'Arremates']);
    }

    public function bidders(): View
    {
        return view('pages.app.bidders', ['pageTitle' => 'Participantes']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
