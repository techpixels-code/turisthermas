@props(['pacote'])

<div class="card hover-scale">
    <!-- Imagem do Pacote -->
    <div class="relative">
        <img src="{{ $pacote->imagem_principal ? asset('storage/' . $pacote->imagem_principal) : asset('images/placeholder-resort.jpg') }}" 
             alt="{{ $pacote->nome }}" 
             class="card-image">
        
        <!-- Tag de Duração -->
        <div class="absolute top-4 right-4 bg-verde-principal text-white px-3 py-1 rounded-full text-sm font-medium">
            {{ $pacote->duracao }}
        </div>
    </div>

    <!-- Conteúdo do Card -->
    <div class="p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-3 line-clamp-2">
            {{ $pacote->nome }}
        </h3>
        
        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
            {{ $pacote->descricao_curta }}
        </p>

        <!-- Informações de Pagamento -->
        <div class="space-y-2 mb-4">
            <p class="text-xs text-gray-500">10x no cartão</p>
            <p class="font-bold text-gray-800">Consulte valores</p>
            <p class="text-xs text-gray-500">café da manhã e jantar</p>
        </div>

        <!-- Botão Ver Mais -->
        <div class="flex justify-end">
            <a href="{{ route('resorts.show', $pacote->slug) }}" 
               class="btn-secondary flex items-center space-x-2">
                <span>Ver mais</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</div>
