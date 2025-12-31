<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use App\Models\Category;

class NoteController extends Controller
{
    public function index(){
        $notes = Note::all();
        return view ('notes.index', compact('notes'));
        
    }
    
    public function create(Request $request){
        $categories = Category::all();
        
        return view ('notes.create', [
            
            'categories' => $categories
            
            ]);
        
    }
    public function store(Request $request){
        
       $validated = $request -> validate([
            
            'title' => 'required',
            'description' => 'required',
            'category_id' => 'required|exists:categories,id'
            
            ]);
           
            
        Note::create($validated);
        
        return redirect()->route('notes.create')->with('success', 'Note created successfully');
        
    }
    
    public function edit(Note $note){
        
        return view ('notes.edit', [
            
            'note' => $note
            
            ]);
        
    }
    
    public function show(Note $note){
        
        return view ('notes.show', [
            
            'note' => $note
            
            ]);
        
    }
    
    public function update(Request $request, Note $note){
        
        $request->validate([
            'title' => 'required',
            'description' => 'required'
            
            ]);
            
        $note->update($request->all());
        
        return redirect()->route('notes.index');
        
    }
    public function destroy(Note $note){
        
        $note->delete();
        
        return redirect()->back();
        
    }
    
    
    
    
    
    
    
    
    
}
