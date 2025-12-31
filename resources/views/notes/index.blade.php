@extends('layouts.app')
@section('content')

  
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-sm font-semibold">All Items</h2>
      <a href="{{route('notes.create')}}" class="px-3 py-1 border border-gray-600 bg-[#e4e4e4] text-sm">+ New Item</a>
    </div>

    <div class="border border-gray-600 bg-[#e4e4e4] p-3">
      <table class="w-full text-xs border border-gray-700">
        <thead class="bg-[#c8c6c4] border-b border-gray-700">
          <tr>
            <th class="px-2 py-1 text-left">#</th>
            <th class="px-2 py-1 text-left">Title</th>
            <th class="px-2 py-1 text-left">Category</th>
            <th class="px-2 py-1 text-left">Created</th>
            <th class="px-2 py-1 text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
            @foreach ($notes as $note)
          <tr class="hover:bg-[#bab8b6]">
              
            <td class="px-2 py-1">{{$loop->iteration}}</td>
            <td class="px-2 py-1">{{$note->title}}</td>
            <td class="px-2 py-1">{{$note->category->name}}</td>
            <td class="px-2 py-1">{{$note->created_at->diffForHumans()}}</td>
            <td class="px-2 py-1 text-right space-x-1">
              <a href="{{route('notes.show', $note)}}" class="px-2 py-0.5 border border-gray-700 bg-white text-xs">View</a>
              <a href="{{route('notes.edit', $note)}}" class="px-2 py-0.5 border border-gray-700 bg-white text-xs">Edit</a>
              <form action="{{route('notes.delete', $note)}}" method="POST" class="inline-block">
                  @csrf
                  @method('DELETE')
                <button type="submit" class="px-2 py-0.5 border border-gray-700 bg-white text-xs text-red-700">Delete</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  

@endsection