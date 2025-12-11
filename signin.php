<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <title>Spotify – Login</title>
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

    .remember {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      font-size: 13px;
    }

    .remember a {
      color: #1db954;
      text-decoration: none;
    }

    .remember a:hover {
      text-decoration: underline;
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

    .divider {
      text-align: center;
      margin: 20px 0;
      color: #a7a7a7;
      font-size: 13px;
      position: relative;
    }

    .divider::before,
    .divider::after {
      content: '';
      height: 1px;
      background: #2a2a2a;
      position: absolute;
      top: 50%;
      width: 45%;
    }

    .divider::before {
      left: 0;
    }

    .divider::after {
      right: 0;
    }

    .signup-link {
      text-align: center;
      font-size: 13px;
      color: #a7a7a7;
      margin-top: 30px;
    }

    .signup-link a {
      color: #fff;
      text-decoration: underline;
    }

    .signup-link a:hover {
      color: #1db954;
    }

.logs{
    display: flex;
    flex-direction: column;
    gap:20px;
    margin-right: 20px;

}
.log_item{
    display: flex;
    align-items:center;
    text-align: center;
    gap:15px;
    border:3px soild whitesmoke;
    background-color: #191414;
    border-radius: 50px;
    width:100%;
    cursor: pointer;
}
.log_item:hover{
    background-color: #1db954;
    transition: 0.3s;
}
.color{
    color:grey;
}
.log_item i{
    margin-left: 25px;
    font-size:large;
    
}
.log_item h4{
    color:whitesmoke;
    font-family:'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    font-size:medium;
    font-style: italic;
}

.cl{
    color: #1db954;
    text-shadow: 0 0 10px #1db954;
}


  </style>
</head>
<body>
  <div class="login-box">
    <img class="logo" src="https://storage.googleapis.com/pr-newsroom-wp/1/2018/11/Spotify_Logo_CMYK_Green.png" alt="Spotify Logo" /> 


    
    <h1>Log in to <span class="cl">Spotify</span></h1>
    <div class="logs">
        <div class="log_item">
            <i class="fa-brands fa-google"></i>
            <h4>continue with GOOGLE</h4>
        </div>
        <div class="log_item">
            <i class="fa-brands fa-facebook"></i>
            <h4>continue with FaceBook</h4>
        </div>
        <div class="log_item">
            <i class="fa-brands fa-apple"></i>
            <h4>continue with Apple</h4>
        </div>
        <div class="log_item">
            <i class="fa-solid fa-phone"></i>
           <h4 class="number">continue with number</h4>
        </div>

    </div>
    <hr class="color">
    <br>
    <br>

    <form action="login.php" method="post">
      <label for="username">Email </label>
      <input type="email" id="username" name="email" required>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>

      <div class="remember">
        <label><input type="checkbox"> Remember me</label>
        <a href="change.php" name ='change'>Forgot your password?</a>
      </div>

      <button type="submit" class="login-button" name="login">Log In</button>
    </form>

    <div class="divider">OR</div>

    <div class="signup-link">
      Don’t have an account? <a href="signup.php">Sign up for Spotify</a>
    </div>
  </div>
</body>
</html>



