<?php

namespace Database\Seeders;

use App\Models\Pacote;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PacoteSeeder extends Seeder
{
    public function run(): void
    {
        $pacotes = [
            [
                'nome' => 'Pacote de Férias em Olímpia no Wyndham Olímpia Royal Hotels',
                'descricao_curta' => 'Pacote com Café da manhã e jantar para 2 adultos + 2 crianças até 12 anos | em até 10x no cartão',
                'descricao_completa' => 'Desfrute de uma experiência única no Wyndham Olímpia Royal Hotels, um dos melhores resorts de Olímpia. Nossos pacotes incluem hospedagem confortável, café da manhã e jantar para toda a família, além de acesso aos principais parques aquáticos da região.',
                'endereco' => 'Rua Guarani, 01 - Parque das Águas',
                'cidade' => 'Olímpia',
                'estado' => 'SP',
                'duracao' => '3 diárias',
                'estrutura_lazer' => 'Lazer para Todos os Gostos

O resort possui uma estrutura impressionante com 11 piscinas aquecidas (2 cobertas), 10 banheiras de hidromassagem, saunas com SPA, playground infantil, academia, espaço kids, biblioteca de brinquedos, quadras de tênis, quadras multiuso, quadra de vôlei de areia e equipe de recreação, sala de jogos e lounge comum.',
                'gastronomia' => 'Gastronomia de Qualidade

Saboreie deliciosos pratos no restaurante do Wyndham Olimpia, com opções variadas de café da manhã, almoço e jantar, preparados com todo o cuidado e qualidade que você merece.',
                'acomodacoes' => 'ACOMODAÇÕES

Suite Dino - Até 4 pessoas
Decoração temática de dinossauro
Ambiente: Quarto + sala + banheiro + varanda
Camas: 1 cama de casal, 2 camas de solteiro
Itens inclusos: Secador de cabelo e amenidades

Suite Super Luxo Thermas Triplo - Até 5 pessoas
Ambiente: Quarto + sala + banheiro + varanda (vista para o parque ou resort)
Camas: 1 cama de casal, 1 sofá-cama de casal, 1 cama de solteiro
Itens inclusos: Secador de cabelo e amenidades

Suite Super Luxo Thermas - Até 4 pessoas
Ambiente: Quarto + sala + banheiro + varanda (vista para o parque ou resort)
Camas: 1 cama de casal, 1 sofá-cama de casal
Itens inclusos: Secador de cabelo e amenidades

Suite Master - Até 4 pessoas
Ambiente: Sala + quarto + banheiro com banheira de hidromassagem + varanda
Camas: 2 camas de solteiro, 1 cama de casal
Itens inclusos: Secador de cabelo, amenidades e banheira de hidromassagem

Suite Luxo Thermas - Até 4 pessoas
Ambiente: Sala + quarto + banheiro + varanda (vista para o estacionamento)
Camas: 1 sofá-cama de casal, 1 cama de casal
Itens inclusos: Secador de cabelo e amenities

*Todas as suítes possuem TV, ar condicionado, armário, frigobar (abastecido), telefone e cofre.',
                'horarios' => 'HORÁRIOS

Horários de Check-in: A partir das 14h00m
Horários de Check-out: Até 11h00m
Horários da Recepção: 0h00m às 0h00m (24h)
Horários do Café da Manhã: 7h30m às 10h00m'
            ],
            [
                'nome' => 'Hot Beach Celebration Resort | Olímpia SP',
                'descricao_curta' => 'Pacote com café da manhã para 2 adultos + 2 crianças até 12 anos | em até 10x no cartão',
                'descricao_completa' => 'Viva momentos inesquecíveis no Hot Beach Celebration Resort, um dos resorts mais modernos de Olímpia. Com estrutura completa e atendimento de excelência, é o local perfeito para sua família.',
                'endereco' => 'Av. dos Laranjais, 1500 - Centro',
                'cidade' => 'Olímpia',
                'estado' => 'SP',
                'duracao' => '2 diárias',
                'estrutura_lazer' => 'O resort oferece piscinas aquecidas, parque aquático interno, academia, spa, playground infantil e muito mais.',
                'gastronomia' => 'Restaurante com buffet variado e pratos à la carte, garantindo uma experiência gastronômica única.',
                'acomodacoes' => 'Suítes modernas e confortáveis com todas as comodidades necessárias para uma estadia perfeita.',
                'horarios' => 'Check-in: 14h | Check-out: 11h | Café da manhã: 7h às 10h'
            ],
            [
                'nome' => 'Thermas Park Hotel | Olímpia SP',
                'descricao_curta' => 'Pacote completo com acesso aos parques aquáticos | em até 10x no cartão',
                'descricao_completa' => 'Desfrute de toda a magia de Olímpia no Thermas Park Hotel, com acesso direto aos parques aquáticos e estrutura completa para toda a família.',
                'endereco' => 'Rua das Termas, 500 - Parque das Águas',
                'cidade' => 'Olímpia',
                'estado' => 'SP',
                'duracao' => '4 diárias',
                'estrutura_lazer' => 'Piscinas aquecidas, parque aquático, spa, academia e área kids com recreação.',
                'gastronomia' => 'Buffet variado com pratos regionais e internacionais.',
                'acomodacoes' => 'Suítes familiares com vista para os parques aquáticos.',
                'horarios' => 'Check-in: 14h | Check-out: 11h | Café da manhã: 7h às 10h'
            ]
        ];

        foreach ($pacotes as $pacote) {
            Pacote::create([
                ...$pacote,
                'slug' => Str::slug($pacote['nome']),
                'imagem_principal' => null,
                'galeria' => []
            ]);
        }
    }
}