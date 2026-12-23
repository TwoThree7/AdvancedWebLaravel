<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Film;
use App\Models\Certificate;

class FilmController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $films = Film::where('title', 'like', '%' . $search . '%')->paginate(3)->withQueryString();
        return view('films.index', ['films' => $films]);
    }
    public function create()
    {
        $certificates = Certificate::all();
        return view('films.create', ['certificates' => $certificates]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required'],
            'year' => ['required'],
            'duration' => ['required']
        ]);
        $film = new Film();
        $film->title = $request->title;
        $film->year = $request->year;
        $film->duration = $request->duration;
        $film->certificate_id = $request->certificate;
        $film->save();
        return redirect('/')->with('success', "'{$film->title}' was added to the database.");
    }

    public function show(int $id)
    {
        $film = Film::findOrFail($id);
        return view('films.show', ['film' => $film]);
    }
    public function edit(int $id)
    {
        $film = Film::findOrFail($id);
        return view('films.edit', ['film' => $film]);
    }
    public function update(Request $request, int $id)
    {
        $film = Film::findOrFail($id);
        $film->title = $request->title;
        $film->year = $request->year;
        $film->duration = $request->duration;
        $film->save();
        return redirect('/films');
    }
    public function destroy(Request $request, int $id)
    {
        $film = Film::findOrFail($id);
        $title = $film->title;
        $film->genres()->detach();
        $film->delete();
        return redirect('/films');
    }
}
