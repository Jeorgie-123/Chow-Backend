<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Admin Login</title>
</head>
<body>

  <div class="min-h-screen flex items-center justify-center bg-orange-500 bg-cover bg-center" style="background-image: url('{{ asset('images/admin.png') }}')">
    <div class="bg-white p-6 rounded-md max-w-md w-full shadow-lg">
      <h2 class="text-2xl font-bold mb-4 text-center text-orange-400">Admin Login</h2>
        <form method="post" action="{{ route('admin.login.submit') }}">
            @csrf
            <label class="block mb-2">Email</label>
            <input type="email" name="email" required class="w-full mb-4 p-2 border rounded-lg border-orange-400">

            <label class="block mb-2">Password</label>
            <input type="password" name="password" required class="w-full mb-4 p-2 border rounded-lg border-orange-400">

            <button type="submit" class="w-full bg-orange-500 text-white py-2 rounded hover:bg-orange-600">Login</button>
        </form>
        @if ($errors->any())
            <p class="text-red-500 mt-2">{{ $errors->first() }}</p>
        @endif
    </div>
  </div>
  
</body>
</html>