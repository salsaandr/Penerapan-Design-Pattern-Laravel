<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::latest()->get();

        return view('dashboard', compact('documents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'document' => 'required|file'
        ]);

        $file = $request->file('document');

        $path = $file->store('documents', 'public');

        Document::create([
            'title' => $request->title,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_size' => $file->getSize(),
        ]);

        
        return redirect('/');
    }
}