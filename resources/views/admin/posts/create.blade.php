@extends('layouts.admin')

@section('title', 'Criar Post - TurisThermas')
@section('page-title', 'Criar Novo Post')

@section('content')
<form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data" class="space-y-8">
    @csrf
    
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Informações Básicas</h3>
        
        <div class="space-y-6">
            <div>
                <label for="titulo" class="block text-sm font-medium text-gray-700">Título do Post</label>
                <input type="text" name="titulo" id="titulo" value="{{ old('titulo') }}" 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal" 
                       required>
                @error('titulo') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="autor" class="block text-sm font-medium text-gray-700">Autor</label>
                <input type="text" name="autor" id="autor" value="{{ old('autor') }}" 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal" 
                       required>
                @error('autor') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Conteúdo</h3>
        
        <div class="space-y-6">
            <div>
                <label for="resumo" class="block text-sm font-medium text-gray-700">Resumo</label>
                <textarea name="resumo" id="resumo" rows="3" 
                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal" 
                          required>{{ old('resumo') }}</textarea>
                @error('resumo') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="conteudo" class="block text-sm font-medium text-gray-700">Conteúdo Completo</label>
                <textarea name="conteudo" id="conteudo" rows="10" 
                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal" 
                          required>{{ old('conteudo') }}</textarea>
                @error('conteudo') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Imagem de Destaque</h3>
        
        <div>
            <label for="imagem_destaque" class="block text-sm font-medium text-gray-700">Imagem</label>
            <input type="file" name="imagem_destaque" id="imagem_destaque" accept="image/*" 
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal">
            @error('imagem_destaque') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex justify-end space-x-4">
        <a href="{{ route('admin.posts.index') }}" 
           class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400 transition-smooth">
            Cancelar
        </a>
        <button type="submit" class="btn-primary">
            Criar Post
        </button>
    </div>
</form>
@endsection
