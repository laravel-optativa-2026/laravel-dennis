@extends('layouts.app')

@section('title', $note->title)

@section('content')
    <h2>{{ $note->title }}</h2>

    <p><strong>Descripción:</strong> {{ $note->description }}</p>
    <p><strong>Fecha límite:</strong> {{ $note->deadline?->format('d/m/Y') ?? 'Sin fecha' }}</p>
    <p><strong>Estado:</strong> {{ $note->done ? 'Completada' : 'Pendiente' }}</p>

    <a href="{{ route('note.index') }}">Volver</a>
@endsection
