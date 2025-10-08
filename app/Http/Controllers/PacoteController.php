<?php

namespace App\Http\Controllers;

use App\Models\Pacote;
use Illuminate\Http\Request;

class PacoteController extends Controller
{
    public function index()
    {
        $pacotes = Pacote::latest()->get();
        
        return view('resorts.index', compact('pacotes'));
    }

    public function show($slug)
    {
        $pacote = Pacote::where('slug', $slug)->firstOrFail();
        $outrosPacotes = Pacote::where('id', '!=', $pacote->id)->latest()->take(3)->get();
        
        return view('resorts.show', compact('pacote', 'outrosPacotes'));
    }
}