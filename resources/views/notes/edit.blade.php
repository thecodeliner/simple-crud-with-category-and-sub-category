@extends('layouts.app')
@section('content')
<main class="max-w-2xl mx-auto px-4 py-6">
    <div class="border border-gray-600 bg-[#e4e4e4] p-4">
      <form action="{{route('notes.update', $note)}}" method="POST" class="space-y-3 text-sm">
          @csrf
          @method('PUT')
          
        <!-- Add @csrf and @method('PUT') in Blade -->
        <div>
          <label class="block mb-0.5">Title</label>
          <input name="title" type="text" value="{{$note->title}}" class="w-full border border-gray-600 bg-white px-2 py-1 text-xs">
        </div>
        <div>
          <label class="block mb-0.5">Description</label>
          <textarea name="description" rows="5" class="w-full border border-gray-600 bg-white px-2 py-1 text-xs">{{$note->description}}</textarea>
        </div>
        <div class="flex justify-between items-center">
           <div class="space-x-2">
            <a href="{{route('notes.index')}}" class="px-3 py-1 border border-gray-700 bg-white text-xs">Cancel</a>
            <button type="submit" class="px-3 py-1 border border-gray-700 bg-white text-xs">Update</button>
          </div>
        </div>
      </form>
    </div>
  </main>
@endsection