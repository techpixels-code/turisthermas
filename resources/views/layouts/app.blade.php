<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'TurisThermas - Operadora Oficial do Thermas dos Laranjais')</title>
    <meta name="description" content="@yield('description', 'Descubra os melhores resorts em Olímpia SP. Pacotes com hospedagem, café da manhã e ingressos para Thermas dos Laranjais. Até 10x no cartão!')">
    <meta name="keywords" content="olímpia, resorts, termas dos laranjais, hot beach park, hospedagem, pacotes turísticos">
    
    <!-- Open Graph -->
    <meta property="og:title" content="@yield('og_title', 'TurisThermas - Operadora Oficial do Thermas dos Laranjais')">
    <meta property="og:description" content="@yield('og_description', 'Descubra os melhores resorts em Olímpia SP. Pacotes com hospedagem, café da manhã e ingressos para Thermas dos Laranjais.')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-image.jpg'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Montserrat:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    
    @stack('styles')
</head>
<body class="font-inter bg-bege-fundo">
    <!-- Header -->
    <x-header />

    <!-- Conteúdo Principal -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <x-footer />

    <!-- WhatsApp Flutuante -->
    <x-whatsapp-float />

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
    @stack('scripts')
</body>
</html>