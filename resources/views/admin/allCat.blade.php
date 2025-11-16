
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

   @if(session('success'))
      <div class="text-green-600">{{session('success')}}</div>
    @endif

  <div class="overflow-x-auto">
    <table class="w-full bg-white shadow-md rounded-lg overflow-hidden">
      <thead class="bg-orange-400 text-white p-4">
        <tr>
          <th class="px-6 py-3 text-left text-sm font-semibold">Name</th>
          <th class="px-6 py-3 text-left text-sm font-semibold">Description</th>
          <th class="px-6 py-3 text-left text-sm font-semibold">Image</th>
          <th class="px-6 py-3 text-left text-sm font-semibold">Date</th>
          <th class="px-6 py-3 text-left text-sm font-semibold">Action</th>
        </tr>
      </thead>
    <tbody class="divide-y divide-gray-200">
      @if(!empty($categories))
        @foreach($categories as $cat)
        <tr class="hover:bg-gray-50 transition">
            <td class="px-6 py-4">{{ $cat->name }}</td>
            <td class="px-6 py-4 whitespace-normal break-words max-w-xs">{{ \Illuminate\Support\Str::limit($cat->description, 20, '...') }}</td>
            <td class="px-6 py-4">
                @if($cat->image)
                    <img src="{{ asset('storage/'.$cat->image) }}" alt="{{ $cat->name }}" class="w-12 h-12 object-cover rounded">
                @else
                    No Image
                @endif
            </td>
            <td class="px-6 py-4">{{ $cat->created_at->format('m/d/Y') }}</td> 
            <td class="px-6 py-4">
              <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-500 hover:text-red-700 transition bg-red-100 py-1 px-2 rounded-lg"><i class="fa-solid fa-trash"></i></button>
              </form>
              <form action="{{route('admin.categories.showEdit', $cat->id)}}" method="GET" class="inline">
                @csrf
                <button type="submit" class="text-blue-500 hover:text-blue-700 transition bg-blue-100 py-1 px-2 rounded-lg"><i class="fa-solid fa-pen-to-square"></i></button>
              </form>
            </td> 
        </tr>
        @endforeach
      @else
        <p>No categories available.</p>
      @endif
    </tbody>
    
    </table>
  </div>
    
  @endsection

</body>
</html>
