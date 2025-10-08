<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminPostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get();
        
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'resumo' => 'required|string',
            'conteudo' => 'required|string',
            'imagem_destaque' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'autor' => 'required|string|max:255',
        ]);

        $validated['slug'] = Str::slug($validated['titulo']);

        // Upload da imagem de destaque
        if ($request->hasFile('imagem_destaque')) {
            $validated['imagem_destaque'] = $request->file('imagem_destaque')->store('uploads', 'public');
        }

        Post::create($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Post criado com sucesso!');
    }

    public function show(Post $post)
    {
        return view('admin.posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'resumo' => 'required|string',
            'conteudo' => 'required|string',
            'imagem_destaque' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'autor' => 'required|string|max:255',
        ]);

        $validated['slug'] = Str::slug($validated['titulo']);

        // Upload da imagem de destaque
        if ($request->hasFile('imagem_destaque')) {
            $validated['imagem_destaque'] = $request->file('imagem_destaque')->store('uploads', 'public');
        }

        $post->update($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Post atualizado com sucesso!');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Post excluído com sucesso!');
    }
}