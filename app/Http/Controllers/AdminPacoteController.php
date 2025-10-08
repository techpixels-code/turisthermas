<?php

namespace App\Http\Controllers;

use App\Models\Pacote;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminPacoteController extends Controller
{
    public function index()
    {
        $pacotes = Pacote::latest()->get();
        
        return view('admin.pacotes.index', compact('pacotes'));
    }

    public function create()
    {
        return view('admin.pacotes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao_curta' => 'required|string',
            'descricao_completa' => 'required|string',
            'endereco' => 'required|string|max:255',
            'cidade' => 'required|string|max:255',
            'estado' => 'required|string|max:255',
            'duracao' => 'required|string|max:255',
            'imagem_principal' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'galeria.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'estrutura_lazer' => 'nullable|string',
            'gastronomia' => 'nullable|string',
            'acomodacoes' => 'nullable|string',
            'horarios' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['nome']);

        // Upload da imagem principal
        if ($request->hasFile('imagem_principal')) {
            $validated['imagem_principal'] = $request->file('imagem_principal')->store('uploads', 'public');
        }

        // Upload da galeria
        if ($request->hasFile('galeria')) {
            $galeria = [];
            foreach ($request->file('galeria') as $image) {
                $galeria[] = $image->store('uploads', 'public');
            }
            $validated['galeria'] = $galeria;
        }

        Pacote::create($validated);

        return redirect()->route('admin.pacotes.index')->with('success', 'Pacote criado com sucesso!');
    }

    public function show(Pacote $pacote)
    {
        return view('admin.pacotes.show', compact('pacote'));
    }

    public function edit(Pacote $pacote)
    {
        return view('admin.pacotes.edit', compact('pacote'));
    }

    public function update(Request $request, Pacote $pacote)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao_curta' => 'required|string',
            'descricao_completa' => 'required|string',
            'endereco' => 'required|string|max:255',
            'cidade' => 'required|string|max:255',
            'estado' => 'required|string|max:255',
            'duracao' => 'required|string|max:255',
            'imagem_principal' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'galeria.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'estrutura_lazer' => 'nullable|string',
            'gastronomia' => 'nullable|string',
            'acomodacoes' => 'nullable|string',
            'horarios' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['nome']);

        // Upload da imagem principal
        if ($request->hasFile('imagem_principal')) {
            $validated['imagem_principal'] = $request->file('imagem_principal')->store('uploads', 'public');
        }

        // Upload da galeria
        if ($request->hasFile('galeria')) {
            $galeria = [];
            foreach ($request->file('galeria') as $image) {
                $galeria[] = $image->store('uploads', 'public');
            }
            $validated['galeria'] = $galeria;
        }

        $pacote->update($validated);

        return redirect()->route('admin.pacotes.index')->with('success', 'Pacote atualizado com sucesso!');
    }

    public function destroy(Pacote $pacote)
    {
        $pacote->delete();

        return redirect()->route('admin.pacotes.index')->with('success', 'Pacote excluído com sucesso!');
    }
}