<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8"><title>Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center bg-gradient-to-br from-sky-400 to-cyan-600 min-h-screen p-4">
    <div class="bg-white w-full max-w-[500px] rounded-2xl shadow-2xl p-8">
        <div class="flex justify-center mb-6">
            <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center border-2 border-sky-50 overflow-hidden shadow-sm">
                <img src="logo.png" alt="Logo" onerror="this.src='https://via.placeholder.com/200?text=LOGO'" class="w-full h-full object-cover" />
            </div>
        </div>
        <h2 class="text-xl font-bold text-center mb-6">ساخت حساب جدید</h2>
        <form action="auth_logic.php" method="POST" class="space-y-4">
            <input type="hidden" name="action" value="register">
            <input name="username" type="text" placeholder="نام کاربر" required class="w-full px-4 py-3 rounded-lg border bg-gray-50 text-right">
            <input name="email" type="email" placeholder="ایمیل" required class="w-full px-4 py-3 rounded-lg border bg-gray-50 text-right">
            <input name="password" type="password" placeholder="رمز عبور" required class="w-full px-4 py-3 rounded-lg border bg-gray-50 text-right">
            <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white py-3 rounded-lg font-bold">ثبت نام</button>
        </form>
        <div class="mt-4 text-center"><a href="login.php" class="text-sky-500 text-sm">قبلاً حساب دارید؟ وارد شوید</a></div>
    </div>
</body>
</html>