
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
    <h1 class="text-2xl font-bold text-orange-400 mb-4">Edit Menu</h1>

    <form action="{{route('admin.dish.updateDish', $dish->id)}}" method="POST" id="categoryForm" class="shadow-md rounded-lg p-6 space-y-4 bg-white" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="flex gap-6 items-start">
        <div class="flex-1">
          <label for="name" class="text-gray-700 font-medium mb-1 block">Dish Name</label>
          <input type="text" name="name" id="name" value="{{old('name', $dish->name)}}" class="border border-orange-400 py-2 px-4 rounded-lg w-full">
        </div>

        <div class="flex-1">
          <label for="description" class="text-gray-700 font-medium mb-1 block">Description</label>
          <textarea name="description" id="description" class="bg-gray-100 border border-orange-400 py-2 px-4 rounded-lg w-full">{{old('description', $dish->description)}}</textarea>
        </div>
      </div>

      <div class="flex gap-6 items-start">
        <div class="flex-1 items-start">
          <label for="image" class="text-gray-700 font-medium mb-1 block">Image</label>
          <input type="file" name="image" id="image" class="bg-gray-100 border border-orange-400 py-2 px-4 rounded-lg w-full">
           @if($dish->image)
              <img src="{{ asset('storage/'.$dish->image) }}" alt="Dish image" class="mt-2 w-20 h-20 object-cover rounded">
            @endif
        </div>

        <div class="flex-1">
          <label for="name" class="text-gray-700 font-medium mb-1 block">Price</label>
          <input type="number"  name="price" id="name" class="bg-gray-100 border border-orange-400 py-2 px-4 rounded-lg w-full" value="{{old('price', $dish->price)}}" placeholder="₱" min="0" step="0.01">
        </div>
      </div>

      <div>
        <label for="choices" class="text-gray-700 font-medium mb-1 block">Select Category:</label>
        <select id="choices" name="category_id" class="bg-gray-100 border border-orange-400 py-2 px-4 rounded-lg max-w-sm">
          <option value="" disabled>Select category</option>
            @foreach ($categories as $category)
              <option value="{{ $category->id }}" {{ $dish->category_id == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
              </option>
            @endforeach
        </select>
      </div>


      <button type="submit" class="bg-orange-400 text-white px-4 py-2 rounded-lg hover:bg-orange-500 transition">Save Menu Changes</button>
      <button type="button" class="bg-red-400 text-white px-4 py-2 rounded-lg hover:bg-orange-500 transition" onclick="document.getElementById('categoryForm').reset()">Cancel</button>
    </form>
  </div>
    
  @endsection

</body>
</html>








