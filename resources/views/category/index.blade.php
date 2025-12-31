@extends('layouts.app')

@section('content')
<main class="max-w-2xl mx-auto px-4 py-6">
    <div class="border border-gray-600 bg-[#e4e4e4] p-3">
       <table class="w-full text-xs border border-gray-700">
    <thead class="bg-[#c8c6c4] border-b border-gray-700">
        <tr>
            <th class="px-2 py-1 text-left">#</th>
            <th class="px-2 py-1 text-left">Category Name</th>
            <th class="px-2 py-1 text-left">Slug</th>
            <th class="px-2 py-1 text-left">Sub Category</th>
            <th class="px-2 py-1 text-right">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $category)
            <tr class="hover:bg-[#bab8b6]">
                <td class="px-2 py-1">{{ $loop->iteration }}</td>
                <td class="px-2 py-1">{{ $category->name }}</td>
                <td class="px-2 py-1">{{ $category->slug }}</td>
                <td class="px-2 py-1">
                    @if($category->subCategories->count() > 0)
                        @foreach($category->subCategories as $sub)
                            <span class="inline-block px-1 py-0.5 border border-gray-400 bg-white text-xs mr-1">
                                {{ $sub->name }}
                            </span>
                        @endforeach
                    @else
                        --
                    @endif
                </td>
                <td class="px-2 py-1 text-right space-x-1">
                    <a href="#" class="px-2 py-0.5 border border-gray-700 bg-white text-xs">View</a>
                    <a href="{{route('category.edit', $category)}}" class="px-2 py-0.5 border border-gray-700 bg-white text-xs">Edit</a>
                    <form action="#" method="POST" class="inline-block">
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
</main>
@endsection
