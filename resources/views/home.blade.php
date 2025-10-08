@extends('layouts.app')

@section('title', 'TurisThermas - Operadora Oficial do Thermas dos Laranjais')
@section('description', 'Descubra os melhores resorts em Olímpia SP. Pacotes com hospedagem, café da manhã e ingressos para Thermas dos Laranjais. Até 10x no cartão!')

@section('content')
<!-- Hero Section -->
<section class="relative h-screen flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-black/50 to-black/30 z-10"></div>
    <img src="{{ asset('images/hero-water-park.jpg') }}" 
         alt="Parque aquático em Olímpia" 
         class="absolute inset-0 w-full h-full object-cover blur-sm">
    
    <div class="relative z-20 text-center text-white px-4 max-w-4xl mx-auto">
        <h1 class="text-4xl md:text-6xl font-bold font-montserrat mb-6">
            VIVA DIAS <span class="text-laranja-destaque">INCRÍVEIS</span> EM OLÍMPIA!
        </h1>
        
        <p class="text-lg md:text-xl mb-8 max-w-3xl mx-auto">
            Pacotes com hospedagem + café da manhã e ingressos para o Thermas dos Laranjais ou Hot Beach Park. 
            Em até 10x no cartão. Diversão, conforto e economia em um só lugar!
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('resorts.index') }}" class="btn-primary">
                Ver Pacotes Olímpia
            </a>
            <a href="#" class="btn-secondary">
                Comprar Ingressos
            </a>
        </div>
    </div>
</section>

<!-- Barra de Destinos -->
<section class="py-8 bg-bege-fundo">
    <div class="container mx-auto px-4">
        <div class="flex overflow-x-auto space-x-6 pb-2">
            <span class="whitespace-nowrap text-sm text-gray-600">NOVAS GO</span>
            <span class="text-laranja-destaque">•</span>
            <span class="whitespace-nowrap text-sm text-gray-600">OLÍMPIA SP</span>
            <span class="text-laranja-destaque">•</span>
            <span class="whitespace-nowrap text-sm text-gray-600">SÃO PEDRO SP</span>
            <span class="text-laranja-destaque">•</span>
            <span class="whitespace-nowrap text-sm text-gray-600">CALDAS NOVAS GO</span>
            <span class="text-laranja-destaque">•</span>
            <span class="whitespace-nowrap text-sm text-gray-600">NOVAS GO</span>
            <span class="text-laranja-destaque">•</span>
            <span class="whitespace-nowrap text-sm text-gray-600">OLÍMPIA SP</span>
            <span class="text-laranja-destaque">•</span>
            <span class="whitespace-nowrap text-sm text-gray-600">SÃO PEDRO SP</span>
        </div>
    </div>
</section>

<!-- Promoções -->
<section class="py-16 bg-bege-fundo bg-pattern">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 mb-12 font-montserrat">
            PROMOÇÕES HOSPEDAGEM EM OLÍMPIA SP | ATÉ 10X NO CARTÃO
        </h2>
        
        <div class="swiper promo-swiper">
            <div class="swiper-wrapper">
                @foreach($pacotes as $pacote)
                <div class="swiper-slide">
                    <x-pacote-card :pacote="$pacote" />
                </div>
                @endforeach
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>

<!-- Por que escolher a TurisThermas -->
<section class="py-16 bg-bege-fundo">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 mb-12 font-montserrat">
            POR QUE ESCOLHER A TURISTHERMAS?
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <!-- Card 1 -->
            <div class="card text-center p-8">
                <div class="w-16 h-16 bg-verde-principal rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Planejamento personalizado</h3>
                <p class="text-gray-600">Criamos pacotes únicos para sua viagem dos sonhos</p>
            </div>

            <!-- Card 2 -->
            <div class="card text-center p-8 bg-laranja-destaque text-white">
                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-laranja-destaque" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-4">Atendimento humanizado e dedicado</h3>
                <p>Nossa equipe está sempre pronta para te ajudar</p>
            </div>

            <!-- Card 3 -->
            <div class="card text-center p-8">
                <div class="w-16 h-16 bg-verde-principal rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Curadoria Exclusiva</h3>
                <p class="text-gray-600">Selecionamos os melhores destinos e experiências</p>
            </div>
        </div>

        <!-- CTA Button -->
        <div class="text-center">
            <a href="#" class="btn-primary text-lg px-8 py-4">
                Fale com um de nossos especialistas!
            </a>
        </div>
    </div>
</section>

<!-- Melhores Resorts e Parques -->
<section class="relative py-16 bg-gradient-turisthermas">
    <div class="absolute inset-0 bg-black/20"></div>
    <img src="{{ asset('images/hero-water-park-2.jpg') }}" 
         alt="Parque aquático em Olímpia" 
         class="absolute inset-0 w-full h-full object-cover blur-sm">
    
    <div class="relative z-20 container mx-auto px-4">
        <div class="max-w-4xl">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6 font-montserrat">
                <span class="text-laranja-destaque">MELHORES RESORTS</span> E MELHORES PARQUES DE OLÍMPIA SP
            </h2>
            
            <p class="text-xl text-white">
                Tudo que você precisa em Olímpia SP: Hospedagens, Ingressos, Pacotes, Dicas | 
                TurisThermas - Operadora Oficial do Thermas dos Laranjais.
            </p>
        </div>
    </div>
</section>

<!-- Melhores Resorts - Pacotes -->
<section class="py-16 bg-bege-fundo">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 mb-12 font-montserrat">
            MELHORES RESORTS EM OLÍMPIA SP | ATÉ 10X CARTÃO E ACESSO THERMAS
        </h2>
        
        <div class="swiper resorts-swiper">
            <div class="swiper-wrapper">
                @foreach($pacotes as $pacote)
                <div class="swiper-slide">
                    <x-pacote-card :pacote="$pacote" />
                </div>
                @endforeach
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>

<!-- Quem Somos -->
<section class="py-16 bg-laranja-destaque">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="order-2 lg:order-1">
                <div class="bg-white/20 rounded-2xl p-12 text-center">
                    <div class="text-white text-2xl font-bold">FOTO DA EQUIPE</div>
                </div>
            </div>
            
            <div class="order-1 lg:order-2 text-white">
                <h2 class="text-4xl md:text-5xl font-bold mb-8 font-montserrat text-right">
                    QUEM SOMOS?
                </h2>
                
                <div class="space-y-6 text-lg">
                    <p>
                        A TurisThermas é uma empresa especializada em turismo em Olímpia, 
                        com anos de experiência no mercado e uma equipe dedicada a proporcionar 
                        experiências únicas e inesquecíveis.
                    </p>
                    <p>
                        Nossa missão é conectar você aos melhores destinos e resorts, 
                        oferecendo pacotes completos com hospedagem, alimentação e 
                        ingressos para os principais parques aquáticos da região.
                    </p>
                    <p>
                        Com atendimento personalizado e curadoria exclusiva, garantimos 
                        que sua viagem seja perfeita do início ao fim.
                    </p>
                </div>
                
                <div class="mt-8 text-right">
                    <a href="#" class="btn-outline bg-bege-fundo text-laranja-destaque border-bege-fundo hover:bg-white">
                        Fale com um de nossos especialistas!
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Depoimentos -->
<section class="py-16 bg-bege-fundo">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 mb-12 font-montserrat">
            CONHEÇA QUEM CONFIA
        </h2>
        
        <div class="swiper testimonials-swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="card p-6 max-w-md mx-auto">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold mr-4">
                                G
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Gabriel F. Ferreira</h4>
                                <div class="flex text-laranja-destaque">
                                    ★★★★★
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600">
                            "Experiência incrível! A TurisThermas cuidou de todos os detalhes da nossa viagem. 
                            Recomendo para quem busca qualidade e comodidade."
                        </p>
                    </div>
                </div>
                
                <div class="swiper-slide">
                    <div class="card p-6 max-w-md mx-auto">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold mr-4">
                                M
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Maria Silva</h4>
                                <div class="flex text-laranja-destaque">
                                    ★★★★★
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600">
                            "Atendimento excepcional! A equipe foi muito atenciosa e nos ajudou 
                            a escolher o pacote perfeito para nossa família."
                        </p>
                    </div>
                </div>
                
                <div class="swiper-slide">
                    <div class="card p-6 max-w-md mx-auto">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold mr-4">
                                J
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">João Santos</h4>
                                <div class="flex text-laranja-destaque">
                                    ★★★★★
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600">
                            "Melhor agência de turismo de Olímpia! Preços justos, 
                            atendimento de qualidade e pacotes completos."
                        </p>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- Dicas de Turismo -->
<section class="py-16 bg-bege-fundo">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 mb-4 font-montserrat">
            DICAS DE TURISMO COM A CURADORIA DA TURIS THERMAS
        </h2>
        
        <p class="text-center text-gray-600 mb-12 max-w-4xl mx-auto">
            Faça a melhor viagem com nossas dicas fantásticas. Melhores restaurantes, 
            souveniarias ou bares. Para você não precisar se preocupar com nada.
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            @foreach($posts as $post)
            <div class="card bg-laranja-destaque overflow-hidden">
                <img src="{{ $post->imagem_destaque ? asset('storage/' . $post->imagem_destaque) : asset('images/placeholder-blog.jpg') }}" 
                     alt="{{ $post->titulo }}" 
                     class="w-full h-48 object-cover">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-white mb-4 line-clamp-2">
                        {{ $post->titulo }}
                    </h3>
                    <a href="{{ route('posts.show', $post->slug) }}" 
                       class="btn-primary bg-verde-principal hover:bg-verde-secundario">
                        Ver mais
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center">
            <a href="{{ route('posts.index') }}" class="btn-primary text-lg px-8 py-4">
                Conheça todas as dicas!
            </a>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="py-16 bg-verde-principal">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-white mb-12 font-montserrat">
            PERGUNTAS FREQUENTES
        </h2>
        
        <div class="max-w-4xl mx-auto space-y-4">
            @php
            $faqs = [
                [
                    'pergunta' => 'Os parques aquáticos de Olímpia têm desconto para crianças?',
                    'resposta' => 'Sim! A maioria dos parques oferece desconto para crianças de até 12 anos. Consulte nossos pacotes para mais informações.'
                ],
                [
                    'pergunta' => 'Quais parques aquáticos estão em Olímpia?',
                    'resposta' => 'Os principais parques são: Thermas dos Laranjais, Hot Beach Park, e Wetn Wild. Todos com atrações únicas e divertidas.'
                ],
                [
                    'pergunta' => 'É possível parcelar a hospedagem em Olímpia?',
                    'resposta' => 'Sim! Oferecemos parcelamento em até 10x no cartão para todos os nossos pacotes de hospedagem.'
                ],
                [
                    'pergunta' => 'Qual a melhor época para visitar Olímpia?',
                    'resposta' => 'Olímpia pode ser visitada durante o ano todo, mas o período mais popular é entre outubro e abril, quando o clima está mais quente.'
                ],
                [
                    'pergunta' => 'Os pacotes incluem transporte?',
                    'resposta' => 'Nossos pacotes incluem hospedagem, alimentação e ingressos. O transporte pode ser incluído mediante consulta.'
                ],
                [
                    'pergunta' => 'É necessário fazer reserva antecipada?',
                    'resposta' => 'Recomendamos fazer a reserva com antecedência, especialmente em alta temporada, para garantir disponibilidade.'
                ],
                [
                    'pergunta' => 'Há cancelamento gratuito?',
                    'resposta' => 'Oferecemos políticas de cancelamento flexíveis. Consulte nossos termos e condições para mais detalhes.'
                ],
                [
                    'pergunta' => 'Os resorts têm estrutura para crianças?',
                    'resposta' => 'Sim! Todos os resorts parceiros possuem playgrounds, piscinas infantis e atividades específicas para crianças.'
                ]
            ];
            @endphp
            
            @foreach($faqs as $index => $faq)
            <div class="accordion-item">
                <button class="accordion-button" onclick="toggleAccordion({{ $index }})">
                    <span>{{ $faq['pergunta'] }}</span>
                    <svg class="w-5 h-5 ml-auto transform transition-transform" id="icon-{{ $index }}">
                        <path fill="currentColor" d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/>
                    </svg>
                </button>
                <div class="accordion-content hidden" id="content-{{ $index }}">
                    <p>{{ $faq['resposta'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
// Swiper inicialização
document.addEventListener('DOMContentLoaded', function() {
    // Promoções Swiper
    new Swiper('.promo-swiper', {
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

    // Resorts Swiper
    new Swiper('.resorts-swiper', {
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

    // Testimonials Swiper
    new Swiper('.testimonials-swiper', {
        slidesPerView: 1,
        spaceBetween: 30,
        autoplay: {
            delay: 6000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
            },
            1024: {
                slidesPerView: 3,
            },
        },
    });
});

// FAQ Accordion
function toggleAccordion(index) {
    const content = document.getElementById(`content-${index}`);
    const icon = document.getElementById(`icon-${index}`);
    
    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.style.transform = 'rotate(180deg)';
    } else {
        content.classList.add('hidden');
        icon.style.transform = 'rotate(0deg)';
    }
}
</script>
@endpush
