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
        box-shadow: 0 19px 10px #121212;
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
  
      input[type="text"],
      input[type="password"] ,input[type="number"],input[type="email"]{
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
      .cl{
    color: #1db954;
    text-shadow: 0 0 10px #1db954;
}

    </style>

</head>
<body>
    <div class="login-box">
        <img class="logo" src="https://storage.googleapis.com/pr-newsroom-wp/1/2018/11/Spotify_Logo_CMYK_Green.png" alt="Spotify Logo" /> 
    
    
        
        <h1>Sign Up to <span class="cl">Spotify</span></h1>
    <form method="post" action="register.php">
        <label for="fname">First Name</label>
        <input type="text" id="firstname" name="fname" required>
        <label for="lname">Last Name</label>
        <input type="text" id="lastname" name="lname" required>
        <label for="username">Email </label>
        <input type="email" id="username" name="email" required>
  
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <label for="number">Phone Number</label>
        <input type="number" id="phonenumber" name="phonenum" required>
        
  
        <button type="submit" class="login-button" name="signup">Sign Up</button>
      </form>
</body>
</html>