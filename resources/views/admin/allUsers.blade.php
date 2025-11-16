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

    @if(session('error'))
      <div class="text-red-600">{{session('error')}}</div>
    @endif
    
    <div class="overflow-x-auto w-full">
      <table class="w-full bg-white shadow-md rounded-lg overflow-hidden">
        <thead class="bg-orange-400 text-white">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold">Full Name</th>
            <th class="px-6 py-3 text-left text-sm font-semibold">Role</th>
            <th class="px-6 py-3 text-left text-sm font-semibold">Email</th>
            <th class="px-6 py-3 text-left text-sm font-semibold">Phone</th>
            <th class="px-6 py-3 text-left text-sm font-semibold">Reg. Date</th>
            <th class="px-6 py-3 text-left text-sm font-semibold">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          @foreach($users as $uu)
          <tr class="hover:bg-gray-50 transition">
            <td class="px-6 py-4">{{$uu->name}}</td>
            <td class="px-6 py-4">{{$uu->role}}</td>
            <td class="px-6 py-4">{{$uu->email}}</td>
            <td class="px-6 py-4">{{$uu->phone}}</td>
            <td class="px-6 py-4">{{$uu->created_at->format('m/d/Y')}}</td>
            <td class="px-6 py-4">
              <form action="{{ route('admin.users.destroy', $uu->id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-500 hover:text-red-700 transition">✖</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
@endsection
</body>
</html>