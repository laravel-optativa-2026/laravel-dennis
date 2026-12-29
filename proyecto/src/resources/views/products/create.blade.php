@extends('layouts.products')

@section('title', 'Nuevo producto')

@section('content')
    <h2>Crear un nuevo producto</h2>

    <form action="{{ route('product.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">Nombre:</label>
            <input type="text" name="name" id="name" required>
        </div>

        <div>
            <label for="description">Descripción:</label>
            <textarea name="description" id="description" required></textarea>
        </div>

        <div>
            <label for="price">Precio:</label>
            <input type="number" name="price" id="price" step="0.01" required>
        </div>

        <div>
            <label for="stock">Stock:</label>
            <input type="number" name="stock" id="stock" required>
        </div>

        <button type="submit">Guardar</button>
        <a href="{{ route('product.index') }}">Cancelar</a>
    </form>
@endsection
