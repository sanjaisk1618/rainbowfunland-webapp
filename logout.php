<?php
session_start();
session_destroy();
header("Location:admin_login.php"); // redirect to admin login page
exit();
