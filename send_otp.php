<?php
session_start();
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (isset($_POST['send_otp'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $otp = rand(100000, 999999);

    // Store in session
    $_SESSION['name'] = $name;
    $_SESSION['email'] = $email;
    $_SESSION['password'] = $password;
    $_SESSION['otp'] = $otp;

    // Send OTP Email
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Your SMTP host
        $mail->SMTPAuth = true;
        $mail->Username = 'srinivasan.29112004@gmail.com'; // Your email
        $mail->Password = 'rrrowcsyuwxqwuke'; // App password, not your Gmail login
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('your-email@gmail.com', 'Rainbow Funland');
        $mail->addAddress($email, $name);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Your Rainbow Funland OTP';
        $mail->Body    = "Hello <strong>$name</strong>,<br><br>Your OTP is: <strong>$otp</strong><br><br>Use this to log in to Rainbow Funland.";

        $mail->send();
        header("Location: verify_otp.php");
        exit();
    } catch (Exception $e) {
        echo "OTP could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    header("Location: login.php");
    exit();
}
