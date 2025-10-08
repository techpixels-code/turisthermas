@props(['post'])

<div class="card hover-scale">
    <!-- Imagem do Post -->
    <div class="relative">
        <img src="{{ $post->imagem_destaque ? asset('storage/' . $post->imagem_destaque) : asset('images/placeholder-blog.jpg') }}" 
             alt="{{ $post->titulo }}" 
             class="card-image">
    </div>

    <!-- Conteúdo do Card -->
    <div class="p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-3 line-clamp-2">
            {{ $post->titulo }}
        </h3>
        
        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
            {{ $post->resumo }}
        </p>

        <!-- Data e Autor -->
        <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
            <span>{{ $post->created_at->format('d/m/Y') }}</span>
            <span>Por {{ $post->autor }}</span>
        </div>

        <!-- Botão Ler Mais -->
        <div class="flex justify-end">
            <a href="{{ route('posts.show', $post->slug) }}" 
               class="btn-primary flex items-center space-x-2">
                <span>Ler mais</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</div>
