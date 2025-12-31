<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(){
        
        $categories = Category::with('subCategories')
                            ->whereNull('parent_id')
                            ->get();
                            
        return view('category.index', compact('categories'));
    }
    
    public function create(Request $request){
        
        $categories = Category::with('subCategories')
                        ->whereNull('parent_id')
                        ->get();
                        
        return view('category.create', compact('categories'));
        
    }
    
    public function store(Request $request){
        
       $validated = $request->validate([
            
            'name' => 'required',
            'slug' => 'required',
            'parent' => 'nullable|exists:categories,id'
          
           ]);
           
           Category::create([
               
               'name' => $validated['name'],
               'slug' => $validated['slug'],
               'parent_id' => $request->parent,
               
               ]);
           
          
         
        
        return redirect()->back()->with('success', 'Category created successfully');
    }
    
    public function edit(Category $category){
        
        $category = Category::with('subCategories')
                       // ->where ('parent_id')
                        ->get();
                        
            dd($category);
            
        return view('category.edit', [
            'category' => $category
            
            ]);
        
    }
}






































