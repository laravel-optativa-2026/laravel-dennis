@extends('layouts.app')

@section('title', 'Nueva nota')

@section('content')
    <h2>Crear una nueva nota</h2>

    <form action="{{ route('note.store') }}" method="POST">
        @csrf

        <div>
            <label for="title">Título:</label>
            <input type="text" name="title" id="title" required>
        </div>

        <div>
            <label for="description">Descripción:</label>
            <textarea name="description" id="description" required></textarea>
        </div>

        <div>
            <label for="deadline">Fecha límite:</label>
            <input type="date" name="deadline" id="deadline">
        </div>

        <div>
            <label for="done">Completada:</label>
            <input type="checkbox" name="done" id="done" value="1">
        </div>

        <button type="submit">Guardar</button>
        <a href="{{ route('note.index') }}">Cancelar</a>
    </form>
@endsection
