<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Rainbow Funland - OTP Login</title>
  <link rel="stylesheet" href="style.css"> <!-- Optional, for shared styles -->
  <style>
    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
      font-family: 'Comic Sans MS', cursive, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      overflow: hidden;
    }
    .login-box {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      box-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
      padding: 30px;
      width: 320px;
      backdrop-filter: blur(10px);
      color: white;
      text-align: center;
      animation: popin 0.6s ease-out;
    }

    @keyframes popin {
      0% { transform: scale(0.8); opacity: 0; }
      100% { transform: scale(1); opacity: 1; }
    }

    .login-box h2 {
      font-size: 28px;
      margin-bottom: 20px;
      color: #fff;
      text-shadow: 1px 1px 2px #000;
    }

    .login-box input[type="text"],
    .login-box input[type="email"],
    .login-box input[type="password"] {
      width: 90%;
      padding: 10px;
      margin: 10px 0;
      border: none;
      border-radius: 12px;
      background: rgba(255,255,255,0.3);
      color: white;
      font-size: 16px;
      outline: none;
    }

    .login-box input::placeholder {
      color: rgba(255,255,255,0.8);
    }

    .login-box button {
      background: #ff6f91;
      border: none;
      padding: 12px 20px;
      border-radius: 15px;
      font-size: 16px;
      color: white;
      margin-top: 15px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .login-box button:hover {
      background: #ff4e74;
    }
  </style>
</head>
<body>

  <div class="login-box">
    <h2>Login & Book</h2>
    <form action="send_otp.php" method="POST">
      <input type="text" name="name" placeholder="Your Name" required><br>
      <input type="email" name="email" placeholder="Your Email" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <button type="submit" name="send_otp">Send OTP</button>
    </form>
  </div>

</body>
</html>
