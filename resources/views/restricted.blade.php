<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <div class="flex items-center justify-center h-screen">
  <div>
    <img src="{{asset('assets/img/access_denied.svg')}}" class="w-64 p-4" alt="">
    <br>
    <h1 class="text-xl text-center text-gray-600 text-center font-bold">Access Denied</h1>
    <div class="w-full text-center my-4">
       <a href="{{route('dashboard')}}" class="text-center my-4 py-2 px-4 rounded-mf bg-red-800 font-semibold text-white" href="">All Application</a>
    </div>
  </div>
</div>
</body>
</html>