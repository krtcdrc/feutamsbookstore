<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function notes()
    {
        $notes = Note::all();
        return view('notes', compact('notes'));
    }
}
