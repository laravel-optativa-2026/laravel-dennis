@extends('layouts.products')

@section('title', $product->name)

@section('content')
    <h2>{{ $product->name }}</h2>

    <p><strong>Descripción:</strong> {{ $product->description }}</p>
    <p><strong>Precio:</strong> {{ $product->price }} €</p>
    <p><strong>Stock:</strong> {{ $product->stock }} unidades</p>

    <a href="{{ route('product.index') }}">Volver</a>
@endsection
