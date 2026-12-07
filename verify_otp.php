<?php
session_start();

if (!isset($_SESSION['otp']) || !isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$message = '';

if (isset($_POST['verify_otp'])) {
    $user_otp = $_POST['otp'];

    if ($user_otp == $_SESSION['otp']) {
        $_SESSION['logged_in'] = true;
        $_SESSION['user_email'] = $_SESSION['email'];

        // Connect DB
        $conn = new mysqli("localhost", "root", "", "rainbow_funland");
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $email = $conn->real_escape_string($_SESSION['email']);
        $check = $conn->query("SELECT * FROM users WHERE email='$email'");

        if ($check->num_rows == 0) {
            $name = $conn->real_escape_string($_SESSION['name']);
            $password = $conn->real_escape_string($_SESSION['password']);
            $conn->query("INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')");
            $user_id = $conn->insert_id;
        } else {
            $user = $check->fetch_assoc();
            $user_id = $user['id'];
        }

        $_SESSION['user_id'] = $user_id;

        $redirect = isset($_SESSION['redirect']) ? $_SESSION['redirect'] : "home.php";
        unset($_SESSION['redirect']);
        header("Location: $redirect");
        exit();
    } else {
        $message = "❌ Invalid OTP. Please try again.";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP - Rainbow Funland</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4, #fad0c4);
            background-size: 400% 400%;
            animation: gradient 10s ease infinite;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes gradient {
            0% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }

        .otp-box {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 40px;
            text-align: center;
            width: 350px;
            color: white;
        }

        .otp-box h2 {
            margin-bottom: 20px;
        }

        input[type="text"] {
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 8px;
            margin-bottom: 20px;
            outline: none;
            font-size: 16px;
        }

        input[type="submit"] {
            background-color: #ff6ec4;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #ff87b8;
        }

        .error {
            color: #ffb3b3;
            font-weight: bold;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="otp-box">
        <h2>Enter OTP</h2>
        <form method="post">
            <input type="text" name="otp" placeholder="Enter OTP" required />
            <input type="submit" name="verify_otp" value="Verify OTP" />
        </form>
        <?php if ($message): ?>
            <div class="error"><?= $message ?></div>
        <?php endif; ?>
    </div>
</body>
</html>
