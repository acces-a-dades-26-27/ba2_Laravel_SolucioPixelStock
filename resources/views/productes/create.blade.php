{{-- PLANTILLA DE FORMULARI: crear o editar --}}
{{-- Per editar: canvia l'action i posa el valor actual a old('camp', $element->camp) --}}
@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Nou producte</h1>

    <form method="POST" action="{{ route('productes.store') }}" class="card card-body">
        @csrf

        <div class="mb-3">
            <label class="form-label">SKU</label>
            <input type="text" name="sku" class="form-control" value="{{ old('sku') }}" placeholder="NES-0001">
        </div>
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Plataforma</label>
            <select name="plataforma" class="form-select">
                @foreach ($plataformes as $p)
                    <option value="{{ $p->value }}" @selected(old('plataforma') == $p->value)>{{ $p->value }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Categoria</label>
            <select name="categoria_id" class="form-select">
                @foreach ($categories as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id') == $categoria->id)>{{ $categoria->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Preu de venda (sense IVA)</label>
            <input type="number" step="0.01" name="preu_venda" class="form-control" value="{{ old('preu_venda') }}">
        </div>

        <div>
            <button type="submit" class="btn btn-success">Desar</button>
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Cancel·lar</a>
        </div>
    </form>
@endsection
