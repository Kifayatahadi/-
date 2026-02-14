<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ورود</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="flex items-center justify-center bg-gradient-to-br from-sky-400 to-cyan-600 min-h-screen p-4">
    <div class="bg-white w-full max-w-[500px] rounded-2xl shadow-2xl p-8">
        <div class="flex justify-center mb-6">
            <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center border-2 border-sky-50 overflow-hidden shadow-sm">
                <img src="logo.png" alt="Logo" onerror="this.src='https://via.placeholder.com/200?text=LOGO'" class="w-full h-full object-cover" />
            </div>
        </div>
        
        <form action="auth_logic.php" method="POST" class="space-y-4">
            <input type="hidden" name="action" value="login">
            
            <input name="username" type="text" placeholder="نام کاربر" required class="w-full px-4 py-3 rounded-lg border bg-gray-50 text-right">
            
            <div class="relative">
                <input id="password" name="password" type="password" placeholder="••••••••" required class="w-full px-4 py-3 rounded-lg border bg-gray-50 text-right">
                <button type="button" onclick="togglePassword()" class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 hover:text-sky-500">
                    <i id="eye-icon" data-lucide="eye"></i>
                </button>
            </div>

            <button type="submit" class="w-full bg-[#22B8EB] hover:bg-sky-500 text-white py-3 rounded-lg font-bold">ورود</button>
            
            <div class="text-center mt-2">
                <a href="forget_password.php" class="text-xs text-gray-500 hover:text-sky-600 transition-colors">رمز عبور را فراموش کرده‌اید؟</a>
            </div>

            <?php if(isset($_GET['error'])) { echo '<p class="text-red-500 text-center text-sm">'.$_GET['error'].'</p>'; } ?>
            <?php if(isset($_GET['msg'])) { echo '<p class="text-green-500 text-center text-sm">'.$_GET['msg'].'</p>'; } ?>
        </form>

        <div class="mt-6 pt-4 border-t border-dashed text-center">
            <a href="register.php" class="text-sky-600 font-bold block mb-2">ایجاد حساب جدید</a>
<p class="text-xs text-gray-400">
    <a href="https://web.facebook.com/kifayat.ullah.ahadi.2025" 
       target="_blank" 
       class="hover:text-sky-500 hover:underline transition-all duration-300 ease-in-out">
       Developed by Kifayatullah Ahadi
    </a>
</p>        </div>
    </div>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const icon = document.querySelector('#eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                passwordInput.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons(); // Refresh icons
        }
    </script>
</body>
</html>