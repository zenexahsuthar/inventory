<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-r from-yellow-50 to-gray-100">

  <div class="w-full max-w-5xl bg-white shadow-xl rounded-2xl overflow-hidden grid md:grid-cols-2">
    
    <!-- Left Section -->
    <div class="p-10 flex flex-col justify-center">
      <h1 class="text-3xl font-bold text-gray-800 mb-2">Welcome Back</h1>
      <p class="text-gray-500 mb-8">Sign in with a social account or enter your details.</p>

      <!-- Form -->
      <form class="space-y-5">
        <div>
          <label class="block text-sm text-gray-600">Email</label>
          <input type="email" placeholder="Enter your mail"
            class="mt-1 w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-yellow-400 focus:outline-none"/>
        </div>
        
        <div>
          <label class="block text-sm text-gray-600">Password</label>
          <input type="password" placeholder="********"
            class="mt-1 w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-yellow-400 focus:outline-none"/>
        </div>
        
        <div class="flex items-center justify-between text-sm">
          <label class="flex items-center space-x-2">
            <input type="checkbox" class="accent-yellow-400">
            <span>Remember me</span>
          </label>
          <a href="#" class="text-yellow-500 hover:underline">Forgot password?</a>
        </div>

        <button type="submit"
          class="w-full py-3 bg-yellow-400 hover:bg-yellow-500 text-white font-semibold rounded-xl shadow-md transition">
          Log in
        </button>
      </form>

      <!-- Social login -->
      <div class="mt-6 flex items-center">
        <div class="flex-grow border-t border-gray-300"></div>
        <span class="px-4 text-gray-500 text-sm">Or</span>
        <div class="flex-grow border-t border-gray-300"></div>
      </div>

      <div class="mt-6 flex gap-3">
        <button class="flex items-center justify-center w-1/2 py-3 border rounded-xl hover:bg-gray-50 transition">
          <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5 mr-2"/> Google
        </button>
        <button class="flex items-center justify-center w-1/2 py-3 border rounded-xl hover:bg-gray-50 transition">
          <img src="https://www.svgrepo.com/show/452210/apple-black.svg" class="w-5 h-5 mr-2"/> Apple
        </button>
      </div>

      <p class="mt-6 text-center text-sm text-gray-600">
        Don’t have an account? <a href="#" class="text-yellow-500 font-semibold hover:underline">Sign Up</a>
      </p>
    </div>

    <!-- Right Section -->
    <div class="bg-gray-50 flex items-center justify-center p-10">
      <div class="text-center">
        <img src="https://undraw.co/api/illustrations/flat/undraw_login_re_4vu2.svg"
             alt="Illustration" class="w-64 mx-auto">
      </div>
    </div>

  </div>
</body>
</html>