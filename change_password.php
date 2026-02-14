<?php
session_start();
require '../access/db.php';

// Security Check: Redirect if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../access/login.php");
    exit();
}

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_SESSION['user'];
    $current_pass = $_POST['current_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    // 1. Check if new passwords match
    if ($new_pass !== $confirm_pass) {
        $error = "رمز عبور جدید با تاییدیه مطابقت ندارد";
    } else {
        // 2. Get current password from DB
        $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        // 3. Verify current password
        if (password_verify($current_pass, $row['password'])) {
            $hashed_new_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
            $update_stmt->bind_param("ss", $hashed_new_pass, $username);
            
            if ($update_stmt->execute()) {
                $message = "رمز عبور با موفقیت تغییر کرد";
            } else {
                $error = "خطا در بروزرسانی پایگاه داده";
            }
        } else {
            $error = "رمز عبور فعلی اشتباه است";
        }
    }
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تغییر رمز عبور | Sara System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
</head>
<body class="bg-[#e8edf5] min-h-screen flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-xl p-8 border border-white/60">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-700">تغییر رمز عبور</h2>
            <p class="text-gray-400 text-sm mt-2">برای امنیت بیشتر رمز عبور خود را بروز کنید</p>
        </div>

        <?php if($message): ?>
            <div class="bg-green-100 text-green-600 p-3 rounded-xl text-center mb-4 text-sm font-bold border border-green-200">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="bg-red-100 text-red-600 p-3 rounded-xl text-center mb-4 text-sm font-bold border border-red-200">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-gray-600 text-sm mb-2 mr-2">رمز عبور فعلی</label>
                <input type="password" name="current_password" required 
                       class="w-full px-4 py-3 rounded-2xl border border-gray-100 bg-gray-50 text-right focus:outline-sky-500 transition-all">
            </div>
            <div>
                <label class="block text-gray-600 text-sm mb-2 mr-2">رمز عبور جدید</label>
                <input type="password" name="new_password" required 
                       class="w-full px-4 py-3 rounded-2xl border border-gray-100 bg-gray-50 text-right focus:outline-sky-500 transition-all">
            </div>
            <div>
                <label class="block text-gray-600 text-sm mb-2 mr-2">تایید رمز عبور جدید</label>
                <input type="password" name="confirm_password" required 
                       class="w-full px-4 py-3 rounded-2xl border border-gray-100 bg-gray-50 text-right focus:outline-sky-500 transition-all">
            </div>

            <button type="submit" class="w-full bg-sky-600 hover:bg-sky-500 text-white py-4 rounded-2xl font-bold transition-all shadow-lg active:scale-95">
                بروزرسانی رمز عبور
            </button>
            
            <a href="dashboard.php" class="block text-center text-sky-600 text-sm font-bold hover:underline">
                بازگشت به دشبورد
            </a>
        </form>
    </div>
</body>
</html>