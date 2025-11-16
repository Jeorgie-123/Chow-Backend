<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Document</title>
</head>
<body>

  @extends('layouts.app')
  @section('content')
    
  <div class="border border-orange-400 rounded-lg p-3 w-full  bg-white space-y-5">
    <div class="justify-between flex">
      <div class="flex items-center space-x-1">
        <h1>Show</h1>
        <select id="" name="" class="bg-gray-100 border border-orange-400 py-1 px-2 rounded-lg max-w-sm">
          <option value="" disabled selected>10</option>
        </select>
        <h1>entries</h1>
      </div>

    </div>

    <div class="overflow-x-auto">
      <table class="shadow-md rounded-lg overflow-hidden w-full">
        <thead class="bg-orange-400 p-2 text-whie w-full">
          <tr class="text-white text-start">
            <th class="px-6 py-3 text-left text-md font-semibold">User</th>
            <th class="px-6 py-3 text-left text-md font-semibold">Title</th>
            <th class="px-6 py-3 text-left text-md font-semibold">Quantity</th>
            <th class="px-6 py-3 text-left text-md font-semibold">Total</th>
            <th class="px-6 py-3 text-left text-md font-semibold">Address</th>
            <th class="px-6 py-3 text-left text-md font-semibold">Notes</th>
            <th class="px-6 py-3 text-left text-md font-semibold">Status</th>
            <th class="px-6 py-3 text-left text-md font-semibold">Place</th>
            <th class="px-6 py-3 text-left text-md font-semibold">Reg-Date</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-200 text-start">
            @foreach($orders as $order)
              @foreach($order->dishes as $dish)
                <tr>
                  <td class="px-4 py-2">{{ $order->user->name }}</td>
                  <td class="px-4 py-2">{{ $dish->dish->name }}</td>
                  <td class="px-4 py-2">{{ $dish->quantity }}</td>
                  <td class="px-4 py-2">₱{{ number_format($dish->quantity * $dish->price, 2) }}</td>
                  <td class="px-4 py-2">{{ $order->user->address }}</td>
                  <td class="px-4 py-2">{{ $dish->notes }}</td>
                  <td class="px-4 py-2">{{ ucfirst($order->status) }}</td>
                  <td class="px-6 py-4">
                    <form action="{{ route('orderDish.updatePlace', $dish->id) }}" method="POST">
                      @csrf
                      @method('PATCH')
                      <select name="place" onchange="this.form.submit()" class="rounded-lg font-semibold text-black
                          {{ $dish->place === 'Processing' ? 'bg-gray-200' : 
                          ($dish->place === 'On the way' ? 'bg-blue-200' : 
                          ($dish->place === 'Delivered' ? 'bg-green-200' : 'bg-red-200')) }}">
                        <option value="Processing" {{ $dish->place == 'Processing' ? 'selected' : '' }}>Processing</option>
                        <option value="On the way" {{ $dish->place == 'On the way' ? 'selected' : '' }}>On the way</option>
                        <option value="Delivered" {{ $dish->place == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="Cancelled" {{ $dish->place == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                      </select>
                    </form>
                  </td>
                  <td class="px-4 py-2">{{ $order->created_at->format('m/d/Y') }}</td>
                </tr>
              @endforeach
            @endforeach
        </tbody>
      </table>
    </div>
  </div>
  @endsection
</body>
</html>