<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
* {
      box-sizing: border-box;
      font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    }

    body {
      margin: 0;
      background-color: #191414;
      color: white;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding-top: 60px;
      min-height: 100vh;
    }
   
    .login-box {
      background-color: #000;
      padding: 50px 40px;
      width: 100%;
      max-width: 400px;
      border-radius: 8px;
      box-shadow: 0 0 50px rgba(0, 0, 0, 0.8);
    }
    
    .login-box:hover{
      box-shadow: 0 19px 10px  #0c140f;
      background:linear-gradient(to bottom, #3a3a3a, #121212);
    }

    .logo {
      display: block;
      margin: 0 auto 30px;
      width: 100px;
      color:whitesmoke;

    }

    h1 {
      font-size: 24px;
      text-align: center;
      margin-bottom: 30px;
    }

    label {
      display: block;
      font-size: 14px;
      margin-bottom: 6px;
    }
    h4{
    
      font-size: 24px;
      text-align: center;
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      background-color: #121212;
      border: 1px solid #878787;
      color: white;
      border-radius: 4px;
    }
    .login-button {
      width: 100%;
      background-color: #1db954;
      color: black;
      font-weight: bold;
      padding: 14px;
      border: none;
      border-radius: 24px;
      cursor: pointer;
      font-size: 14px;
      transition: background-color 0.3s ease;
    }

    .login-button:hover {
      background-color: #1ed760;
    }

        </style>
</head>
<body>
    <form action="forgot.php" method="post">
    <div class="login-box">
    <img class="logo" src="https://storage.googleapis.com/pr-newsroom-wp/1/2018/11/Spotify_Logo_CMYK_Green.png" alt="Spotify Logo" /> 
  

    
    <h1>Log in to <span class="cl">Spotify</span></h1>
    <h4>change the password </h4>
    <label for="username">Email </label>
      <input type="email" id="username" name="email" required>
 
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>
    <label for="password">Confirm Password</label>
      <input type="password" id="password" name="cpassword" required>
    <button type="submit" class="login-button" name="forgot">Log In</button>
</div>
</form>
</body>
</html>