@extends('layouts.app')
@section('content')


<div class="border border-gray-600 bg-[#e4e4e4] p-4">
    
    
    
<form action="{{route('category.store')}}" method="POST" class="space-y-3 text-sm">
    @csrf
        <div>
        <label class="block mb-0.5">Category Name</label>
        <input type="text" name="name" id="name" class="w-full border border-gray-600 bg-white px-2 py-1 text-xs" placeholder="Enter category name">
        </div>
        <div>
        <label class="block mb-0.5">Slug</label>
        <input type="text" name="slug" id="slug" class="w-full border border-gray-600 bg-white px-2 py-1 text-xs" placeholder="Enter slug">
        </div>
        
        <div>
        <label class="block mb-0.5">Parent Category</label>
        <select name="parent" class="w-full border border-gray-600 bg-white px-2 py-1 text-xs">
            <option>--Select Parent Category--</option>
            @foreach($categories as $category)
            <option value="{{$category->id}}">
                {{$category->name}}
            </option>
            
             @foreach($category->subCategories as $sub)
            <option value="{{$sub->id}}">
                 —{{$sub->name}}
            </option>
            @endforeach
            @endforeach
        </select>
        </div>
        
        <div class="flex justify-end space-x-2">
        <a href="{{route('notes.index')}}" class="px-3 py-1 border border-gray-700 bg-white text-xs">Cancel</a>
        <button type="submit" class="px-3 py-1 border border-gray-700 bg-white text-xs">Save</button>
        </div>
</form>

</div>

<script>
  const name = document.getElementById('name');
  const slug = document.getElementById('slug');

  name.addEventListener('input', function() {
    let val = name.value.toLowerCase()
                        .trim()
                        .replace(/[^\w\s-]/g, '')  // remove non-word chars
                        .replace(/\s+/g, '-')      // replace spaces with dash
                        .replace(/-+/g, '-');      // remove multiple dashes
    slug.value = val;
  });
    
</script>

@endsection