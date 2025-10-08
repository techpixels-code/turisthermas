@extends('layouts.app')

@section('title', 'Dicas de Turismo em Olímpia - TurisThermas')
@section('description', 'Descubra as melhores dicas de turismo em Olímpia SP. Restaurantes, atrações, souveniarias e muito mais para sua viagem perfeita!')

@section('content')
<!-- Hero Section -->
<section class="relative h-96 flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-black/50 to-black/30 z-10"></div>
    <img src="{{ asset('images/hero-water-park.jpg') }}" 
         alt="Dicas de Turismo em Olímpia" 
         class="absolute inset-0 w-full h-full object-cover">
    
    <div class="relative z-20 text-center text-white px-4 max-w-4xl mx-auto">
        <h1 class="text-4xl md:text-5xl font-bold font-montserrat mb-4">
            DICAS DE TURISMO COM A <span class="text-laranja-destaque">CURADORIA</span> DA TURIS THERMAS
        </h1>
        
        <p class="text-lg md:text-xl">
            Faça a melhor viagem com nossas dicas fantásticas. Melhores restaurantes, 
            souveniarias ou bares. Para você não precisar se preocupar com nada.
        </p>
    </div>
</section>

<!-- Grid de Posts -->
<section class="py-16 bg-bege-fundo bg-pattern">
    <div class="container mx-auto px-4">
        @if($posts->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($posts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>
            
            <!-- Paginação -->
            <div class="mt-12">
                {{ $posts->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Nenhuma dica disponível no momento</h3>
                <p class="text-gray-600">Estamos preparando conteúdo exclusivo para você em breve!</p>
            </div>
        @endif
    </div>
</section>

<!-- CTA Final -->
<section class="py-16 bg-verde-principal">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-6 font-montserrat">
            Precisa de mais informações?
        </h2>
        <p class="text-xl text-white mb-8">
            Nossa equipe está pronta para ajudar você a planejar sua viagem perfeita
        </p>
        <a href="https://wa.me/5511992601207?text=Olá! Gostaria de mais dicas sobre turismo em Olímpia." 
           target="_blank"
           class="btn-secondary text-lg px-8 py-4">
            Fale Conosco
        </a>
    </div>
</section>
@endsection
