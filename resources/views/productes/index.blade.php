{{-- PLANTILLA DE LLISTAT: copia-la a la carpeta del teu model i canvia els camps --}}
{{-- El controlador li ha de passar $elements amb compact('elements') --}}
@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Productes</h1>
        {{-- Botó opcional per crear-ne un de nou --}}
        {{-- <a href="{{ route('elements.create') }}" class="btn btn-success">Nou</a> --}}
    </div>
    <p>
        <a href="{{ route('productes.index') }}">Totes</a>
        @foreach ($plataformes as $p)
            | <a href="{{ route('productes.perPlataforma', $p) }}">{{ $p->value }}</a>
        @endforeach
    </p>

    @isset($plataforma)
        <h2>Plataforma: {{ $plataforma->value }}</h2>
    @endisset
    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>SKU</th>
            <th>Nom</th>
            <th>Plataforma</th>
            <th>Preu</th>
            <th>Categoria</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        @forelse ($productes as $producte)
            <tr>
                <td>{{ $producte->sku }}</td>
                <td>{{ $producte->nom }}</td>
                <td>{{ $producte->plataforma }}</td>
                <td>{{ number_format($producte->preu_venda,2) }} €</td>
                <td>{{ $producte->categoria?->nom }}</td>
                <td class="text-end">
                    {{-- <a href="{{ route('elements.show', $element) }}" class="btn btn-sm btn-outline-primary">Veure</a> --}}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-muted">No hi ha cap element.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
