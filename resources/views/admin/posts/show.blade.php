@extends('layouts.admin')

@section('title', $post->titulo . ' - TurisThermas')
@section('page-title', $post->titulo)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Conteúdo Principal -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Informações Básicas</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Título</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $post->titulo }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Autor</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $post->autor }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Criado em</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $post->created_at->format('d/m/Y H:i') }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Atualizado em</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $post->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Resumo</h3>
            <p class="text-sm text-gray-900">{{ $post->resumo }}</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Conteúdo</h3>
            <div class="text-sm text-gray-900 whitespace-pre-line">{{ $post->conteudo }}</div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Imagem de Destaque -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Imagem de Destaque</h3>
            
            @if($post->imagem_destaque)
                <img src="{{ asset('storage/' . $post->imagem_destaque) }}" 
                     alt="{{ $post->titulo }}" 
                     class="w-full h-48 object-cover rounded-lg">
            @else
                <div class="w-full h-48 bg-gray-200 rounded-lg flex items-center justify-center">
                    <span class="text-gray-500">Sem imagem</span>
                </div>
            @endif
        </div>

        <!-- Ações -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Ações</h3>
            
            <div class="space-y-3">
                <a href="{{ route('posts.show', $post->slug) }}" 
                   target="_blank"
                   class="w-full bg-verde-principal text-white px-4 py-2 rounded-lg hover:bg-verde-secundario transition-smooth text-center block">
                    Ver no Site
                </a>
                
                <a href="{{ route('admin.posts.edit', $post) }}" 
                   class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-smooth text-center block">
                    Editar Post
                </a>
                
                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" 
                      onsubmit="return confirm('Tem certeza que deseja excluir este post?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-smooth">
                        Excluir Post
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
