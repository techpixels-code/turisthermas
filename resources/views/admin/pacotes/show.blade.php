@extends('layouts.admin')

@section('title', $pacote->nome . ' - TurisThermas')
@section('page-title', $pacote->nome)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Informações Principais -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Informações Básicas</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nome</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pacote->nome }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Duração</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pacote->duracao }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Cidade</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pacote->cidade }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Estado</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pacote->estado }}</p>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Endereço</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pacote->endereco }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Descrições</h3>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Descrição Curta</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pacote->descricao_curta }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Descrição Completa</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $pacote->descricao_completa }}</p>
                </div>
            </div>
        </div>

        @if($pacote->estrutura_lazer)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Estrutura e Lazer</h3>
            <p class="text-sm text-gray-900 whitespace-pre-line">{{ $pacote->estrutura_lazer }}</p>
        </div>
        @endif

        @if($pacote->gastronomia)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Gastronomia</h3>
            <p class="text-sm text-gray-900 whitespace-pre-line">{{ $pacote->gastronomia }}</p>
        </div>
        @endif

        @if($pacote->acomodacoes)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Acomodações</h3>
            <p class="text-sm text-gray-900 whitespace-pre-line">{{ $pacote->acomodacoes }}</p>
        </div>
        @endif

        @if($pacote->horarios)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Horários</h3>
            <p class="text-sm text-gray-900 whitespace-pre-line">{{ $pacote->horarios }}</p>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Imagem Principal -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Imagem Principal</h3>
            
            @if($pacote->imagem_principal)
                <img src="{{ asset('storage/' . $pacote->imagem_principal) }}" 
                     alt="{{ $pacote->nome }}" 
                     class="w-full h-48 object-cover rounded-lg">
            @else
                <div class="w-full h-48 bg-gray-200 rounded-lg flex items-center justify-center">
                    <span class="text-gray-500">Sem imagem</span>
                </div>
            @endif
        </div>

        <!-- Galeria -->
        @if($pacote->galeria && count($pacote->galeria) > 0)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Galeria</h3>
            
            <div class="grid grid-cols-2 gap-2">
                @foreach($pacote->galeria as $imagem)
                <img src="{{ asset('storage/' . $imagem) }}" 
                     alt="{{ $pacote->nome }}" 
                     class="w-full h-24 object-cover rounded">
                @endforeach
            </div>
        </div>
        @endif

        <!-- Ações -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Ações</h3>
            
            <div class="space-y-3">
                <a href="{{ route('resorts.show', $pacote->slug) }}" 
                   target="_blank"
                   class="w-full bg-verde-principal text-white px-4 py-2 rounded-lg hover:bg-verde-secundario transition-smooth text-center block">
                    Ver no Site
                </a>
                
                <a href="{{ route('admin.pacotes.edit', $pacote) }}" 
                   class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-smooth text-center block">
                    Editar Pacote
                </a>
                
                <form method="POST" action="{{ route('admin.pacotes.destroy', $pacote) }}" 
                      onsubmit="return confirm('Tem certeza que deseja excluir este pacote?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-smooth">
                        Excluir Pacote
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
