@extends('layouts.app')

@section('title', 'Listado de notas')

@section('content')
    <h2>Listado de notas</h2>

    <ul>
        @forelse ($notes as $note)
            <li>
                <strong>{{ $note->title }}</strong>
                ({{ $note->done ? 'Completada' : 'Pendiente' }})
                <a href="{{ route('note.show', $note) }}">Ver</a> |
                <a href="{{ route('note.edit', $note) }}">Editar</a>
                <form action="{{ route('note.destroy', $note) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </li>
        @empty
            <li>No hay notas registradas.</li>
        @endforelse
    </ul>
@endsection
