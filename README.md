# TurisThermas - Site Institucional

Site institucional completo para a empresa TurisThermas, desenvolvido em Laravel 10 com Blade, TailwindCSS e SwiperJS.

## 🚀 Funcionalidades

### Páginas Públicas
- **Home**: Hero section, promoções, depoimentos, FAQ e mais
- **Resorts**: Listagem de todos os pacotes disponíveis
- **Detalhe do Resort**: Página completa com galeria, informações e CTAs
- **Dicas**: Blog com posts sobre turismo em Olímpia

### Painel Administrativo
- **Autenticação**: Sistema de login seguro
- **Gerenciamento de Pacotes**: Criar, editar e excluir pacotes
- **Gerenciamento de Posts**: Criar, editar e excluir posts do blog
- **Upload de Imagens**: Sistema completo para imagens

### Funcionalidades Adicionais
- **Responsividade**: Design mobile-first
- **SEO**: Meta tags otimizadas
- **WhatsApp Flutuante**: Botão fixo em todas as páginas
- **Carrosséis**: SwiperJS com autoplay e navegação
- **FAQ Acordeão**: Seção interativa de perguntas frequentes

## 🎨 Design

### Cores Principais
- **Verde Principal**: #00706E
- **Laranja Destaque**: #FA6F29
- **Bege de Fundo**: #F9F2DC
- **Verde Secundário**: #2EB8B5

### Tipografia
- **Inter**: Fonte principal
- **Montserrat**: Fonte para títulos

## 🛠️ Tecnologias

- **Laravel 10**: Framework PHP
- **Blade**: Template engine
- **TailwindCSS**: Framework CSS
- **SwiperJS**: Biblioteca de carrosséis
- **Laravel Breeze**: Autenticação
- **SQLite**: Banco de dados (desenvolvimento)

## 📦 Instalação

1. **Clone o repositório**
```bash
git clone <repository-url>
cd turisthermas
```

2. **Instale as dependências PHP**
```bash
composer install
```

3. **Instale as dependências Node.js**
```bash
npm install
```

4. **Configure o ambiente**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Execute as migrations e seeders**
```bash
php artisan migrate --seed
```

6. **Compile os assets**
```bash
npm run build
```

7. **Inicie o servidor**
```bash
php artisan serve
```

## 👤 Acesso Administrativo

**URL**: `http://localhost:8000/login`

**Credenciais**:
- **Email**: admin@turisthermas.com
- **Senha**: password123

## 📁 Estrutura do Projeto

```
turisthermas/
├── app/
│   ├── Http/Controllers/     # Controllers
│   └── Models/              # Models
├── database/
│   ├── migrations/          # Migrations
│   └── seeders/            # Seeders
├── resources/
│   ├── views/              # Templates Blade
│   │   ├── layouts/        # Layouts
│   │   ├── components/     # Componentes
│   │   ├── home.blade.php  # Página inicial
│   │   ├── resorts/        # Páginas de resorts
│   │   ├── dicas/          # Páginas do blog
│   │   └── admin/          # Painel administrativo
│   ├── css/               # Estilos CSS
│   └── js/                # JavaScript
├── public/
│   └── images/            # Imagens públicas
└── storage/
    └── app/public/        # Uploads
```

## 🎯 Rotas Principais

### Públicas
- `/` - Home
- `/resorts` - Lista de resorts
- `/resorts/{slug}` - Detalhe do resort
- `/dicas` - Blog
- `/dicas/{slug}` - Post do blog

### Administrativas (Autenticadas)
- `/admin/pacotes` - Gerenciar pacotes
- `/admin/posts` - Gerenciar posts

## 📱 Responsividade

O site é totalmente responsivo com breakpoints:
- **Mobile**: < 640px
- **Tablet**: 640px - 1024px
- **Desktop**: > 1024px

## 🔧 Comandos Úteis

```bash
# Limpar cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Recriar banco de dados
php artisan migrate:fresh --seed

# Compilar assets em desenvolvimento
npm run dev

# Compilar assets para produção
npm run build
```

## 📞 Contato WhatsApp

O botão flutuante do WhatsApp está configurado para:
- **Número**: +55 11 9 9260-1207
- **Mensagem padrão**: "Olá! Gostaria de mais informações sobre os pacotes da TurisThermas."

## 🌟 Características Técnicas

- **SEO Otimizado**: Meta tags, Open Graph, URLs amigáveis
- **Performance**: Assets otimizados, carregamento lazy
- **Segurança**: Autenticação, validação de dados, CSRF protection
- **UX/UI**: Design moderno, animações suaves, navegação intuitiva

## 📝 Notas de Desenvolvimento

- Todas as imagens são armazenadas em `/storage/app/public/uploads`
- O sistema gera slugs automáticos para URLs amigáveis
- Os carrosséis são configurados com autoplay e breakpoints responsivos
- O FAQ utiliza JavaScript vanilla para acordeão
- O sistema de upload suporta múltiplas imagens para galerias

---

**Desenvolvido por TechPixels** 🚀