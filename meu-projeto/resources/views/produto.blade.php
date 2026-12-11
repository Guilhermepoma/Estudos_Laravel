@extends('layouts.main')

@section('title', 'Produto')

@section('content')
    <div class="container py-4">
        <h1>Produto</h1>
        @if($id)
            <p>Exibindo produto de id: {{ $id }}</p>
        @else
            <p>Nenhum id informado.</p>
        @endif
    </div>
@endsection
