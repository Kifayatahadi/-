<?php
session_start();
require 'db.php';

$action = $_POST['action'];

if ($action == 'register') {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $user, $email, $pass);
    
    if ($stmt->execute()) { 
        header("Location: login.php?msg=حساب با موفقیت ساخته شد"); 
    } else { 
        header("Location: register.php?error=ثبت نام ناموفق بود"); 
    }
}

if ($action == 'login') {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user'] = $row['username'];
            
            // --- UPDATED PATH BELOW ---
            // ../ means "go out of access folder"
            // dashboard/dashboard.php means "go into dashboard folder and open the file"
            // Find the header line in the login section and change it to:
header("Location: ../dashboard/dashboard.php");
exit();
        }
    }
    header("Location: login.php?error=نام کاربری یا رمز عبور اشتباه است");
}
?>