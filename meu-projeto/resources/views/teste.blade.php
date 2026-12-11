@extends('layouts.main')

@section('title', 'Página de Teste')

@section('content')
    <h1>Olá, esta é a página de teste!</h1>
    <p>Este é um exemplo de conteúdo para a página de teste.</p>

    @if($busca != null)
        <p>Você pesquisou por: {{ $busca }}</p>
    @else
        <p>Nenhuma pesquisa foi realizada.</p>
    @endif
@endsection
