@extends('layouts.products')

@section('title', 'Editar producto')

@section('content')
    <h2>Editar producto</h2>

    @if ($errors->any())
        <div class="alert alert-danger"
            style="padding: 10px; margin-bottom: 20px;
                   background-color: #f8d7da;
                   color: #721c24;
                   border-color: #f5c6cb;
                   border-radius: 5px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('product.update', $product) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Nombre:</label>
            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required>
            @error('name')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div>
            <label for="description">Descripción:</label>
            <textarea name="description" id="description" required>{{ old('description', $product->description) }}</textarea>
            @error('description')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div>
            <label for="price">Precio:</label>
            <input type="number" name="price" id="price" step="0.01" value="{{ old('price', $product->price) }}" required>
            @error('price')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div>
            <label for="stock">Stock:</label>
            <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" required>
            @error('stock')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit">Actualizar</button>
        <a href="{{ route('product.index') }}">Cancelar</a>
    </form>
@endsection
