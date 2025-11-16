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

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-lg shadow flex justify-between items-center">
      <i class="fa-solid fa-layer-group text-orange-400 text-5xl"></i>
      <div class="justify-end">
        <h2 class="text-lg font-semibold">Categories</h2>
        <p class="mt-2 text-3xl font-bold text-blue-600 text-end">{{$categoriesCount}}</p>
      </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow flex justify-between items-center">
      <i class="fa-solid fa-spoon text-orange-400 text-5xl"></i>
      <div class="justify-end">
        <h2 class="text-lg font-semibold">Dishes</h2>
        <p class="mt-2 text-3xl font-bold text-blue-600 text-end">{{$dishCount}}</p>
      </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow flex justify-between items-center">
      <i class="fa-solid fa-users text-orange-400 text-5xl"></i>
      <div class="justify-end">
        <h2 class="text-lg font-semibold">Users</h2>
        <p class="mt-2 text-3xl font-bold text-blue-600 text-end">{{$usersCount}}</p>
      </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow flex justify-between items-center">
      <i class="fa-solid fa-cart-shopping text-orange-400 text-5xl"></i>
      <div class="justify-end">
        <h2 class="text-lg font-semibold">Total Orders</h2>
        <p class="mt-2 text-3xl font-bold text-blue-600 text-end">{{$OrdersCount}}</p>
      </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow flex justify-between items-center">
      <i class="fa-solid fa-spinner text-orange-400 text-5xl"></i>
      <div class="justify-end">
        <h2 class="text-lg font-semibold">Processing Orders</h2>
        <p class="mt-2 text-3xl font-bold text-blue-600 text-end">{{ $processingCount }}</p>
      </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow flex justify-between items-center">
      <i class="fa-solid fa-truck text-orange-400 text-5xl"></i>
      <div class="justify-end">
        <h2 class="text-lg font-semibold">On the Way Orders</h2>
        <p class="mt-2 text-3xl font-bold text-blue-600 text-end">{{ $onTheWayCount }}</p>
      </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow flex justify-between items-center">
      <i class="fa-solid fa-check text-orange-400 text-5xl"></i>
      <div class="justify-end">
        <h2 class="text-lg font-semibold">Delivered Orders</h2>
        <p class="mt-2 text-3xl font-bold text-blue-600 text-end">{{ $deliveredCount }}</p>
      </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow flex justify-between items-center">
      <i class="fa-solid fa-circle-xmark text-orange-400 text-5xl"></i>
      <div class="justify-end">
        <h2 class="text-lg font-semibold">Cancelled Orders</h2>
        <p class="mt-2 text-3xl font-bold text-blue-600 text-end">{{ $cancelledCount }}</p>
      </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow flex justify-between items-center">
      <i class="fa-solid fa-dollar-sign text-orange-400 text-5xl"></i>
      <div class="justify-end">
        <h2 class="text-lg font-semibold">Total Earnings</h2>
        <p class="mt-2 text-3xl font-bold text-blue-600 text-end">679</p>
      </div>
    </div>
  </div>
@endsection
</body>
</html>