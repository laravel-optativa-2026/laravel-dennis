@extends('layouts.app')

@section('title', 'Editar nota')

@section('content')
    <h2>Editar nota</h2>

    <form action="{{ route('note.update', $note) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="title">Título:</label>
            <input type="text" name="title" id="title" value="{{ $note->title }}" required>
            @error('title')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div>
            <label for="description">Descripción:</label>
            <textarea name="description" id="description" required>{{ $note->description }}</textarea>
            @error('description')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div>
            <label for="deadline">Fecha límite:</label>
            <input type="date" name="deadline" id="deadline" value="{{ $note->deadline?->format('Y-m-d') }}" required>
            @error('deadline')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div>
            <label for="done">Completada:</label>
            <input type="checkbox" name="done" id="done" value="1" {{ $note->done ? 'checked' : '' }}>
            @error('done')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit">Actualizar</button>
        <a href="{{ route('note.index') }}">Cancelar</a>
    </form>
@endsection
