<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Invrentory Management | Login Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-r from-yellow-50 to-gray-100">

  <div class="w-full max-w-5xl bg-white shadow-xl rounded-2xl overflow-hidden grid md:grid-cols-2">
    
    <!-- Left Section -->
    <div class="bg-gray-50 p-10 flex flex-col justify-center">
      <p class="text-gray-700 font-semibold text-lg mt-6">Welcome Back</p>
      <h1 class="text-2xl uppercase font-bold text-gray-800 mb-8">Inventory Management</h1>

      <!-- Form -->
      <form class="space-y-5" method="POST">
        @csrf
        <div>
          <label class="block text-sm text-gray-600">Email</label>
          <input type="email" name="username" required placeholder="Enter your email"
            class="mt-1 w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-yellow-400 focus:outline-none"/>
        </div>
        
        <div>
          <label class="block text-sm text-gray-600">Password</label>
          <input type="password" name="password"  required placeholder="********"
            class="mt-1 w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-yellow-400 focus:outline-none"/>
        </div>
        
        {{-- <div class="flex items-center justify-between text-sm">
          <label class="flex items-center space-x-2">
            <input type="checkbox" class="accent-yellow-400">
            <span>Remember me</span>
          </label>
          <a href="#" class="text-yellow-500 hover:underline">Forgot password?</a>
        </div> --}}

        <button type="submit"
          class="w-full py-3 bg-yellow-400 hover:bg-yellow-500 text-white font-semibold rounded-xl shadow-md transition">
          Log in
        </button>
      </form>
    </div>

    <!-- Right Section -->
    <div class="flex items-center justify-center p-2">
      <div class="text-center">
        <img src="{{asset('assets/img/login.png')}}"
             alt="Illustration" class="w-72 mx-auto">
      </div>
    </div>

  </div>
</body>
</html>