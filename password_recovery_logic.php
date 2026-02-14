<?php
require 'db.php'; // Using your existing db connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];

    // Check if user exists in your database
    $stmt = $conn->prepare("SELECT email FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $user_email = $row['email'];
        $recovery_code = rand(100000, 999999); // Generate a 6-digit code

        // In a real server, you would use mail() or PHPMailer here:
        // mail($user_email, "Password Reset Code", "Your code is: $recovery_code");

        header("Location: login.php?msg=کد تایید به ایمیل " . $user_email . " ارسال شد (Code: $recovery_code)");
    } else {
        header("Location: forget_password.php?error=نام کاربری یافت نشد");
    }
}
?>