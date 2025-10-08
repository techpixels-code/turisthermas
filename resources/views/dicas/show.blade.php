@extends('layouts.app')

@section('title', $post->titulo . ' - TurisThermas')
@section('description', $post->resumo)
@section('og_title', $post->titulo . ' - TurisThermas')
@section('og_description', $post->resumo)
@section('og_image', $post->imagem_destaque ? asset('storage/' . $post->imagem_destaque) : asset('images/og-image.jpg'))

@section('content')
<!-- Hero Section -->
<section class="relative h-96 flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-black/50 to-black/30 z-10"></div>
    <img src="{{ $post->imagem_destaque ? asset('storage/' . $post->imagem_destaque) : asset('images/hero-water-park.jpg') }}" 
         alt="{{ $post->titulo }}" 
         class="absolute inset-0 w-full h-full object-cover">
    
    <div class="relative z-20 text-center text-white px-4 max-w-4xl mx-auto">
        <h1 class="text-4xl md:text-5xl font-bold font-montserrat mb-4">
            {{ $post->titulo }}
        </h1>
        
        <div class="flex items-center justify-center space-x-4 text-lg">
            <span>Por {{ $post->autor }}</span>
            <span>•</span>
            <span>{{ $post->created_at->format('d/m/Y') }}</span>
        </div>
    </div>
</section>

<!-- Conteúdo do Post -->
<section class="py-16 bg-bege-fundo">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Resumo -->
            <div class="bg-white rounded-2xl p-8 mb-8 shadow-md">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Resumo</h2>
                <p class="text-lg text-gray-700 leading-relaxed">
                    {{ $post->resumo }}
                </p>
            </div>

            <!-- Conteúdo Principal -->
            <div class="bg-white rounded-2xl p-8 shadow-md">
                <div class="prose max-w-none">
                    <div class="text-gray-800 leading-relaxed">
                        {!! nl2br(e($post->conteudo)) !!}
                    </div>
                </div>
            </div>

            <!-- Compartilhar -->
            <div class="mt-8 text-center">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Compartilhe esta dica!</h3>
                <div class="flex justify-center space-x-4">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" 
                       target="_blank"
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-smooth">
                        Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->titulo) }}" 
                       target="_blank"
                       class="bg-blue-400 text-white px-4 py-2 rounded-lg hover:bg-blue-500 transition-smooth">
                        Twitter
                    </a>
                    <a href="https://wa.me/?text={{ urlencode($post->titulo . ' - ' . request()->url()) }}" 
                       target="_blank"
                       class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-smooth">
                        WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Posts Relacionados -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 mb-12 font-montserrat">
            Mais Dicas para Você
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
            $postsRelacionados = \App\Models\Post::where('id', '!=', $post->id)->latest()->take(3)->get();
            @endphp
            
            @foreach($postsRelacionados as $postRelacionado)
                <x-post-card :post="$postRelacionado" />
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('posts.index') }}" class="btn-primary text-lg px-8 py-4">
                Ver Todas as Dicas
            </a>
        </div>
    </div>
</section>

<!-- CTA Final -->
<section class="py-16 bg-verde-principal">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-6 font-montserrat">
            Gostou das nossas dicas?
        </h2>
        <p class="text-xl text-white mb-8">
            Entre em contato conosco para planejar sua viagem perfeita em Olímpia!
        </p>
        <a href="https://wa.me/5511992601207?text=Olá! Gostaria de mais informações sobre turismo em Olímpia." 
           target="_blank"
           class="btn-secondary text-lg px-8 py-4">
            Fale Conosco
        </a>
    </div>
</section>
@endsection
