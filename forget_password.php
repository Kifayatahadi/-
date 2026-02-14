<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8"><title>Forget Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center bg-gradient-to-br from-sky-400 to-cyan-600 min-h-screen p-4">
    <div class="bg-white w-full max-w-[400px] rounded-2xl shadow-2xl p-8">
        <h2 class="text-xl font-bold text-center mb-6 text-gray-800">بازیابی رمز عبور</h2>
        <p class="text-xs text-gray-500 text-center mb-6">نام کاربری خود را وارد کنید تا کد تایید ارسال شود</p>
        
        <form action="password_recovery_logic.php" method="POST" class="space-y-4">
            <input name="username" type="text" placeholder="نام کاربر" required class="w-full px-4 py-3 rounded-lg border bg-gray-50 text-right">
            <button type="submit" class="w-full bg-sky-500 hover:bg-sky-600 text-white py-3 rounded-lg font-bold">ارسال کد</button>
        </form>
        
        <div class="mt-4 text-center">
            <a href="login.php" class="text-sky-500 text-sm">بازگشت به ورود</a>
        </div>
    </div>
</body>
</html>