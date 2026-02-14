<?php
session_start();
// Security: If the user is not logged in, redirect to login page
if (!isset($_SESSION['user'])) {
    header("Location: ../access/login.php");
    exit();
}

// --- LANGUAGE SWITCHER LOGIC ---
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Load translations (Default to 'dr' if none set)
require 'lang.php';
$curr_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'dr';
$t = $translations[$curr_lang];
?>
<!doctype html>
<html lang="<?php echo ($curr_lang == 'ps') ? 'ps' : 'fa'; ?>" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"
    />
    <title><?php echo $t['dashboard']; ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link
      href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css"
      rel="stylesheet"
    />

    <style>
      body {
        background: linear-gradient(to left, #e8edf5, #cfd8ec);
        margin: 0;
      }

      @keyframes softFloat {
        0%,
        100% {
          transform: translateY(0px);
        }
        50% {
          transform: translateY(-8px);
        }
      }
      .animate-welcome-text {
        animation: softFloat 3s ease-in-out infinite;
        display: inline-block;
      }

      .nav-container {
        display: flex !important;
        flex-direction: row-reverse !important;
        align-items: center;
        justify-content: space-between;
      }

      #main-sidebar {
        transition: all 0.3s ease-in-out;
      }
      .sidebar-hidden {
        display: none !important;
      }
      .rotate-180 {
        transform: rotate(180deg);
      }
      .no-scrollbar::-webkit-scrollbar {
        display: none;
      }
      .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
      }

      .dropdown-content {
        transform-origin: top;
        transition: all 0.2s ease-out;
        transform: scaleY(0);
        opacity: 0;
        pointer-events: none;
      }
      .dropdown-content.show {
        transform: scaleY(1);
        opacity: 1;
        pointer-events: auto;
      }
    </style>
  </head>

  <body class="min-h-screen flex font-sans overflow-x-hidden">
    <aside
      id="main-sidebar"
      class="hidden md:flex w-64 bg-slate-700 text-white flex-col shrink-0 h-screen sticky top-0 shadow-2xl overflow-y-auto no-scrollbar"
    >
      <div class="p-6 flex flex-col items-center">
        <div
          class="w-36 h-36 bg-white rounded-full flex items-center justify-center shadow-md overflow-hidden border-4 border-slate-600"
        >
          <img src="../access/logo.png" alt="Logo" class="w-full h-full object-cover" />
        </div>
        <div class="w-full h-[1px] bg-slate-600 mt-6 shadow-sm"></div>
      </div>

      <nav class="p-4 space-y-3">
        <button
          onclick="window.location.href='dashboard.php'"
          class="w-full bg-slate-200 py-2.5 px-4 rounded-full text-sm font-bold flex items-center gap-3 justify-start text-gray-600 shadow-inner mb-4"
        >
          <i class="ri-dashboard-line text-lg"></i>
          <span><?php echo $t['dashboard']; ?></span>
        </button>

        <div
          class="flex items-center gap-3 p-2 hover:bg-slate-600 rounded-lg cursor-pointer transition-colors text-sm"
        >
          <i class="ri-checkbox-circle-line text-teal-400"></i>
          <span><?php echo $t['confirm_trade']; ?></span>
        </div>
        <div
          class="flex items-center gap-3 p-2 hover:bg-slate-600 rounded-lg cursor-pointer transition-colors text-sm"
        >
          <i class="ri-wallet-3-line text-orange-400"></i> <span><?php echo $t['vault']; ?></span>
        </div>
        <div
          class="flex items-center gap-3 p-2 hover:bg-slate-600 rounded-lg cursor-pointer transition-colors text-sm"
        >
          <i class="ri-file-list-3-line text-blue-400"></i>
          <span><?php echo $t['journal']; ?></span>
        </div>

        <div class="space-y-1">
          <div
            onclick="toggleTransactions()"
            class="flex items-center justify-between p-2 hover:bg-slate-600 rounded-lg cursor-pointer group text-sm"
          >
            <div class="flex items-center gap-3">
              <i class="ri-refresh-line text-purple-400"></i>
              <span class="font-bold"><?php echo $t['transactions']; ?></span>
            </div>
            <i
              id="trans-arrow"
              class="ri-arrow-down-s-line text-lg text-gray-400 group-hover:text-white transition-transform"
            ></i>
          </div>
          <div
            id="sub-menu"
            class="hidden pr-9 space-y-1 mt-1 border-r border-slate-500 mr-2 text-gray-300"
          >
            <div
              class="p-2 hover:bg-slate-600 rounded-md cursor-pointer text-xs"
            >
              تبادلهٔ اسعار
            </div>
            <div
              class="p-2 hover:bg-slate-600 rounded-md cursor-pointer text-xs"
            >
              حوالهٔ ارسالی
            </div>
            <div
              class="p-2 hover:bg-slate-600 rounded-md cursor-pointer text-xs"
            >
              حوالهٔ دریافتی
            </div>
            <div
              class="p-2 hover:bg-slate-600 rounded-md cursor-pointer text-xs text-yellow-200"
            >
              لیست حواله‌جات ناتمام
            </div>
          </div>
        </div>

        <div
          class="flex items-center gap-3 p-2 hover:bg-slate-600 rounded-lg cursor-pointer transition-colors text-sm"
        >
          <i class="ri-group-line text-pink-400"></i> <span><?php echo $t['customers']; ?></span>
        </div>

        <div class="space-y-1">
          <div
            onclick="toggleSettings()"
            class="flex items-center justify-between p-2 hover:bg-slate-600 rounded-lg cursor-pointer group text-sm"
          >
            <div class="flex items-center gap-3">
              <i class="ri-settings-4-line text-yellow-400"></i>
              <span class="font-bold"><?php echo $t['settings']; ?></span>
            </div>
            <i
              id="settings-arrow"
              class="ri-arrow-down-s-line text-lg text-gray-400 group-hover:text-white transition-transform"
            ></i>
          </div>
          <div
            id="settings-sub-menu"
            class="hidden pr-9 space-y-1 mt-1 border-r border-slate-500 mr-2 text-gray-300"
          >
            <a href="exchange_rates.php" class="block p-2 hover:bg-slate-600 rounded-md cursor-pointer text-sm">
              <?php echo $t['exchange_rate']; ?>
            </a>
            <div
              class="p-2 hover:bg-slate-600 rounded-md cursor-pointer text-sm"
            >
              <?php echo $t['activities']; ?>
            </div>
          </div>
        </div>

        <div
          onclick="window.location.href='../access/login.php'"
          class="flex items-center gap-3 p-2 hover:bg-red-900/40 text-red-400 hover:text-red-200 rounded-lg cursor-pointer transition-colors pt-4 text-sm"
        >
          <i class="ri-logout-box-r-line text-lg"></i
          ><span class="font-bold"><?php echo $t['logout']; ?></span>
        </div>

        <div class="pt-10 pb-6 text-center whitespace-nowrap">
          <span class="text-gray-400 text-xs">توسعه شده توسط:</span>
          <a
            href="https://web.facebook.com/kifayat.ullah.ahadi.2025"
            class="text-blue-400 text-xs font-bold inline-block mr-1"
            >کفایت‌الله احدی</a
          >
        </div>
      </nav>
    </aside>

    <main
      class="flex-1 p-4 md:p-6 space-y-6 w-full min-h-screen overflow-y-auto"
    >
      <div
        class="nav-container bg-white rounded-full shadow-lg h-16 px-4 md:px-6 border border-white/50"
      >
        <div class="flex items-center relative gap-4">
          <div class="relative inline-block">
            <button
              onclick="toggleUserMenu()"
              class="text-gray-700 text-xs md:text-sm font-bold flex items-center gap-1 uppercase"
            >
              <?php echo htmlspecialchars($_SESSION['user']); ?> <i class="ri-arrow-down-s-line"></i>
            </button>
            <div
              id="user-menu"
              class="dropdown-content absolute top-full right-0 mt-3 w-40 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50"
            >
              <div 
                onclick="window.location.href='change_password.php'" 
                class="px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 cursor-pointer flex items-center justify-between"
              >
                <span><?php echo $t['change_pass']; ?></span>
                <i class="ri-lock-password-line text-indigo-500"></i>
              </div>
              <div
                onclick="window.location.href='../access/login.php'"
                class="px-4 py-2 text-sm text-red-600 hover:bg-red-50 cursor-pointer flex items-center justify-between border-t border-gray-50"
              >
                <span><?php echo $t['logout']; ?></span> <i class="ri-logout-circle-r-line"></i>
              </div>
            </div>
          </div>

          <div class="w-2 md:w-8"></div>

          <div class="relative inline-block">
            <button
              onclick="toggleLangMenu()"
              class="bg-gradient-to-r from-purple-500 to-indigo-400 text-white px-5 py-2 rounded-2xl flex items-center gap-4 text-sm md:text-base shadow-md whitespace-nowrap"
            >
              <i class="ri-arrow-down-s-fill text-white/80"></i>
              <span class="font-bold tracking-wide"><?php echo $t['lang_name']; ?></span>
              <i class="ri-global-line text-xl"></i>
            </button>
            <div
              id="lang-menu"
              class="dropdown-content absolute top-full right-0 mt-2 w-32 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50 text-right"
            >
              <div
                onclick="window.location.href='?lang=ps'"
                class="px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 cursor-pointer font-bold"
              >
                پښتو
              </div>
              <div
                onclick="window.location.href='?lang=dr'"
                class="px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 cursor-pointer font-bold"
              >
                دری
              </div>
            </div>
          </div>
        </div>

        <div
          class="hidden lg:flex items-center gap-4 xl:gap-8 text-sky-600 text-sm font-bold"
        >
          <div
            class="flex items-center gap-2 cursor-pointer hover:text-sky-800"
          >
            <i class="ri-exchange-line text-2xl"></i> <span>تبادله</span>
          </div>
          <div
            class="flex items-center gap-2 cursor-pointer hover:text-sky-800"
          >
            <i class="ri-send-plane-line text-2xl"></i> <span>حواله</span>
          </div>
          <div
            class="flex items-center gap-2 cursor-pointer hover:text-sky-800"
          >
            <i class="ri-download-line text-2xl"></i> <span>برد / رسید</span>
          </div>
          
          <a href="exchange_rates.php" class="flex items-center gap-2 cursor-pointer hover:text-sky-800 transition-all">
            <i class="ri-money-dollar-circle-line text-2xl"></i>
            <span>نرخ اسعار</span>
          </a>
        </div>

        <div class="flex items-center">
          <div class="border-l border-gray-200 pl-4">
            <button onclick="toggleSidebar()">
              <i
                class="ri-menu-line text-2xl text-gray-400 cursor-pointer hover:text-gray-600"
              ></i>
            </button>
          </div>
        </div>
      </div>

      <div
        class="bg-white rounded-2xl shadow-sm p-6 md:p-8 text-center border border-white/60"
      >
        <span
          class="animate-welcome-text text-sm md:text-xl font-bold text-gray-700"
          ><?php echo $t['welcome']; ?></span
        >
      </div>

      <div
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 md:gap-12 pt-16"
      >
        <div
          class="relative bg-white rounded-3xl shadow-sm p-8 min-h-[160px] flex flex-col items-end group"
        >
          <div
            class="absolute -top-6 left-6 w-16 h-16 bg-gradient-to-br from-pink-400 to-pink-600 rounded-2xl flex items-center justify-center text-white text-3xl shadow-lg transition-all group-hover:-translate-y-2"
          >
            <i class="ri-vip-diamond-fill"></i>
          </div>
          <div class="text-right w-full pt-2">
            <p class="text-pink-500 text-sm font-medium"><?php echo $t['comm_day']; ?></p>
            <p class="text-4xl text-gray-500 font-light">50.00</p>
          </div>
        </div>
        <div
          class="relative bg-white rounded-3xl shadow-sm p-8 min-h-[160px] flex flex-col items-end group"
        >
          <div
            class="absolute -top-6 left-6 w-16 h-16 bg-gradient-to-br from-purple-400 to-purple-600 rounded-2xl flex items-center justify-center text-white text-3xl shadow-lg transition-all group-hover:-translate-y-2"
          >
            <i class="ri-chat-3-fill"></i>
          </div>
          <div class="text-right w-full pt-2">
            <p class="text-purple-500 text-sm font-medium"><?php echo $t['profit_day']; ?></p>
            <p class="text-4xl text-gray-500 font-light">0.00</p>
          </div>
        </div>
        <div
          class="relative bg-white rounded-3xl shadow-sm p-8 min-h-[160px] flex flex-col items-end group"
        >
          <div
            class="absolute -top-6 left-6 w-16 h-16 bg-gradient-to-br from-teal-400 to-teal-500 rounded-2xl flex items-center justify-center text-white text-3xl shadow-lg transition-all group-hover:-translate-y-2"
          >
            <i class="ri-time-fill"></i>
          </div>
          <div class="text-right w-full pt-2">
            <p class="text-teal-500 text-sm font-medium"><?php echo $t['exp_af']; ?></p>
            <p class="text-4xl text-gray-500 font-light">0.00</p>
          </div>
        </div>
        <div
          class="relative bg-white rounded-3xl shadow-sm p-8 min-h-[160px] flex flex-col items-end group"
        >
          <div
            class="absolute -top-6 left-6 w-16 h-16 bg-gradient-to-br from-cyan-400 to-sky-500 rounded-2xl flex items-center justify-center text-white text-3xl shadow-lg transition-all group-hover:-translate-y-2"
          >
            <i class="ri-bar-chart-fill"></i>
          </div>
          <div class="text-right w-full pt-2">
            <p class="text-cyan-500 text-sm font-medium"><?php echo $t['exp_usd']; ?></p>
            <p class="text-4xl text-gray-500 font-light">0.00</p>
          </div>
        </div>
      </div>
    </main>

    <script>
      function toggleSidebar() {
        document
          .getElementById("main-sidebar")
          .classList.toggle("sidebar-hidden");
      }
      function toggleTransactions() {
        document.getElementById("sub-menu").classList.toggle("hidden");
        document.getElementById("trans-arrow").classList.toggle("rotate-180");
      }
      function toggleSettings() {
        document.getElementById("settings-sub-menu").classList.toggle("hidden");
        document
          .getElementById("settings-arrow")
          .classList.toggle("rotate-180");
      }
      function toggleUserMenu() {
        document.getElementById("user-menu").classList.toggle("show");
        document.getElementById("lang-menu").classList.remove("show");
      }
      function toggleLangMenu() {
        document.getElementById("lang-menu").classList.toggle("show");
        document.getElementById("user-menu").classList.remove("show");
      }
      window.onclick = function (event) {
        if (
          !event.target.closest(".relative.inline-block") &&
          !event.target.closest("button")
        ) {
          document.getElementById("lang-menu").classList.remove("show");
          document.getElementById("user-menu").classList.remove("show");
        }
      };
    </script>
  </body>
</html>