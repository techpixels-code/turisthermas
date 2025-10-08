<?php

namespace App\Http\Controllers;

use App\Models\Pacote;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $pacotes = Pacote::latest()->take(6)->get();
        $posts = Post::latest()->take(3)->get();
        
        return view('home', compact('pacotes', 'posts'));
    }
}