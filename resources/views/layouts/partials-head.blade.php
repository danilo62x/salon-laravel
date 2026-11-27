{{-- Shared <head> contents + window.SL bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Salão — Agenda & Comandas</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors salon/react src/data + stores).
    window.SL = {
        services: @json(\App\Support\SlData::services()),
        professionals: @json(\App\Support\SlData::professionals()),
        products: @json(\App\Support\SlData::products()),
        appointments: @json(\App\Support\SlData::appointments()),
        commands: @json(\App\Support\SlData::commands()),
        clients: @json(\App\Support\SlData::clients()),
        categories: @json(\App\Support\SlData::categories()),
        user: @json(session('user')),
    };
</script>
@stack('head')
