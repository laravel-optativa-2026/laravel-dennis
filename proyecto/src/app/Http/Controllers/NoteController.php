<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

    // Guardar la nueva nota
    public function store(Request $request): RedirectResponse
    {
        $data = $request->all();
        // Un checkbox sin marcar no se envía, así que lo forzamos a true/false
        $data['done'] = $request->has('done');

        Note::create($data);

        return redirect()->route('note.index');
    }

    // Mostrar el formulario de edición (inyección del modelo)
    public function edit(Note $note): View
    {
        return view('notes.edit', compact('note'));
    }

    // Actualizar la nota
    public function update(Request $request, Note $note): RedirectResponse
    {
        $data = $request->all();
        $data['done'] = $request->has('done');

        $note->update($data);

        return redirect()->route('note.index');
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

        return redirect()->route('note.index');
    }
}
