@extends('layouts.products')

@section('title', 'Editar producto')

@section('content')
    <h2>Editar producto</h2>

    <form action="{{ route('product.update', $product) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Nombre:</label>
            <input type="text" name="name" id="name" value="{{ $product->name }}" required>
        </div>

        <div>
            <label for="description">Descripción:</label>
            <textarea name="description" id="description" required>{{ $product->description }}</textarea>
        </div>

        <div>
            <label for="price">Precio:</label>
            <input type="number" name="price" id="price" step="0.01" value="{{ $product->price }}" required>
        </div>

        <div>
            <label for="stock">Stock:</label>
            <input type="number" name="stock" id="stock" value="{{ $product->stock }}" required>
        </div>

        <button type="submit">Actualizar</button>
        <a href="{{ route('product.index') }}">Cancelar</a>
    </form>
@endsection
