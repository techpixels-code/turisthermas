@extends('layouts.admin')

@section('title', 'Criar Pacote - TurisThermas')
@section('page-title', 'Criar Novo Pacote')

@section('content')
<form method="POST" action="{{ route('admin.pacotes.store') }}" enctype="multipart/form-data" class="space-y-8">
    @csrf
    
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Informações Básicas</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="nome" class="block text-sm font-medium text-gray-700">Nome do Pacote</label>
                <input type="text" name="nome" id="nome" value="{{ old('nome') }}" 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal" 
                       required>
                @error('nome') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="duracao" class="block text-sm font-medium text-gray-700">Duração</label>
                <input type="text" name="duracao" id="duracao" value="{{ old('duracao') }}" 
                       placeholder="Ex: 3 diárias"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal" 
                       required>
                @error('duracao') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="cidade" class="block text-sm font-medium text-gray-700">Cidade</label>
                <input type="text" name="cidade" id="cidade" value="{{ old('cidade') }}" 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal" 
                       required>
                @error('cidade') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="estado" class="block text-sm font-medium text-gray-700">Estado</label>
                <input type="text" name="estado" id="estado" value="{{ old('estado') }}" 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal" 
                       required>
                @error('estado') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="endereco" class="block text-sm font-medium text-gray-700">Endereço Completo</label>
                <input type="text" name="endereco" id="endereco" value="{{ old('endereco') }}" 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal" 
                       required>
                @error('endereco') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Descrições</h3>
        
        <div class="space-y-6">
            <div>
                <label for="descricao_curta" class="block text-sm font-medium text-gray-700">Descrição Curta</label>
                <textarea name="descricao_curta" id="descricao_curta" rows="3" 
                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal" 
                          required>{{ old('descricao_curta') }}</textarea>
                @error('descricao_curta') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="descricao_completa" class="block text-sm font-medium text-gray-700">Descrição Completa</label>
                <textarea name="descricao_completa" id="descricao_completa" rows="5" 
                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal" 
                          required>{{ old('descricao_completa') }}</textarea>
                @error('descricao_completa') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Imagens</h3>
        
        <div class="space-y-6">
            <div>
                <label for="imagem_principal" class="block text-sm font-medium text-gray-700">Imagem Principal</label>
                <input type="file" name="imagem_principal" id="imagem_principal" accept="image/*" 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal">
                @error('imagem_principal') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="galeria" class="block text-sm font-medium text-gray-700">Galeria de Fotos</label>
                <input type="file" name="galeria[]" id="galeria" accept="image/*" multiple 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal">
                @error('galeria.*') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                <p class="text-sm text-gray-500 mt-1">Selecione múltiplas imagens para a galeria</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Informações Detalhadas</h3>
        
        <div class="space-y-6">
            <div>
                <label for="estrutura_lazer" class="block text-sm font-medium text-gray-700">Estrutura e Lazer</label>
                <textarea name="estrutura_lazer" id="estrutura_lazer" rows="4" 
                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal">{{ old('estrutura_lazer') }}</textarea>
                @error('estrutura_lazer') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="gastronomia" class="block text-sm font-medium text-gray-700">Gastronomia</label>
                <textarea name="gastronomia" id="gastronomia" rows="4" 
                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal">{{ old('gastronomia') }}</textarea>
                @error('gastronomia') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="acomodacoes" class="block text-sm font-medium text-gray-700">Acomodações</label>
                <textarea name="acomodacoes" id="acomodacoes" rows="4" 
                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal">{{ old('acomodacoes') }}</textarea>
                @error('acomodacoes') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="horarios" class="block text-sm font-medium text-gray-700">Horários</label>
                <textarea name="horarios" id="horarios" rows="4" 
                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-verde-principal focus:border-verde-principal">{{ old('horarios') }}</textarea>
                @error('horarios') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="flex justify-end space-x-4">
        <a href="{{ route('admin.pacotes.index') }}" 
           class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400 transition-smooth">
            Cancelar
        </a>
        <button type="submit" class="btn-primary">
            Criar Pacote
        </button>
    </div>
</form>
@endsection
