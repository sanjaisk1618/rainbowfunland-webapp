<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get submitted form data
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Optionally: Save to database or send email here

    // Pass data using session or redirect
    session_start();
    $_SESSION['contact_name'] = $name;
    header("Location: contact_success.php");
    exit();
} else {
    header("Location: contact.php");
    exit();
}
