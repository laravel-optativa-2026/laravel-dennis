@extends('layouts.app')

@section('title', 'Nueva nota')

@section('content')
    <h2>Crear una nueva nota</h2>

    <form action="{{ route('note.store') }}" method="POST">
        @csrf

        <div>
            <label for="title">Título:</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}" required>
            @error('title')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div>
            <label for="description">Descripción:</label>
            <textarea name="description" id="description" required>{{ old('description') }}</textarea>
            @error('description')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div>
            <label for="deadline">Fecha límite:</label>
            <input type="date" name="deadline" id="deadline" value="{{ old('deadline') }}" required>
            @error('deadline')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div>
            <label for="done">Completada:</label>
            <input type="checkbox" name="done" id="done" value="1" {{ old('done') ? 'checked' : '' }}>
            @error('done')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit">Guardar</button>
        <a href="{{ route('note.index') }}">Cancelar</a>
    </form>
@endsection
