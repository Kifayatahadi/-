<?php
session_start();
// Database Connection - Ensure name matches your DB
$conn = mysqli_connect("localhost", "root", "", "user_system");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit_rate'])) {
    $date = date("Y-m-d"); 
    // Secure the inputs
    $buy = mysqli_real_escape_string($conn, $_POST['buy_curr']);
    $sell = mysqli_real_escape_string($conn, $_POST['sell_curr']);
    $rate = mysqli_real_escape_string($conn, $_POST['rate_val']);
    $op = mysqli_real_escape_string($conn, $_POST['op_type']);

    // Check if we are updating an existing rate for today
    $check = mysqli_query($conn, "SELECT id FROM currency_rates WHERE buy_currency='$buy' AND sell_currency='$sell' AND rate_date='$date'");
    
    if (mysqli_num_rows($check) > 0) {
        $sql = "UPDATE currency_rates SET rate_value='$rate', operation='$op' 
                WHERE buy_currency='$buy' AND sell_currency='$sell' AND rate_date='$date'";
    } else {
        $sql = "INSERT INTO currency_rates (rate_date, buy_currency, sell_currency, rate_value, operation) 
                VALUES ('$date', '$buy', '$sell', '$rate', '$op')";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: exchange_rates.php?status=success");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>