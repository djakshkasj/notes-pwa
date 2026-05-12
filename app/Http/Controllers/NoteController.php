<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    public function index()
    {
        return view('notes.index', [
            'notes' => Note::latest()->get()
        ]);
    }

    public function dashboard(){
        $user = Auth::user();

        if ($user && $user->role == 1) {
            $notes = Note::with('user')->latest()->get();
            return view('admin.dashboard', compact('notes'));
        }

        $notes = $user ? $user->notes : collect();
        return view('notes.dashboard', compact('notes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required'
        ]);
        Auth::user()->notes()->create([
            'title' => $request->title,
            'content' => $request->content
        ]);
        

        return back();
    }

    public function update(Request $request, Note $note)
    {
        $note->update($request->all());
        return back();
    }

    public function destroy(Note $note)
    {
        $note->delete();
        return back();
    }

    public function showNote()
    {
        return view("notes.showNote");
    }


   
}

