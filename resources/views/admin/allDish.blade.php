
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
<div class="flex items-center mb-4">
    <div>
        @if(session('success'))
            <div class="text-green-600">{{ session('success') }}</div>
        @endif
    </div>

    <div class="ml-auto w-1/3">
        <input type="text" id="searchInput" placeholder="Search menu..." class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none">
    </div>
</div>

<div class="overflow-x-auto">
    <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
        <thead class="bg-orange-400 text-white p-4 text-left">
            <tr>
                <th class="px-6 py-3">Name</th>
                <th class="px-6 py-3">Category</th>
                <th class="px-6 py-3">Description</th>
                <th class="px-6 py-3">Image</th>
                <th class="px-6 py-3">Price</th>
                <th class="px-6 py-3">Date</th>
                <th class="px-6 py-3">Action</th>
            </tr>
        </thead>
        <tbody id="dishTable" class="divide-y divide-gray-200">
            @foreach($dishes as $dish)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">{{ $dish->name }}</td>
                    <td class="px-6 py-4">{{ $dish->category->name ?? '' }}</td>
                    <td class="px-6 py-4 whitespace-normal break-words max-w-xs">
                        {{ \Illuminate\Support\Str::limit($dish->description, 20, '...') }}
                    </td>
                    <td class="px-6 py-4">
                        @if($dish->image)
                            <img src="{{ asset('storage/'.$dish->image) }}" alt="{{ $dish->name }}" 
                                 class="w-12 h-12 object-cover rounded">
                        @else
                            No Image
                        @endif
                    </td>
                    <td class="px-6 py-4">₱{{ number_format($dish->price, 2) }}</td>
                    <td class="px-6 py-4">{{ $dish->created_at->format('m/d/Y') }}</td>
                    <td class="px-6 py-4 flex items-center mt-4 space-x-1">
                        <form action="{{ route('admin.dishes.destroy', $dish->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 transition bg-red-100 py-1 px-2 rounded-lg">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                        <form action="{{ route('admin.dish.showEdit', $dish->id) }}" method="GET" class="inline">
                            <button type="submit" class="text-blue-500 hover:text-blue-700 transition bg-blue-100 py-1 px-2 rounded-lg">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
const csrfToken = '{{ csrf_token() }}';

function renderDishes(data) {
    const tbody = document.getElementById('dishTable');
    tbody.innerHTML = "";

    if (data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-gray-500">No results found</td></tr>`;
        return;
    }

    data.forEach(dish => {
        tbody.innerHTML += `
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">${dish.name}</td>
                <td class="px-6 py-4">${dish.category ? dish.category.name : ''}</td>
                <td class="px-6 py-4 whitespace-normal break-words max-w-xs">
                    ${dish.description ? dish.description.substring(0,20)+'...' : ''}
                </td>
                <td class="px-6 py-4">
                    ${dish.image ? `<img src="/storage/${dish.image}" alt="${dish.name}" class="w-12 h-12 object-cover rounded">` : 'No Image'}
                </td>
                <td class="px-6 py-4">₱${parseFloat(dish.price).toFixed(2)}</td>
                <td class="px-6 py-4">${new Date(dish.created_at).toLocaleDateString()}</td>
                <td class="px-6 py-4 flex items-center mt-4 space-x-1">
                    <form action="/admin/dishes/${dish.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="text-red-500 hover:text-red-700 transition bg-red-100 py-1 px-2 rounded-lg">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                    <form action="/admin/dishes/${dish.id}/edit" method="GET" class="inline">
                        <button type="submit" class="text-blue-500 hover:text-blue-700 transition bg-blue-100 py-1 px-2 rounded-lg">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                    </form>
                </td>
            </tr>
        `;
    });
}

// Search functionality
document.getElementById('searchInput').addEventListener('keyup', function() {
    const query = this.value.trim();

    fetch("{{ route('search.menu') }}?query=" + encodeURIComponent(query), {
        headers: { "X-Requested-With": "XMLHttpRequest" }
    })
    .then(response => response.json())
    .then(data => renderDishes(data));
});
</script>
@endpush

</body>
</html>
