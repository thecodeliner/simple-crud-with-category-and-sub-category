@extends('layouts.app')
@section('content')
<main class="max-w-2xl mx-auto px-4 py-6">
    <div class="border border-gray-600 bg-[#e4e4e4] p-4 text-sm">
       
      <div class="mb-3">
        <label class="font-semibold block">Title:</label>
        <p class="border border-gray-600 bg-white px-2 py-1 text-xs mt-1">{{$note->title}}</p>
      </div>
      <div class="mb-3">
        <label class="font-semibold block">Description:</label>
        <div class="border border-gray-600 bg-white px-2 py-2 text-xs mt-1">
          {{$note->description}}
        </div>
      </div>
      <p class="text-xs text-gray-700">{{$note->created_at->diffForHumans()}}</p>

      <div class="mt-4 flex justify-end space-x-2">
        <a href="edit.html" class="px-3 py-1 border border-gray-700 bg-white text-xs">Edit</a>
        <a href="{{route('notes.index')}}" class="px-3 py-1 border border-gray-700 bg-white text-xs">Close</a>
      </div>
     
    </div>
  </main>
@endsection