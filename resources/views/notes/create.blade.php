@extends('layouts.app')
@section('content')

    <div class="border border-gray-600 bg-[#e4e4e4] p-4">
      <form action="{{route('notes.store')}}" method="POST" class="space-y-3 text-sm">
          @csrf
        <div>
          <label class="block mb-0.5">Title</label>
          <input type="text" name="title" class="w-full border border-gray-600 bg-white px-2 py-1 text-xs" placeholder="Item title">
        </div>
        <div>
          <label class="block mb-0.5">Description</label>
          <textarea rows="5" name="description" class="w-full border border-gray-600 bg-white px-2 py-1 text-xs"></textarea>
        </div>
        <div>
          <label class="block mb-0.5">Category</label>
          <select name="category_id" class="w-full border border-gray-600 bg-white px-2 py-1 text-xs">
            <option value="">-- Select Category --</option>
            @foreach($categories as $category)
            <option value="{{$category->id}}">{{$category->name}}</option>
            
            @endforeach
          </select>
        </div>
        <div class="flex justify-end space-x-2">
          <a href="index.html" class="px-3 py-1 border border-gray-700 bg-white text-xs">Cancel</a>
          <button type="submit" class="px-3 py-1 border border-gray-700 bg-white text-xs">Save</button>
        </div>
      </form>
    </div>

  
  @endsection