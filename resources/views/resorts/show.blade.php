@extends('layouts.app')

@section('title', $pacote->nome . ' - TurisThermas')
@section('description', $pacote->descricao_curta)
@section('og_title', $pacote->nome . ' - TurisThermas')
@section('og_description', $pacote->descricao_curta)
@section('og_image', $pacote->imagem_principal ? asset('storage/' . $pacote->imagem_principal) : asset('images/og-image.jpg'))

@section('content')
<!-- Hero Section -->
<section class="relative h-96 flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-black/50 to-black/30 z-10"></div>
    <img src="{{ $pacote->imagem_principal ? asset('storage/' . $pacote->imagem_principal) : asset('images/hero-water-park.jpg') }}" 
         alt="{{ $pacote->nome }}" 
         class="absolute inset-0 w-full h-full object-cover">
    
    <div class="relative z-20 text-center text-white px-4 max-w-4xl mx-auto">
        <h1 class="text-4xl md:text-5xl font-bold font-montserrat mb-4">
            {{ $pacote->nome }}
        </h1>
        <p class="text-xl text-laranja-destaque font-bold">
            {{ $pacote->cidade }}, {{ $pacote->estado }}
        </p>
    </div>
</section>

<!-- Informações do Resort -->
<section class="py-16 bg-bege-fundo bg-pattern">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Informações Principais -->
                <div class="lg:w-2/3">
                    <!-- Endereço -->
                    <div class="flex items-center mb-6">
                        <svg class="w-6 h-6 text-verde-principal mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-verde-principal font-medium">{{ $pacote->endereco }}</span>
                    </div>

                    <!-- Descrição -->
                    <div class="prose max-w-none mb-8">
                        <p class="text-lg text-gray-700 leading-relaxed">
                            {{ $pacote->descricao_completa }}
                        </p>
                    </div>
                </div>

                <!-- WhatsApp Button -->
                <div class="lg:w-1/3">
                    <div class="sticky top-24">
                        <a href="https://wa.me/5511992601207?text=Olá! Gostaria de mais informações sobre {{ urlencode($pacote->nome) }}." 
                           target="_blank"
                           class="bg-green-500 text-white px-6 py-4 rounded-2xl font-medium transition-smooth hover:bg-green-600 hover-lift flex items-center justify-center space-x-2 w-full">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.367 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                            </svg>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Galeria de Fotos -->
@if($pacote->galeria && count($pacote->galeria) > 0)
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 mb-12 font-montserrat">
            GALERIA DE FOTOS
        </h2>
        
        <div class="swiper gallery-swiper">
            <div class="swiper-wrapper">
                @foreach($pacote->galeria as $imagem)
                <div class="swiper-slide">
                    <div class="relative rounded-2xl overflow-hidden shadow-md">
                        <img src="{{ asset('storage/' . $imagem) }}" 
                             alt="{{ $pacote->nome }}" 
                             class="w-full h-64 object-cover">
                    </div>
                </div>
                @endforeach
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>
@endif

<!-- CTA Button -->
<section class="py-8 bg-verde-principal">
    <div class="container mx-auto px-4 text-center">
        <a href="https://wa.me/5511992601207?text=Olá! Gostaria de mais informações sobre {{ urlencode($pacote->nome) }}." 
           target="_blank"
           class="bg-white text-verde-principal px-8 py-4 rounded-2xl font-medium transition-smooth hover:bg-gray-100 hover-lift text-lg">
            Fale com um de nossos especialistas!
        </a>
    </div>
</section>

<!-- Estrutura e Lazer -->
@if($pacote->estrutura_lazer)
<section class="py-16 bg-bege-fundo">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4 font-montserrat">
                ESTRUTURA E LAZER
            </h2>
            <div class="w-24 h-1 bg-laranja-destaque mb-8"></div>
            
            <h3 class="text-2xl font-bold text-gray-800 mb-6">Lazer para Todos os Gostos</h3>
            
            <div class="prose max-w-none">
                <div class="text-gray-700 leading-relaxed">
                    {!! nl2br(e($pacote->estrutura_lazer)) !!}
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Gastronomia -->
@if($pacote->gastronomia)
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4 font-montserrat">
                GASTRONOMIA DE QUALIDADE
            </h2>
            <div class="w-24 h-1 bg-laranja-destaque mb-8"></div>
            
            <div class="prose max-w-none">
                <div class="text-gray-700 leading-relaxed">
                    {!! nl2br(e($pacote->gastronomia)) !!}
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Acomodações -->
@if($pacote->acomodacoes)
<section class="py-16 bg-bege-fundo">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4 font-montserrat">
                ACOMODAÇÕES
            </h2>
            <div class="w-24 h-1 bg-laranja-destaque mb-8"></div>
            
            <div class="prose max-w-none">
                <div class="text-gray-700 leading-relaxed">
                    {!! nl2br(e($pacote->acomodacoes)) !!}
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Horários -->
@if($pacote->horarios)
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4 font-montserrat">
                HORÁRIOS
            </h2>
            <div class="w-24 h-1 bg-laranja-destaque mb-8"></div>
            
            <div class="prose max-w-none">
                <div class="text-gray-700 leading-relaxed">
                    {!! nl2br(e($pacote->horarios)) !!}
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- CTA Button -->
<section class="py-8 bg-verde-principal">
    <div class="container mx-auto px-4 text-center">
        <a href="https://wa.me/5511992601207?text=Olá! Gostaria de mais informações sobre {{ urlencode($pacote->nome) }}." 
           target="_blank"
           class="bg-white text-verde-principal px-8 py-4 rounded-2xl font-medium transition-smooth hover:bg-gray-100 hover-lift text-lg">
            Fale com um de nossos especialistas!
        </a>
    </div>
</section>

<!-- Veja Outras Opções -->
@if($outrosPacotes->count() > 0)
<section class="py-16 bg-laranja-destaque">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-white mb-12 font-montserrat">
            VEJA OUTRAS OPÇÕES
        </h2>
        
        <div class="swiper other-resorts-swiper">
            <div class="swiper-wrapper">
                @foreach($outrosPacotes as $outroPacote)
                <div class="swiper-slide">
                    <div class="card">
                        <div class="relative">
                            <img src="{{ $outroPacote->imagem_principal ? asset('storage/' . $outroPacote->imagem_principal) : asset('images/placeholder-resort.jpg') }}" 
                                 alt="{{ $outroPacote->nome }}" 
                                 class="card-image">
                            
                            <div class="absolute top-4 right-4 bg-verde-principal text-white px-3 py-1 rounded-full text-sm font-medium">
                                {{ $outroPacote->duracao }}
                            </div>
                        </div>

                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-3 line-clamp-2">
                                {{ $outroPacote->nome }}
                            </h3>
                            
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                {{ $outroPacote->descricao_curta }}
                            </p>

                            <div class="flex justify-end">
                                <a href="{{ route('resorts.show', $outroPacote->slug) }}" 
                                   class="btn-secondary">
                                    Ver mais
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gallery Swiper
    @if($pacote->galeria && count($pacote->galeria) > 0)
    new Swiper('.gallery-swiper', {
        slidesPerView: 1,
        spaceBetween: 30,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
            },
            1024: {
                slidesPerView: 3,
            },
        },
    });
    @endif

    // Other Resorts Swiper
    @if($outrosPacotes->count() > 0)
    new Swiper('.other-resorts-swiper', {
        slidesPerView: 1,
        spaceBetween: 30,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
            },
            1024: {
                slidesPerView: 3,
            },
        },
    });
    @endif
});
</script>
@endpush
