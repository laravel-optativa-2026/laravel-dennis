<?php

namespace App\Http\Controllers;

use App\Http\Requests\NoteRequest;
use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NoteController extends Controller
{
    // Listar todas las notas
    public function index(): View
    {
        $notes = Note::all();
        return view('notes.index', compact('notes'));
    }

    // Mostrar el formulario de creación
    public function create(): View
    {
        return view('notes.create');
    }

    // Guardar la nueva nota (NoteRequest valida los datos antes de entrar aquí)
    public function store(NoteRequest $request): RedirectResponse
    {
        Note::create($request->all());

        return redirect()->route('note.index')->with('success', 'Nota guardada correctamente.');
    }

    // Mostrar el formulario de edición (inyección del modelo)
    public function edit(Note $note): View
    {
        return view('notes.edit', compact('note'));
    }

    // Actualizar la nota
    public function update(NoteRequest $request, Note $note): RedirectResponse
    {
        $note->update($request->all());

        return redirect()->route('note.index')->with('success', 'Nota actualizada correctamente.');
    }

    // Mostrar una nota individual
    public function show(Note $note): View
    {
        return view('notes.show', compact('note'));
    }

    // Eliminar una nota
    public function destroy(Note $note): RedirectResponse
    {
        $note->delete();

        return redirect()->route('note.index')->with('danger', 'Nota eliminada correctamente.');
    }
}
