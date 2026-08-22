{{-- <head> compartilhado + bootstrap de window.AU para todos os layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' · ' : '' }}Martelo — Leilões</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Dados canônicos compartilhados com os stores do Alpine
    // (espelha auction/react src/data + src/stores).
    window.AU = {
        categories: @json(\App\Support\AuData::categories()),
        auctioneers: @json(\App\Support\AuData::auctioneers()),
        auctions: @json(\App\Support\AuData::auctions()),
        lots: @json(\App\Support\AuData::lots()),
        bids: @json(\App\Support\AuData::bids()),
        autoBids: @json(\App\Support\AuData::autoBids()),
        bidders: @json(\App\Support\AuData::bidders()),
        awards: @json(\App\Support\AuData::awards()),
        seededAt: {{ \App\Support\AuData::nowMs() }},
        seedTtlMs: {{ \App\Support\AuData::SEED_TTL_MS }},
        visitorBidderId: {{ \App\Support\AuData::VISITOR_BIDDER_ID }},
        user: @json(session('user')),
        demo: { email: @json(\App\Support\MockUsers::DEMO_EMAIL), password: @json(\App\Support\MockUsers::DEMO_PASSWORD) },
    };
</script>
@stack('head')
