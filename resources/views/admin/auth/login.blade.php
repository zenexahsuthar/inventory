<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Page</title>

  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      height: 100vh;
    }

    .container {
      display: flex;
      height: 100vh;
    }

    /* Left image section with gradient overlay */
    .image-section {
      flex: 1;
      background: 
        linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.8)), /* overlay */
        url('{{asset("assets/img/login.jpg")}}') no-repeat center center;
      background-size: cover;
      background-color: #f0f0f0;
    }

    /* Right login section */
    .login-section {
      flex: 1;
      background-color: #d3d3d3;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-box {
      background-color: white;
      padding: 40px 30px;
      border-radius: 8px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 350px;
      text-align: center;
    }

    .login-box h2 {
      margin-bottom: 20px;
      font-size: 24px;
    }

    .login-box input[type="text"],
    .login-box input[type="password"] {
      width: 90%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 3px;
      font-size: 16px;
    }

    .forgot-link {
      text-align: right;
      margin-bottom: 15px;
      margin-right: 5%;
    }

    .login-box button {
      background-color: red;
      color: white;
      padding: 10px 25px;
      border: none;
      border-radius: 20px;
      font-size: 16px;
      cursor: pointer;
    }

    .login-box button:hover {
      background-color: darkred;
    }

    /* Mobile layout */
    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        height: auto;
      }
      
      .image-section,
      .login-section {
        flex: none;
        height: 50vh;
      }
    }

    <?php // value="5}2XV4V;9r"?>
  </style>
</head>
<body>
  <div class="container">
    <div class="image-section"></div>
    <div class="login-section">
      <div class="login-box">
        <img src="{{asset('assets/img/logo.png')}}" style="height:80px;" alt="">
        <h2>Login</h2>
        <form id="loginForm" method="POST" action="">
            @csrf
          <input type="text" name="username"  id="username" placeholder="Username" required />
          <input type="password" name="password"  id="password" placeholder="Password" required />

          <div class="forgot-link">
            <a href="#">Forgot Password?</a>
          </div>
          <button type="submit">SignIn</button>
        </form>
        @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
      </div>
    </div>
  </div>

  <script>
    const form = document.getElementById('loginForm');
    form.addEventListener('submit', function(event) {
      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value.trim();

      if (!username || !password) {
        alert('Please fill in both username and password.');
        event.preventDefault();
      }
    });
  </script>
</body>
</html>
