
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">

  @extends('layouts.app')

  @section('content')
  <div class="p-6">
    <h1 class="text-2xl font-bold text-orange-400 mb-4">Edit Category</h1>

    <form action="{{route('admin.categories.update', $cat->id)}}" method="POST" id="categoryForm" class="shadow-md rounded-lg p-6 space-y-4 bg-white"  enctype="multipart/form-data" > 
      @csrf
       @method('PUT')
      <div class="flex gap-6 items-start">
        <div class="flex-1">
          <label for="name" class="text-gray-700 font-medium mb-1 block">Category Name</label>
          <input type="text" name="name" id="name" class="bg-gray-100 border border-orange-400 py-2 px-4 rounded-lg w-full" value="{{old('name', $cat->name)}}">
        </div>

        <div class="flex-1">
          <label for="image" class="text-gray-700 font-medium mb-1 block">Category Image</label>
          <input type="file" name="image" id="image" class="bg-gray-100 border border-orange-400 py-2 px-4 rounded-lg w-full">
            @if($cat->image)
              <img src="{{ asset('storage/'.$cat->image) }}" alt="Category image" class="mt-2 w-20 h-20 object-cover rounded">
            @endif
        </div>
      </div>

      <div>
        <label for="description" class="block text-gray-700 font-medium mb-1">Description</label>
        <textarea name="description" id="description" rows="3" class="bg-gray-100 border border-orange-400 py-2 px-4 rounded-lg w-full">{{ old('description', $cat->description) }}</textarea>
      </div>

      <button type="submit" class="bg-orange-400 text-white px-4 py-2 rounded-lg hover:bg-orange-500 transition">Save changes Category</button>
      <button type="button" class="bg-red-400 text-white px-4 py-2 rounded-lg hover:bg-orange-500 transition" onclick="document.getElementById('categoryForm').reset()">Cancel</button>
    </form>
  </div>
    
  @endsection

</body>
</html>








