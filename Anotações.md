# Anotações - Estudos Laravel

## 1) Estrutura básica

- `routes/web.php`: define as rotas (URL -> ação/view).
- `resources/views/`: arquivos Blade (`.blade.php`) que renderizam o HTML.
- `resources/views/layouts/`: layouts compartilhados (ex.: `main.blade.php`).
- `app/Http/Controllers/`: controllers (lógica das páginas/ações).
- `public/`: arquivos públicos (CSS, JS, imagens). Ex.: `public/css/styles.css`, `public/img/`.
- `.env`: configurações do ambiente (banco, app name, debug etc.).
- `storage/logs/laravel.log`: log de erros da aplicação.

## 2) Comandos Artisan (rodar SEMPRE na raiz do projeto)

> A raiz é onde fica o arquivo `artisan` (ex.: `D:\Projects\Estudos_Laravel\meu-projeto`).

- Subir servidor: `php artisan serve` (ou `php artisan serve --host=127.0.0.1 --port=8000`)
- Listar rotas: `php artisan route:list`
- Criar controller: `php artisan make:controller NomeController`
- Criar model (+ migration): `php artisan make:model Nome -m`
- Rodar migrations: `php artisan migrate`
- Limpar caches (quando algo "não atualiza"):
  - `php artisan view:clear`
  - `php artisan cache:clear`
  - `php artisan config:clear`

Erro comum: `Could not open input file: artisan` -> você não está na raiz do projeto. Solução: `cd D:\Projects\Estudos_Laravel\meu-projeto`.

## 3) Rotas (routes/web.php)

- Rota básica retornando view:
  ```php
  Route::get('/teste', function () {
      return view('teste');
  });
  ```
- Parâmetro obrigatório: `/produto/{id}` -> falha se não passar o id.
- Parâmetro opcional: `/produto/{id?}` com valor padrão na função:
  ```php
  Route::get('/produto/{id?}', function ($id = null) {
      return view('produto', ['id' => $id]);
  });
  ```
- Passar dados para a view: `return view('produto', ['id' => $id, 'nome' => $nome]);`
- Ler query string (?search=...): `request('search')` (ou `request()->query('search')`).

## 4) Blade (views)

- Exibir variável (com escape): `{{ $variavel }}`
- Condicional:
  ```blade
  @if($busca != null)
      <p>Você pesquisou por: {{ $busca }}</p>
  @else
      <p>Nenhuma pesquisa foi realizada.</p>
  @endif
  ```
- Layouts:
  - No layout (`resources/views/layouts/main.blade.php`): `@yield('title')` e `@yield('content')`
  - Na view filha:
    ```blade
    @extends('layouts.main')
    @section('title', 'Título')
    @section('content')
        ...conteúdo...
    @endsection
    ```
- Nome da view usa ponto para pastas: `layouts.main` => `resources/views/layouts/main.blade.php`.
- **Case-sensitive em produção (Linux)**: `@extends('layouts.main')` exige pasta `layouts` (minúsculo). No Windows pode "funcionar" mesmo com `Layouts`, mas quebra no deploy.

## 5) Controllers (organização)

- Em vez de lógica nas rotas, usar controller:

  ```php
  // routes/web.php
  use App\Http\Controllers\EventController;
  Route::get('/', [EventController::class, 'index']);
  ```

  ```php
  // app/Http/Controllers/EventController.php
  public function index() {
      return view('welcome');
  }
  ```
- Convenção comum: `index` (listar), `show` (detalhe), `create` (form), `store` (salvar), `edit`, `update`, `destroy`.

## 6) Erros comuns (e como identificar)

- `View [nome] not found`: a view não existe ou o nome está errado. Conferir o arquivo em `resources/views/` e o nome passado em `view('...')`.
- `Could not open input file: artisan`: comando rodado fora da raiz do projeto (vá até onde está o `artisan`).
- Página em branco / `headers already sent ...`: algo foi enviado antes do PHP abrir `<?php` (geralmente **BOM UTF-8** ou espaço antes de `<?php`, ou `echo` em arquivo de config/rota). Salvar arquivos PHP/Blade como UTF-8 **sem BOM**.
- CSS/JS não carregando: checar caminho em `public/` (ex.: `/css/styles.css`) e erros no console do navegador (F12). CDN com `integrity` errado bloqueia o arquivo (SRI).
