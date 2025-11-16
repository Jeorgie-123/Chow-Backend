<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">
    <aside class="w-64 bg-white text-black min-h-screen shadow">
      <div class="p-6 text-2xl font-bold text-orange-400">Admin Panel</div>
        <nav class="p-4">
          <a href="{{route('admin.dashboard')}}" class="block py-2 px-4 rounded hover:text-orange-400 {{ request()->routeIs('admin.dashboard') ? 'text-orange-400' : 'hover:text-orange-400' }}">Dashboard</a>
          <a href="{{route('admin.users')}}" class="block py-2 px-4 rounded hover:text-orange-400 {{ request()->routeIs('admin.users') ? 'text-orange-400' : 'hover:text-orange-400' }}">Users</a>
          
            <!-- Categories -->
             @php
              $isCategoryActive = request()->routeIs('admin.categories.index') || request()->routeIs('admin.categories.create');
            @endphp
            <div x-data="{ openCategories: {{ $isCategoryActive ? 'true' : 'false' }} }" class="space-y-1">
              <button @click="openCategories = !openCategories" class="w-full text-left py-2 px-4 rounded flex justify-between items-center hover:text-orange-400">
                Categories
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform transition-transform" :class="{ 'rotate-90': openCategories }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </button>

              <div x-show="openCategories" x-transition class="ml-6 space-y-1" x-cloak>
                <a href="{{route('admin.categories.create')}}" class="block py-1 px-4 rounded text-sm hover:text-orange-400 {{ request()->routeIs('admin.categories.create') ? 'text-orange-400' : 'hover:text-orange-400' }}">Add Category</a>
                <a href="{{route('admin.categories.index')}}" class="block py-1 px-4 rounded text-sm hover:text-orange-400 {{ request()->routeIs('admin.categories.index') ? 'text-orange-400' : 'hover:text-orange-400' }}">All Categories</a>
              </div>
            </div>

            <!-- Menu -->
            @php
              $isMenuActive = request()->routeIs('admin.dishes.create') || request()->routeIs('admin.dishes.index');
            @endphp 
            <div x-data="{ openMenu: {{ $isMenuActive ? 'true' : 'false' }} }" class="space-y-1">
              <button @click="openMenu = !openMenu" class="w-full text-left py-2 px-4 rounded flex justify-between items-center hover:text-orange-400">Menu
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform transition-transform" :class="{ 'rotate-90': openMenu }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </button> 

              <div x-show="openMenu" x-transition class="ml-6 space-y-1" x-cloak>
                <a href="{{route('admin.dishes.create')}}" class="block py-1 px-4 rounded text-sm hover:text-orange-400 {{ request()->routeIs('admin.dishes.create') ? 'text-orange-400' : 'hover:text-orange-400' }}">Add Menu</a>
                <a href="{{route('admin.dishes.index')}}" class="block py-1 px-4 rounded text-sm hover:text-orange-400 {{ request()->routeIs('admin.dishes.index') ? 'text-orange-400' : 'hover:text-orange-400' }}">All Menu</a>
              </div>
            </div>

          <a href="{{route('admin.orders')}}" class="py-2 px-4 rounded hover:text-orange-400 {{ request()->routeIs('admin.orders') ? 'text-orange-400' : 'hover:text-orange-400' }}">Orders</a>
        </nav>
      </aside>

      <!-- Navbar -->
      <div class="flex-1 flex flex-col">
        <header class="bg-white shadow p-4 flex items-center justify-between">
          <h1 class="text-xl font-semibold text-orange-400">
            @if (Route::is('admin.dashboard'))
              Dashboard 
            @elseif (Route::is('admin.users'))
              Users
            @elseif (Route::is('admin.categories.index'))
              All Categories
            @elseif (Route::is('admin.dishes.index'))
              All Menu
            @elseif (Route::is('admin.orders'))
              Orders
            @endif 
          </h1>
            <div class="relative flex items-center gap-4" x-data="{ open: false }">
              @php
                  $notifications = auth()->user()->unreadNotifications;
              @endphp

              {{-- Bell --}}
              <i @click="open = !open" class="fa-solid fa-bell text-orange-300 cursor-pointer hover:text-orange-600 relative text-2xl">
                <span id="notification-count" class="absolute top-0 right-0 bg-red-500 text-white rounded-full px-1 text-xs" 
                  @if($notifications->count() === 0) style="display:none;" @endif>
                {{ $notifications->count() }}
                </span>
              </i>

              {{-- Dropdown --}}
              <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 bg-white shadow-md rounded-lg w-72 max-h-96 overflow-y-auto z-50 transition-all duration-300" style="display: none;">
                @forelse($notifications as $notification)
                  <a href="{{ route('admin.orders', $notification->data['order_id']) }}" class="block p-2 border-b border-gray-200 hover:bg-gray-100 notification-item"data-id="{{ $notification->id }}">
                    {{ $notification->data['message'] }}
                    <span class="text-gray-400 text-xs block">₱{{ $notification->data['amount'] }}</span>
                  </a>
                @empty
                  <div class="p-2 text-gray-400">No new orders</div>
                @endforelse
            </div>
            <h1>Hi, {{ Auth::user()->name }}</h1>
          </div>
        </header>
        <main class="p-6">
          @yield('content')
        </main>
      </div>

    @stack('scripts')
    <script>
      //Notification
      document.addEventListener('DOMContentLoaded', function() {
      const items = document.querySelectorAll('.notification-item');

      items.forEach(item => {
        item.addEventListener('click', function(e) {
          e.preventDefault(); // Prevent immediate redirect

          const notificationId = this.dataset.id;
          const href = this.getAttribute('href');

          fetch(`/notifications/${notificationId}/read`, {
              method: 'PATCH',
              headers: {
                  'X-CSRF-TOKEN': '{{ csrf_token() }}',
                  'Accept': 'application/json',
              },
          })
          .then(res => res.json())
          .then(data => {
              if(data.success){
                  // Remove the clicked notification from DOM
                  this.remove();

                  // Update the badge count
                  const countElem = document.getElementById('notification-count');
                  let count = parseInt(countElem.textContent);
                  count -= 1;
                  if(count <= 0){
                      countElem.style.display = 'none';
                  } else {
                      countElem.textContent = count;
                  }

                  // Redirect to order page
                  window.location.href = href;
              }
          });
        });
      });
    });
    </script>

</body>
</html>
