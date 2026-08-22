<?php

namespace App\Http\Controllers;

use App\Support\AuData;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['pageTitle' => null]);
    }

    public function auctions(): View
    {
        return view('pages.auctions', ['pageTitle' => 'Pregões']);
    }

    public function auction(string $slug): View
    {
        $auction = AuData::auctionBySlug($slug);

        return view('pages.auction', [
            'pageTitle' => $auction ? $auction['title'] : 'Pregão não encontrado',
            'slug' => $slug,
        ]);
    }

    public function lot(string $slug): View
    {
        $lot = AuData::lotBySlug($slug);

        return view('pages.lot', [
            'pageTitle' => $lot ? $lot['title'] : 'Lote não encontrado',
            'slug' => $slug,
        ]);
    }

    public function myBids(): View
    {
        return view('pages.my-bids', ['pageTitle' => 'Meus lances']);
    }

    public function howItWorks(): View
    {
        return view('pages.how-it-works', ['pageTitle' => 'Como funciona']);
    }
}
