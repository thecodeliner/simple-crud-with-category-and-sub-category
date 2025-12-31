<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Items — VB6 CRUD</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style> body { font-family: Tahoma, Verdana, sans-serif; } </style>
</head>
<body class="bg-[#d4d0c8] text-gray-800">
  <header class="border-b border-gray-500 bg-[#e4e4e4]">
    <div class="max-w-2xl mx-auto px-4 py-3 flex items-center justify-between">
      <h1 class="text-base font-semibold">Items</h1>
      <nav class="space-x-3 text-sm">
        <a href="{{route('notes.index')}}" class="underline">Home</a>
        <a href="{{route('notes.create')}}" class="underline">Create</a>
        
         <div class="inline-block relative group">
        <span class="underline cursor-pointer">Notes ▼</span>
        <div class="absolute left-0 mt-1 bg-white border border-gray-600 text-left text-xs opacity-0 group-hover:opacity-100 transition-opacity duration-200">
           <a href="{{route('notes.create')}}" class="block px-2 py-1 hover:bg-gray-200">Create Note</a>
            <a href="{{route('notes.index')}}" class="block px-2 py-1 hover:bg-gray-200">All Notes</a>
        
        </div>
        </div>
        
        <div class="inline-block relative group">
        <span class="underline cursor-pointer">Categories ▼</span>
        <div class="absolute left-0 mt-1 bg-white border border-gray-600 text-left text-xs opacity-0 group-hover:opacity-100 transition-opacity duration-200">
           <a href="{{route('category.create')}}" class="block px-2 py-1 hover:bg-gray-200">Create</a>
            <a href="{{route('category.index')}}" class="block px-2 py-1 hover:bg-gray-200">View All</a>
        
        </div>
        </div>
        
        <a href="auth/login.html" class="underline">Login</a>
        <a href="auth/register.html" class="underline">Register</a>
        </nav>
    </div>
  </header>
  
<main class="max-w-2xl mx-auto px-4 py-6">
   <div class="success ">
    @if(@session('success'))
        
        <p class=" bg-green-200 rounded px-2 py-1 mb-1">{{session('success')}}</p>
        
    @endif
    
    @if($errors ->any())
        <ul>
            @foreach($errors->all() as $error)
            
            <li class=" bg-red-200 rounded px-2 py-1 mb-1">{{$error}}</li>
            
            @endforeach
        </ul>
        
        
    @endif
    </div>
  
  @yield('content')
  
 
</main>  
  </body>
</html>
