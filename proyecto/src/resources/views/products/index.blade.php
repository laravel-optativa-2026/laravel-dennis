@extends('layouts.products')

@section('title', 'Listado de productos')

@section('content')
    <h2>Listado de productos</h2>

    <a href="{{ route('product.create') }}">Crear producto</a>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->price }} €</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <a href="{{ route('product.show', $product) }}">Ver</a> |
                        <a href="{{ route('product.edit', $product) }}">Editar</a>
                        <form action="{{ route('product.destroy', $product) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No hay productos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
