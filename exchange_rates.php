<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: ../access/login.php"); exit(); }
require 'lang.php';
$conn = mysqli_connect("localhost", "root", "", "user_system");
$curr_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'dr';
$t = $translations[$curr_lang];
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نرخ اسعار</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        body { background-color: #f3f4f6; font-family: sans-serif; }
        .nav-link { color: #2563eb; font-weight: bold; display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; }
    </style>
</head>
<body>

    <div class="bg-[#f8fafc] border-b px-6 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-6">
            <div class="bg-purple-500 text-white px-3 py-1 rounded-lg flex items-center gap-2 text-sm">
                <i class="ri-global-line"></i> زبان <i class="ri-arrow-down-s-line"></i>
            </div>
            <div class="text-gray-600 text-sm font-bold flex items-center gap-1">
                <?php echo htmlspecialchars($_SESSION['user']); ?> <i class="ri-arrow-down-s-line"></i>
            </div>
        </div>
        
        <div class="flex items-center gap-8">
            <a href="#" class="nav-link"><i class="ri-checkbox-circle-line"></i> تایید معامله</a>
            <a href="#" class="nav-link"><i class="ri-exchange-line"></i> تبادله</a>
            <a href="#" class="nav-link"><i class="ri-send-plane-line"></i> حواله</a>
            <a href="#" class="nav-link"><i class="ri-download-line"></i> برد / رسید</a>
            <a href="exchange_rates.php" class="nav-link text-blue-600 border-b-2 border-blue-600 pb-1"><i class="ri-money-dollar-circle-line"></i> نرخ اسعار</a>
        </div>
        
        <button onclick="window.location.href='dashboard.php'">
            <i class="ri-menu-line text-2xl text-gray-400"></i>
        </button>
    </div>

    <main class="p-6 max-w-[1400px] mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-700">نرخ اسعار</h1>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <form action="save_rate.php" method="POST">
                <div class="space-y-4">
                    <div class="grid grid-cols-5 gap-4 text-center text-sm text-gray-500 font-bold">
                        <div>خرید</div>
                        <div>فروش صرافی</div>
                        <div>نرخ اسعار</div>
                        <div>عمل</div>
                        <div class="w-10"></div>
                    </div>

                    <div class="grid grid-cols-5 gap-4 items-center">
                        <select name="buy_curr" class="border rounded-lg p-2 text-sm text-center bg-gray-50">
                            <option value="افغانی">افغانی</option>
                            <option value="تومن">تومن</option>
                            <option value="دالر">دالر</option>
                        </select>
                        <select name="sell_curr" class="border rounded-lg p-2 text-sm text-center bg-gray-50">
                            <option value="">انتخاب نمایید</option>
                            <option value="تومن">تومن</option>
                            <option value="افغانی">افغانی</option>
                            <option value="دالر">دالر</option>
                        </select>
                        <input type="text" name="rate_val" placeholder="0.00" class="border rounded-lg p-2 text-sm text-center bg-gray-50" required>
                        <select name="op_type" class="border rounded-lg p-2 text-sm text-center bg-gray-50">
                            <option value="ضرب">ضرب</option>
                            <option value="تقسیم">تقسیم</option>
                        </select>
                        <button type="button" class="bg-green-500 text-white w-10 h-10 rounded-lg flex items-center justify-center">
                            <i class="ri-add-line text-xl font-bold"></i>
                        </button>
                    </div>
                </div>

                <div class="flex justify-end mt-6">
                    <button type="submit" name="submit_rate" class="bg-purple-500 text-white px-10 py-2 rounded-lg font-bold shadow-lg hover:bg-purple-600">ثبت</button>
                </div>
            </form>
            </div>

        <div class="bg-white rounded-lg border overflow-hidden shadow-sm">
            <table class="w-full text-right text-sm">
                <thead class="bg-gray-100 text-gray-600 border-b">
                    <tr>
                        <th class="p-3 font-medium">تاریخ</th>
                        <th class="p-3 font-medium">خرید</th>
                        <th class="p-3 font-medium">فروش صرافی</th>
                        <th class="p-3 font-medium">نرخ اسعار</th>
                        <th class="p-3 font-medium text-center">عمل</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-gray-700">
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM currency_rates ORDER BY rate_date DESC, id DESC");
                    while ($row = mysqli_fetch_assoc($result)) {
                        $badgeColor = ($row['operation'] == 'ضرب') ? 'bg-cyan-400' : 'bg-pink-400';
                        echo "<tr class='hover:bg-gray-50'>
                                <td class='p-3'>{$row['rate_date']}</td>
                                <td class='p-3'>{$row['buy_currency']}</td>
                                <td class='p-3'>{$row['sell_currency']}</td>
                                <td class='p-3'>" . number_format($row['rate_value'], 5) . "</td>
                                <td class='p-3 text-center'>
                                    <span class='{$badgeColor} text-white text-[10px] px-3 py-1 rounded-md'>{$row['operation']}</span>
                                </td>
                            </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>