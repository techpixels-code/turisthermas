<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Pacote extends Model
{
    protected $fillable = [
        'nome',
        'slug',
        'descricao_curta',
        'descricao_completa',
        'endereco',
        'cidade',
        'estado',
        'duracao',
        'imagem_principal',
        'galeria',
        'estrutura_lazer',
        'gastronomia',
        'acomodacoes',
        'horarios',
    ];

    protected $casts = [
        'galeria' => 'array',
    ];

    protected function galeria(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => json_decode($value, true) ?? [],
            set: fn ($value) => json_encode($value),
        );
    }
}
