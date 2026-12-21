@verbatim
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="robots" content="noindex,nofollow" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>لوحة التحكم | متجر آسِيَّة - ASYA</title>

  <!-- Google Fonts: Cairo -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              bg: '#F7F2EA',
              primary: '#7A0C1E',
              primaryDark: '#5C0816',
              primaryLight: '#F4E6E8',
              gold: '#C9A96E',
              goldLight: '#F5EFE2',
              text: '#2C1810',
              muted: '#7A6E6B',
              border: '#EAE0D2',
            }
          },
          fontFamily: {
            cairo: ['Cairo', 'sans-serif'],
          },
          boxShadow: {
            soft: '0 4px 20px -2px rgba(122, 12, 30, 0.05), 0 2px 6px -1px rgba(44, 24, 16, 0.03)',
            cardHover: '0 10px 25px -5px rgba(122, 12, 30, 0.09), 0 4px 10px -2px rgba(201, 169, 110, 0.12)',
          }
        }
      }
    };
  </script>

  <style>
    body {
      font-family: 'Cairo', sans-serif;
      background-color: #F7F2EA;
      color: #2C1810;
      overflow-x: hidden;
    }

    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    ::-webkit-scrollbar-track {
      background: #F7F2EA;
    }
    ::-webkit-scrollbar-thumb {
      background: #C9A96E;
      border-radius: 999px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #7A0C1E;
    }

    .nav-item.active {
      background-color: #7A0C1E;
      color: #FFFFFF;
      box-shadow: 0 4px 14px rgba(122, 12, 30, 0.25);
    }
    .nav-item.active .nav-icon {
      color: #C9A96E;
    }
    .nav-item.active .nav-badge {
      background-color: #C9A96E;
      color: #2C1810;
    }

    .brand-pattern {
      background-image: radial-gradient(rgba(201, 169, 110, 0.18) 1px, transparent 1px);
      background-size: 16px 16px;
    }

    .spa-section {
      display: none;
      animation: fadeIn 0.25s ease-in-out;
    }
    .spa-section.active {
      display: block;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(6px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body class="antialiased selection:bg-brand-primary selection:text-white">

  <!-- Mobile Sidebar Overlay -->
  <div id="sidebarOverlay" class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden transition-opacity" onclick="toggleSidebar(false)"></div>

  <div class="flex min-h-screen">

    <!-- ==================== SIDEBAR ==================== -->
    <aside id="sidebar" class="fixed lg:sticky top-0 right-0 z-50 h-screen w-72 bg-white border-l border-brand-border flex flex-col justify-between transition-transform duration-300 translate-x-full lg:translate-x-0 shadow-soft">
      <div>
        <!-- Brand Logo -->
        <div class="p-6 border-b border-brand-border brand-pattern flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-brand-primary flex items-center justify-center shadow-md border-2 border-brand-gold/50">
              <span class="text-white font-extrabold text-2xl leading-none">آ</span>
            </div>
            <div>
              <h1 class="text-2xl font-extrabold text-brand-primary leading-tight tracking-wide">آسِيَّة</h1>
              <p class="text-[11px] font-bold tracking-[0.28em] text-brand-gold uppercase">ASYA STORE</p>
            </div>
          </div>
          <button onclick="toggleSidebar(false)" class="lg:hidden p-2 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-primary transition">
            <i class="fa-solid fa-xmark text-xl"></i>
          </button>
        </div>

        <!-- Navigation Links -->
        <nav class="p-4 space-y-1.5 overflow-y-auto max-h-[calc(100vh-190px)]">
          <p class="px-3 text-xs font-bold text-brand-muted/70 mb-2">القائمة الرئيسية</p>

          <a href="#overview" data-section="overview" data-title="الرئيسية (نظرة عامة)" class="nav-item active flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold text-brand-text hover:bg-brand-bg transition-all duration-200">
            <div class="flex items-center gap-3">
              <i class="nav-icon fa-solid fa-chart-pie w-5 text-center text-brand-muted"></i>
              <span>الرئيسية</span>
            </div>
          </a>

          <a href="#products" data-section="products" data-title="إدارة المنتجات (الإسدالات)" class="nav-item flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold text-brand-text hover:bg-brand-bg transition-all duration-200">
            <div class="flex items-center gap-3">
              <i class="nav-icon fa-solid fa-shirt w-5 text-center text-brand-muted"></i>
              <span>المنتجات (الإسدالات)</span>
            </div>
            <span id="sidebarProductsCount" class="nav-badge px-2.5 py-0.5 text-xs font-bold rounded-full bg-brand-goldLight text-brand-primary">8</span>
          </a>

          <a href="#users" data-section="users" data-title="إدارة العملاء والمستخدمين" class="nav-item flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold text-brand-text hover:bg-brand-bg transition-all duration-200">
            <div class="flex items-center gap-3">
              <i class="nav-icon fa-solid fa-users w-5 text-center text-brand-muted"></i>
              <span>العملاء والمستخدمين</span>
            </div>
            <span id="sidebarUsersCount" class="nav-badge px-2.5 py-0.5 text-xs font-bold rounded-full bg-brand-goldLight text-brand-primary">7</span>
          </a>

          <a href="#orders" data-section="orders" data-title="إدارة الطلبات" class="nav-item flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold text-brand-text hover:bg-brand-bg transition-all duration-200">
            <div class="flex items-center gap-3">
              <i class="nav-icon fa-solid fa-bag-shopping w-5 text-center text-brand-muted"></i>
              <span>الطلبات</span>
            </div>
            <span id="sidebarOrdersCount" class="nav-badge px-2.5 py-0.5 text-xs font-bold rounded-full bg-brand-primaryLight text-brand-primary">7</span>
          </a>

          <p class="px-3 text-xs font-bold text-brand-muted/70 pt-4 mb-2">النظام</p>

          <a href="#settings" data-section="settings" data-title="إعدادات المتجر" class="nav-item flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold text-brand-text hover:bg-brand-bg transition-all duration-200">
            <div class="flex items-center gap-3">
              <i class="nav-icon fa-solid fa-gear w-5 text-center text-brand-muted"></i>
              <span>الإعدادات</span>
            </div>
          </a>
        </nav>
      </div>

      <!-- Sidebar Footer -->
      <div class="p-4 border-t border-brand-border">
        <div class="p-3.5 rounded-2xl bg-brand-goldLight border border-brand-gold/40 flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-brand-primary text-white flex items-center justify-center shrink-0">
            <i class="fa-solid fa-store"></i>
          </div>
          <div class="min-w-0">
            <p class="text-xs font-bold text-brand-primary truncate">متجر آسِيَّة - مصر</p>
            <p class="text-[11px] text-brand-muted truncate">asya-eg.com</p>
          </div>
        </div>
      </div>
    </aside>

    <!-- ==================== MAIN CONTENT ==================== -->
    <div class="flex-1 flex flex-col min-w-0">

      <!-- TOPBAR -->
      <header class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-brand-border px-4 sm:px-6 lg:px-8 py-3.5">
        <div class="flex flex-wrap items-center justify-between gap-4">
          <div class="flex items-center gap-3">
            <button onclick="toggleSidebar(true)" class="lg:hidden p-2.5 rounded-xl bg-brand-bg text-brand-primary hover:bg-brand-primary hover:text-white transition">
              <i class="fa-solid fa-bars text-lg"></i>
            </button>
            <div>
              <h2 id="pageTitle" class="text-lg sm:text-xl font-extrabold text-brand-primary">الرئيسية (نظرة عامة)</h2>
              <p class="text-[11px] text-brand-muted hidden sm:block">لوحة الإدارة المتكاملة لمتجر آسِيَّة للإسدالات الحريمية في مصر</p>
            </div>
          </div>

          <div class="flex items-center gap-2.5 sm:gap-4">
            <div class="relative hidden sm:block">
              <select id="globalPeriodFilter" class="appearance-none bg-brand-bg border border-brand-border rounded-xl pr-4 pl-9 py-2 text-xs font-bold text-brand-text focus:outline-none focus:ring-2 focus:ring-brand-primary/25 cursor-pointer">
                <option value="7days">آخر 7 أيام</option>
                <option value="month" selected>هذا الشهر</option>
              </select>
              <i class="fa-solid fa-chevron-down absolute left-3 top-1/2 -translate-y-1/2 text-[10px] text-brand-muted pointer-events-none"></i>
            </div>

            <button onclick="showToast('لديك طلبات جديدة قيد التجهيز', 'info')" class="relative p-2.5 rounded-xl bg-brand-bg border border-brand-border text-brand-text hover:text-brand-primary hover:border-brand-gold transition">
              <i class="fa-regular fa-bell text-lg"></i>
              <span class="absolute top-1.5 left-1.5 w-2.5 h-2.5 rounded-full bg-brand-primary ring-2 ring-white"></span>
            </button>

            <div class="flex items-center gap-2.5 pr-3 border-r border-brand-border">
              <div class="hidden sm:block text-left">
                <p class="text-xs font-bold text-brand-text leading-tight">مدير المتجر</p>
                <p class="text-[10px] font-medium text-brand-muted">admin@asya-eg.com</p>
              </div>
              <div class="w-9 h-9 rounded-xl bg-brand-primary text-brand-gold font-bold flex items-center justify-center shadow-sm border border-brand-gold/40">
                <i class="fa-solid fa-user-shield text-sm"></i>
              </div>
            </div>
          </div>
        </div>
      </header>

      <!-- MAIN WORKSPACE -->
      <main class="p-4 sm:p-6 lg:p-8 flex-1">

        <!-- ==================== SECTION 1: OVERVIEW ==================== -->
        <section id="section-overview" class="spa-section active space-y-6">
          <!-- KPI Cards -->
          <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
            <div class="bg-white rounded-2xl p-5 border border-brand-border shadow-soft hover:shadow-cardHover transition-all group">
              <div class="flex items-start justify-between">
                <div>
                  <p class="text-xs font-bold text-brand-muted">إجمالي المبيعات</p>
                  <h3 id="kpiSales" class="text-2xl font-extrabold text-brand-text mt-2">148,500 ج.م</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-brand-primaryLight text-brand-primary flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-sack-dollar text-xl"></i>
                </div>
              </div>
              <div class="flex items-center gap-2 mt-4">
                <span id="kpiSalesBadge" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700"><i class="fa-solid fa-arrow-trend-up"></i> —</span>
                <span class="text-xs text-brand-muted">مقارنة بالفترة السابقة</span>
              </div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-brand-border shadow-soft hover:shadow-cardHover transition-all group">
              <div class="flex items-start justify-between">
                <div>
                  <p class="text-xs font-bold text-brand-muted">عدد الطلبات</p>
                  <h3 id="kpiOrders" class="text-2xl font-extrabold text-brand-text mt-2">342 طلب</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-brand-goldLight text-brand-gold flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-box-open text-xl"></i>
                </div>
              </div>
              <div class="flex items-center gap-2 mt-4">
                <span id="kpiOrdersBadge" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700"><i class="fa-solid fa-arrow-trend-up"></i> —</span>
                <span class="text-xs text-brand-muted">مقارنة بالفترة السابقة</span>
              </div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-brand-border shadow-soft hover:shadow-cardHover transition-all group">
              <div class="flex items-start justify-between">
                <div>
                  <p class="text-xs font-bold text-brand-muted">إجمالي العملاء</p>
                  <h3 id="kpiCustomers" class="text-2xl font-extrabold text-brand-text mt-2">1,284</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-brand-primaryLight text-brand-primary flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-users text-xl"></i>
                </div>
              </div>
              <div class="flex items-center gap-2 mt-4">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700"><i class="fa-solid fa-arrow-trend-up"></i> —</span>
                <span class="text-xs text-brand-muted">حسابات مسجلة</span>
              </div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-brand-border shadow-soft hover:shadow-cardHover transition-all group">
              <div class="flex items-start justify-between">
                <div>
                  <p class="text-xs font-bold text-brand-muted">المنتجات المتاحة</p>
                  <h3 id="kpiProducts" class="text-2xl font-extrabold text-brand-text mt-2">8 منتج</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-brand-goldLight text-brand-gold flex items-center justify-center group-hover:scale-110 transition-transform">
                  <i class="fa-solid fa-shirt text-xl"></i>
                </div>
              </div>
              <div class="flex items-center gap-2 mt-4">
                <button onclick="switchSection('products')" class="text-xs font-bold text-brand-primary hover:underline">إدارة المنتجات <i class="fa-solid fa-arrow-left mr-1"></i></button>
              </div>
            </div>
          </div>

          <!-- Charts Row 1 -->
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2 bg-white rounded-2xl p-5 sm:p-6 border border-brand-border shadow-soft">
              <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <div>
                  <h3 class="text-lg font-extrabold text-brand-text">المبيعات والإيرادات</h3>
                  <p class="text-xs text-brand-muted">تتبع نمو المبيعات بالجنيه المصري (ج.م)</p>
                </div>
                <div class="inline-flex p-1 rounded-xl bg-brand-bg border border-brand-border">
                  <button id="btn7Days" onclick="switchRevenueChart('7days')" class="px-3.5 py-1.5 rounded-lg text-xs font-bold text-brand-muted hover:text-brand-primary transition">آخر 7 أيام</button>
                  <button id="btnMonth" onclick="switchRevenueChart('month')" class="px-3.5 py-1.5 rounded-lg text-xs font-bold bg-brand-primary text-white shadow-sm transition">هذا الشهر</button>
                </div>
              </div>
              <div class="relative h-72 w-full">
                <canvas id="revenueChart"></canvas>
              </div>
            </div>

            <div class="bg-white rounded-2xl p-5 sm:p-6 border border-brand-border shadow-soft flex flex-col justify-between">
              <div class="mb-4">
                <h3 class="text-lg font-extrabold text-brand-text">توزيع المبيعات حسب النوع</h3>
                <p class="text-xs text-brand-muted">نسبة طلب كل تصنيف من الإسدالات</p>
              </div>
              <div class="relative h-56 w-full flex items-center justify-center">
                <canvas id="categoryChart"></canvas>
              </div>
              <div class="grid grid-cols-2 gap-2.5 mt-5 pt-4 border-t border-brand-border text-xs font-semibold">
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#7A0C1E]"></span><span>إسدالات قطن (<b data-cat="إسدالات قطن">0</b>%)</span></div>
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#C9A96E]"></span><span>إسدالات فسكوز (<b data-cat="إسدالات فسكوز">0</b>%)</span></div>
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#1E3A5F]"></span><span>إسدالات مشجرة (<b data-cat="إسدالات مشجرة">0</b>%)</span></div>
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#A89F91]"></span><span>قطيفة/شتوية (<b data-cat="إسدالات قطيفة/شتوية">0</b>%)</span></div>
              </div>
            </div>
          </div>

          <!-- Governorates Bar Chart -->
          <div class="bg-white rounded-2xl p-5 sm:p-6 border border-brand-border shadow-soft">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
              <div>
                <h3 class="text-lg font-extrabold text-brand-text">أكثر المحافظات المصرية طلباً</h3>
                <p class="text-xs text-brand-muted">توزيع عدد الطلبات عبر محافظات الجمهورية</p>
              </div>
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-brand-goldLight text-brand-primary border border-brand-gold/40">
                <i class="fa-solid fa-location-dot"></i> توصيل لجميع المحافظات
              </span>
            </div>
            <div class="relative h-64 w-full">
              <canvas id="governoratesChart"></canvas>
            </div>
          </div>
        </section>

        <!-- ==================== SECTION 2: PRODUCTS MANAGEMENT (FULL CRUD + CSV) ==================== -->
        <section id="section-products" class="spa-section space-y-5">
          <!-- Action Toolbar -->
          <div class="bg-white rounded-2xl p-4 sm:p-5 border border-brand-border shadow-soft flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3 flex-1">
              <div class="relative flex-1 min-w-[200px] max-w-sm">
                <i class="fa-solid fa-magnifying-glass absolute right-3.5 top-1/2 -translate-y-1/2 text-brand-muted text-sm"></i>
                <input id="productSearch" type="text" placeholder="بحث باسم المنتج أو الكود SKU..." class="w-full pr-10 pl-4 py-2.5 rounded-xl bg-brand-bg/70 border border-brand-border text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary/25" />
              </div>

              <select id="productCategoryFilter" class="bg-brand-bg/70 border border-brand-border rounded-xl px-3.5 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-brand-primary/25">
                <option value="all">كل التصنيفات</option>
                <option value="إسدالات قطن">إسدالات قطن</option>
                <option value="إسدالات فسكوز">إسدالات فسكوز</option>
                <option value="إسدالات مشجرة">إسدالات مشجرة</option>
                <option value="إسدالات قطيفة/شتوية">إسدالات قطيفة/شتوية</option>
              </select>

              <select id="productStockFilter" class="bg-brand-bg/70 border border-brand-border rounded-xl px-3.5 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-brand-primary/25">
                <option value="all">كل الحالات</option>
                <option value="متاح">متاح</option>
                <option value="مخزون منخفض">مخزون منخفض</option>
                <option value="نفذت الكمية">نفذت الكمية</option>
              </select>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
              <button onclick="openImportModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-goldLight border border-brand-gold/50 text-brand-primary text-xs sm:text-sm font-bold hover:bg-brand-gold hover:text-white transition">
                <i class="fa-solid fa-file-import"></i>
                <span>استيراد CSV</span>
              </button>
              <button onclick="exportProductsCSV()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-brand-border text-brand-text text-xs sm:text-sm font-bold hover:border-brand-primary hover:text-brand-primary transition">
                <i class="fa-solid fa-file-export text-brand-gold"></i>
                <span>تصدير CSV</span>
              </button>
              <button onclick="openProductModal('add')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-primary text-white text-xs sm:text-sm font-bold hover:bg-brand-primaryDark transition shadow-md">
                <i class="fa-solid fa-plus"></i>
                <span>إضافة منتج جديد</span>
              </button>
            </div>
          </div>

          <!-- Products Data Table -->
          <div class="bg-white rounded-2xl border border-brand-border shadow-soft overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full text-right border-collapse">
                <thead>
                  <tr class="bg-brand-bg/70 text-brand-muted text-xs font-bold border-b border-brand-border">
                    <th class="py-3.5 px-4 w-10"><input type="checkbox" class="rounded accent-brand-primary" /></th>
                    <th class="py-3.5 px-4 whitespace-nowrap">المنتج</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">SKU</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">التصنيف</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">السعر</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">المخزون</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">الحالة</th>
                    <th class="py-3.5 px-4 text-center whitespace-nowrap">الإجراءات</th>
                  </tr>
                </thead>
                <tbody id="productsTableBody" class="divide-y divide-brand-border text-sm"></tbody>
              </table>
            </div>
            <div id="noProductsMsg" class="hidden p-10 text-center text-sm text-brand-muted">
              لا توجد منتجات مطابقة لخيارات البحث الحالية.
            </div>
          </div>
        </section>

        <!-- ==================== SECTION 3: USERS & CUSTOMERS MANAGEMENT ==================== -->
        <section id="section-users" class="spa-section space-y-5">
          <!-- Action Toolbar -->
          <div class="bg-white rounded-2xl p-4 sm:p-5 border border-brand-border shadow-soft flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3 flex-1">
              <div class="relative flex-1 min-w-[200px] max-w-sm">
                <i class="fa-solid fa-magnifying-glass absolute right-3.5 top-1/2 -translate-y-1/2 text-brand-muted text-sm"></i>
                <input id="userSearch" type="text" placeholder="بحث بالاسم، الهاتف، أو البريد الإلكتروني..." class="w-full pr-10 pl-4 py-2.5 rounded-xl bg-brand-bg/70 border border-brand-border text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary/25" />
              </div>

              <select id="userRoleFilter" class="bg-brand-bg/70 border border-brand-border rounded-xl px-3.5 py-2.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-brand-primary/25">
                <option value="all">كل الصلاحيات / الفئات</option>
                <option value="مديرة">مديرة</option>
                <option value="مشرفة">مشرفة</option>
                <option value="عميلة VIP">عميلة VIP</option>
                <option value="عميلة">عميلة</option>
              </select>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
              <button onclick="exportUsersCSV()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-brand-border text-brand-text text-xs sm:text-sm font-bold hover:border-brand-primary hover:text-brand-primary transition">
                <i class="fa-solid fa-file-export text-brand-gold"></i>
                <span>تصدير CSV</span>
              </button>
              <button onclick="openUserModal('add')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-primary text-white text-xs sm:text-sm font-bold hover:bg-brand-primaryDark transition shadow-md">
                <i class="fa-solid fa-user-plus"></i>
                <span>إضافة مستخدم جديد</span>
              </button>
            </div>
          </div>

          <!-- Users Data Table -->
          <div class="bg-white rounded-2xl border border-brand-border shadow-soft overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full text-right border-collapse">
                <thead>
                  <tr class="bg-brand-bg/70 text-brand-muted text-xs font-bold border-b border-brand-border">
                    <th class="py-3.5 px-4 whitespace-nowrap">المستخدم</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">رقم الهاتف</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">المحافظة</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">الصلاحية / الفئة</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">الطلبات</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">إجمالي الإنفاق</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">الحالة</th>
                    <th class="py-3.5 px-4 text-center whitespace-nowrap">الإجراءات</th>
                  </tr>
                </thead>
                <tbody id="usersTableBody" class="divide-y divide-brand-border text-sm"></tbody>
              </table>
            </div>
            <div id="noUsersMsg" class="hidden p-10 text-center text-sm text-brand-muted">
              لا يوجد مستخدمون مطابقون للبحث الحالي.
            </div>
          </div>
        </section>

        <!-- ==================== SECTION 4: ORDERS MANAGEMENT ==================== -->
        <section id="section-orders" class="spa-section space-y-5">
          <div class="bg-white rounded-2xl p-4 sm:p-5 border border-brand-border shadow-soft flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="relative flex-1 max-w-md">
              <i class="fa-solid fa-magnifying-glass absolute right-3.5 top-1/2 -translate-y-1/2 text-brand-muted text-sm"></i>
              <input id="orderSearch" type="text" placeholder="بحث برقم الطلب، اسم العميلة، المحافظة..." class="w-full pr-10 pl-4 py-2.5 rounded-xl bg-brand-bg/70 border border-brand-border text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary/25" />
            </div>

            <div class="flex flex-wrap items-center gap-1.5" id="orderFilterChips">
              <button data-status="all" class="filter-chip active px-3 py-1.5 rounded-lg text-xs font-bold bg-brand-primary text-white transition">الكل</button>
              <button data-status="جديد" class="filter-chip px-3 py-1.5 rounded-lg text-xs font-bold bg-brand-bg text-brand-muted hover:text-brand-primary transition">جديد</button>
              <button data-status="قيد التجهيز" class="filter-chip px-3 py-1.5 rounded-lg text-xs font-bold bg-brand-bg text-brand-muted hover:text-brand-primary transition">قيد التجهيز</button>
              <button data-status="تم الشحن" class="filter-chip px-3 py-1.5 rounded-lg text-xs font-bold bg-brand-bg text-brand-muted hover:text-brand-primary transition">تم الشحن</button>
              <button data-status="تم التسليم" class="filter-chip px-3 py-1.5 rounded-lg text-xs font-bold bg-brand-bg text-brand-muted hover:text-brand-primary transition">تم التسليم</button>
              <button data-status="ملغي" class="filter-chip px-3 py-1.5 rounded-lg text-xs font-bold bg-brand-bg text-brand-muted hover:text-brand-primary transition">ملغي</button>
            </div>
          </div>

          <div class="bg-white rounded-2xl border border-brand-border shadow-soft overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full text-right border-collapse">
                <thead>
                  <tr class="bg-brand-bg/70 text-brand-muted text-xs font-bold border-b border-brand-border">
                    <th class="py-3.5 px-4 whitespace-nowrap">رقم الطلب</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">اسم العميلة</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">المحافظة</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">المنتج</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">المبلغ</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">تغيير الحالة</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">التاريخ</th>
                  </tr>
                </thead>
                <tbody id="ordersTableBody" class="divide-y divide-brand-border text-sm"></tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- ==================== SECTION 5: SETTINGS ==================== -->
        <section id="section-settings" class="spa-section space-y-5">
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div class="bg-white rounded-2xl p-6 border border-brand-border shadow-soft space-y-4">
              <h3 class="text-lg font-extrabold text-brand-primary border-b border-brand-border pb-3">بيانات المتجر الأساسية</h3>
              <div>
                <label class="block text-xs font-bold text-brand-muted mb-1.5">اسم المتجر</label>
                <input type="text" value="آسِيَّة - ASYA" class="w-full px-4 py-2.5 rounded-xl bg-brand-bg/70 border border-brand-border text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-brand-primary/25" />
              </div>
              <div class="grid grid-cols-2 gap-3">
                <div>
                  <label class="block text-xs font-bold text-brand-muted mb-1.5">العملة</label>
                  <input type="text" value="جنيه مصري (EGP)" readonly class="w-full px-4 py-2.5 rounded-xl bg-brand-bg border border-brand-border text-sm font-semibold text-brand-muted" />
                </div>
                <div>
                  <label class="block text-xs font-bold text-brand-muted mb-1.5">رقم التواصل (واتساب)</label>
                  <input type="text" value="@endverbatim{{ config('asya.whatsapp') }}@verbatim" class="w-full px-4 py-2.5 rounded-xl bg-brand-bg/70 border border-brand-border text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-brand-primary/25" />
                </div>
              </div>
              <div>
                <label class="block text-xs font-bold text-brand-muted mb-1.5">وصف المتجر</label>
                <textarea rows="3" class="w-full px-4 py-2.5 rounded-xl bg-brand-bg/70 border border-brand-border text-sm font-medium focus:outline-none focus:ring-2 focus:ring-brand-primary/25">متجر متخصص في أرقى الإسدالات الحريمية الإسلامية في مصر بخامات قطنية فاخرة وتصاميم مريحة.</textarea>
              </div>
              <button onclick="showToast('تم حفظ إعدادات المتجر بنجاح', 'success')" class="px-6 py-2.5 rounded-xl bg-brand-primary text-white text-sm font-bold hover:bg-brand-primaryDark transition shadow-md">
                حفظ التغييرات
              </button>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-brand-border shadow-soft space-y-4">
              <h3 class="text-lg font-extrabold text-brand-primary border-b border-brand-border pb-3">أسعار الشحن حسب المحافظات</h3>
              <div class="space-y-3 text-sm">
                <div class="flex items-center justify-between p-3 rounded-xl bg-brand-bg/60 border border-brand-border">
                  <span class="font-bold">القاهرة والجيزة</span>
                  <span class="font-extrabold text-brand-primary">50 ج.م</span>
                </div>
                <div class="flex items-center justify-between p-3 rounded-xl bg-brand-bg/60 border border-brand-border">
                  <span class="font-bold">الإسكندرية والدلتا</span>
                  <span class="font-extrabold text-brand-primary">65 ج.م</span>
                </div>
                <div class="flex items-center justify-between p-3 rounded-xl bg-brand-bg/60 border border-brand-border">
                  <span class="font-bold">مدن القناة وسيناء</span>
                  <span class="font-extrabold text-brand-primary">75 ج.م</span>
                </div>
                <div class="flex items-center justify-between p-3 rounded-xl bg-brand-bg/60 border border-brand-border">
                  <span class="font-bold">الصعيد والمحافظات الحدودية</span>
                  <span class="font-extrabold text-brand-primary">85 ج.م</span>
                </div>
              </div>
            </div>
          </div>
        </section>

      </main>
    </div>
  </div>

  <!-- ==================== MODALS ==================== -->

  <!-- Product Add/Edit Modal -->
  <div id="productModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4 backdrop-blur-sm">
    <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl border border-brand-border overflow-hidden">
      <div class="px-6 py-4 bg-brand-bg/60 border-b border-brand-border flex items-center justify-between">
        <h3 id="productModalTitle" class="text-lg font-extrabold text-brand-primary">إضافة منتج جديد</h3>
        <button onclick="closeModal('productModal')" class="text-brand-muted hover:text-brand-primary transition"><i class="fa-solid fa-xmark text-xl"></i></button>
      </div>
      <form id="productForm" class="p-6 space-y-4">
        <input type="hidden" id="prodId" />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-brand-muted mb-1">اسم المنتج *</label>
            <input id="prodName" type="text" required class="w-full px-3.5 py-2 rounded-xl border border-brand-border bg-brand-bg/40 text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary/30" />
          </div>
          <div>
            <label class="block text-xs font-bold text-brand-muted mb-1">كود المنتج (SKU) *</label>
            <input id="prodSku" type="text" required class="w-full px-3.5 py-2 rounded-xl border border-brand-border bg-brand-bg/40 text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary/30" />
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-brand-muted mb-1">التصنيف *</label>
            <select id="prodCategory" class="w-full px-3.5 py-2 rounded-xl border border-brand-border bg-brand-bg/40 text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary/30">
              <option value="إسدالات قطن">إسدالات قطن</option>
              <option value="إسدالات فسكوز">إسدالات فسكوز</option>
              <option value="إسدالات مشجرة">إسدالات مشجرة</option>
              <option value="إسدالات قطيفة/شتوية">إسدالات قطيفة/شتوية</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-bold text-brand-muted mb-1">لون العرض</label>
            <input id="prodColor" type="color" value="#7A0C1E" class="w-full h-10 p-1 rounded-xl border border-brand-border bg-white cursor-pointer" />
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-brand-muted mb-1">السعر (ج.م) *</label>
            <input id="prodPrice" type="number" min="0" required class="w-full px-3.5 py-2 rounded-xl border border-brand-border bg-brand-bg/40 text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary/30" />
          </div>
          <div>
            <label class="block text-xs font-bold text-brand-muted mb-1">المخزون (الكمية) *</label>
            <input id="prodStock" type="number" min="0" class="w-full px-3.5 py-2 rounded-xl border border-brand-border bg-brand-bg/40 text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary/30" />
          </div>
        </div>
        <div>
          <label class="block text-xs font-bold text-brand-muted mb-1">الوصف</label>
          <textarea id="prodDesc" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-brand-border bg-brand-bg/40 text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary/30" placeholder="تفاصيل الخامة والمقاس..."></textarea>
        </div>
        <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-brand-border">
          <button type="button" onclick="closeModal('productModal')" class="px-4 py-2 rounded-xl border border-brand-border text-sm font-bold text-brand-muted hover:bg-brand-bg">إلغاء</button>
          <button type="submit" class="px-6 py-2 rounded-xl bg-brand-primary text-white text-sm font-bold hover:bg-brand-primaryDark transition shadow-md">حفظ المنتج</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Product View Modal -->
  <div id="productViewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4 backdrop-blur-sm">
    <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl border border-brand-border overflow-hidden">
      <div class="px-6 py-4 bg-brand-bg/60 border-b border-brand-border flex items-center justify-between">
        <h3 class="text-lg font-extrabold text-brand-primary">تفاصيل المنتج</h3>
        <button onclick="closeModal('productViewModal')" class="text-brand-muted hover:text-brand-primary"><i class="fa-solid fa-xmark text-xl"></i></button>
      </div>
      <div id="productViewBody" class="p-6 space-y-4"></div>
    </div>
  </div>

  <!-- CSV Import Modal -->
  <div id="importModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4 backdrop-blur-sm">
    <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl border border-brand-border overflow-hidden">
      <div class="px-6 py-4 bg-brand-bg/60 border-b border-brand-border flex items-center justify-between">
        <h3 class="text-lg font-extrabold text-brand-primary">استيراد منتجات من ملف CSV</h3>
        <button onclick="closeModal('importModal')" class="text-brand-muted hover:text-brand-primary"><i class="fa-solid fa-xmark text-xl"></i></button>
      </div>
      <div class="p-6 space-y-4">
        <p class="text-xs text-brand-muted leading-relaxed">يمكنك رفع ملف CSV يحتوي على الأعمدة التالية: <br><span class="font-bold text-brand-text">الاسم,SKU,التصنيف,السعر,المخزون,اللون,الوصف</span></p>
        <button onclick="downloadSampleCSV()" class="w-full py-2.5 rounded-xl bg-brand-goldLight border border-brand-gold/50 text-brand-primary text-xs font-bold hover:bg-brand-gold hover:text-white transition">
          <i class="fa-solid fa-download ml-1"></i> تحميل ملف CSV تجريبي
        </button>
        <label class="flex flex-col items-center justify-center border-2 border-dashed border-brand-gold/60 rounded-2xl p-6 cursor-pointer hover:bg-brand-bg/50 transition">
          <i class="fa-solid fa-cloud-arrow-up text-3xl text-brand-primary mb-2"></i>
          <span class="text-sm font-bold text-brand-text">اضغط لاختيار ملف CSV</span>
          <span class="text-[11px] text-brand-muted mt-1">UTF-8 مدعوم للغة العربية</span>
          <input id="csvFileInput" type="file" accept=".csv" class="hidden" onchange="handleCSVImport(event)" />
        </label>
      </div>
    </div>
  </div>

  <!-- User Add/Edit Modal -->
  <div id="userModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4 backdrop-blur-sm">
    <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl border border-brand-border overflow-hidden">
      <div class="px-6 py-4 bg-brand-bg/60 border-b border-brand-border flex items-center justify-between">
        <h3 id="userModalTitle" class="text-lg font-extrabold text-brand-primary">إضافة مستخدم جديد</h3>
        <button onclick="closeModal('userModal')" class="text-brand-muted hover:text-brand-primary"><i class="fa-solid fa-xmark text-xl"></i></button>
      </div>
      <form id="userForm" class="p-6 space-y-4">
        <input type="hidden" id="usrId" />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-brand-muted mb-1">الاسم بالكامل *</label>
            <input id="usrName" type="text" required class="w-full px-3.5 py-2 rounded-xl border border-brand-border bg-brand-bg/40 text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary/30" />
          </div>
          <div>
            <label class="block text-xs font-bold text-brand-muted mb-1">البريد الإلكتروني *</label>
            <input id="usrEmail" type="email" required class="w-full px-3.5 py-2 rounded-xl border border-brand-border bg-brand-bg/40 text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary/30" />
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-brand-muted mb-1">رقم الهاتف *</label>
            <input id="usrPhone" type="text" required placeholder="010..." class="w-full px-3.5 py-2 rounded-xl border border-brand-border bg-brand-bg/40 text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary/30" />
          </div>
          <div>
            <label class="block text-xs font-bold text-brand-muted mb-1">المحافظة *</label>
            <input id="usrGov" type="text" required class="w-full px-3.5 py-2 rounded-xl border border-brand-border bg-brand-bg/40 text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary/30" />
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-brand-muted mb-1">الصلاحية / الفئة</label>
            <select id="usrRole" class="w-full px-3.5 py-2 rounded-xl border border-brand-border bg-brand-bg/40 text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary/30">
              <option value="عميلة">عميلة</option>
              <option value="عميلة VIP">عميلة VIP</option>
              <option value="مشرفة">مشرفة</option>
              <option value="مديرة">مديرة</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-bold text-brand-muted mb-1">الحالة</label>
            <select id="usrStatus" class="w-full px-3.5 py-2 rounded-xl border border-brand-border bg-brand-bg/40 text-sm focus:outline-none focus:ring-2 focus:ring-brand-primary/30">
              <option value="نشط">نشط</option>
              <option value="موقوف">موقوف</option>
            </select>
          </div>
        </div>
        <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-brand-border">
          <button type="button" onclick="closeModal('userModal')" class="px-4 py-2 rounded-xl border border-brand-border text-sm font-bold text-brand-muted hover:bg-brand-bg">إلغاء</button>
          <button type="submit" class="px-6 py-2 rounded-xl bg-brand-primary text-white text-sm font-bold hover:bg-brand-primaryDark transition shadow-md">حفظ المستخدم</button>
        </div>
      </form>
    </div>
  </div>

  <!-- User View Modal -->
  <div id="userViewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4 backdrop-blur-sm">
    <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl border border-brand-border overflow-hidden">
      <div class="px-6 py-4 bg-brand-bg/60 border-b border-brand-border flex items-center justify-between">
        <h3 class="text-lg font-extrabold text-brand-primary">ملف المستخدم</h3>
        <button onclick="closeModal('userViewModal')" class="text-brand-muted hover:text-brand-primary"><i class="fa-solid fa-xmark text-xl"></i></button>
      </div>
      <div id="userViewBody" class="p-6 space-y-4"></div>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div id="confirmDeleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4 backdrop-blur-sm">
    <div class="bg-white rounded-2xl w-full max-w-sm shadow-2xl border border-brand-border p-6 text-center space-y-4">
      <div class="w-14 h-14 mx-auto rounded-full bg-rose-50 text-rose-600 flex items-center justify-center text-2xl">
        <i class="fa-solid fa-trash-can"></i>
      </div>
      <h3 class="text-lg font-extrabold text-brand-text">تأكيد الحذف</h3>
      <p id="confirmDeleteText" class="text-sm text-brand-muted">هل أنت متأكد من حذف هذا العنصر؟ لا يمكن التراجع عن هذه العملية.</p>
      <div class="flex items-center justify-center gap-3 pt-2">
        <button onclick="closeModal('confirmDeleteModal')" class="px-5 py-2 rounded-xl border border-brand-border text-sm font-bold text-brand-muted hover:bg-brand-bg">إلغاء</button>
        <button id="confirmDeleteBtn" class="px-5 py-2 rounded-xl bg-rose-600 text-white text-sm font-bold hover:bg-rose-700 transition shadow-md">نعم، احذف</button>
      </div>
    </div>
  </div>

  <!-- Toast Container -->
  <div id="toast" class="fixed bottom-6 left-6 z-50 hidden items-center gap-3 px-5 py-3.5 rounded-2xl bg-brand-text text-white shadow-xl border border-brand-gold/40 text-sm font-semibold">
    <i id="toastIcon" class="fa-solid fa-circle-check text-brand-gold text-lg"></i>
    <span id="toastText"></span>
  </div>

  <!-- ==================== SCRIPTS ==================== -->
@endverbatim
  <script>const ASYA = {{ Illuminate\Support\Js::from($data + ['csrf' => csrf_token()]) }};</script>
@verbatim
  <script>
    Chart.defaults.font.family = "'Cairo', sans-serif";
    Chart.defaults.color = '#7A6E6B';

    // -------------------- DATA STORES --------------------
    let products = ASYA.products, users = ASYA.users, orders = ASYA.orders;
    async function api(method, url, body) {
      const r = await fetch('/admin/asya/' + url, { method, body: body && JSON.stringify(body),
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': ASYA.csrf } });
      if (!r.ok) { showToast((await r.json().catch(() => ({}))).message || 'حصل خطأ، حاولي تاني', 'info'); return false; }
      return true;
    }

    // Helper: Get Product Stock Status
    function getStockStatus(stock) {
      if (stock !== null && stock <= 0) return { label: 'نفذت الكمية', cls: 'bg-rose-50 text-rose-700 border border-rose-200' };
      if (stock !== null && stock <= 8) return { label: 'مخزون منخفض', cls: 'bg-amber-50 text-amber-700 border border-amber-200' };
      return { label: 'متاح', cls: 'bg-emerald-50 text-emerald-700 border border-emerald-200' };
    }

    // Update Sidebar Counters & KPIs
    function updateCounts() {
      document.getElementById('sidebarProductsCount').textContent = products.length;
      document.getElementById('kpiProducts').textContent = `${products.length} منتج`;
      document.getElementById('sidebarUsersCount').textContent = users.length;
      document.getElementById('sidebarOrdersCount').textContent = orders.length;
    }

    // -------------------- SPA NAVIGATION --------------------
    function switchSection(sectionId) {
      document.querySelectorAll('.spa-section').forEach(sec => sec.classList.remove('active'));
      const target = document.getElementById(`section-${sectionId}`);
      if (target) target.classList.add('active');

      document.querySelectorAll('.nav-item').forEach(link => {
        if (link.dataset.section === sectionId) {
          link.classList.add('active');
          document.getElementById('pageTitle').textContent = link.dataset.title;
        } else {
          link.classList.remove('active');
        }
      });

      if (window.innerWidth < 1024) toggleSidebar(false);
    }

    document.querySelectorAll('.nav-item').forEach(link => {
      link.addEventListener('click', (e) => {
        e.preventDefault();
        switchSection(link.dataset.section);
      });
    });

    function toggleSidebar(open) {
      const sidebar = document.getElementById('sidebar');
      const overlay = document.getElementById('sidebarOverlay');
      if (open) {
        sidebar.classList.remove('translate-x-full');
        overlay.classList.remove('hidden');
      } else {
        sidebar.classList.add('translate-x-full');
        overlay.classList.add('hidden');
      }
    }

    // -------------------- PRODUCTS CRUD & RENDER --------------------
    function renderProducts() {
      const tbody = document.getElementById('productsTableBody');
      const noMsg = document.getElementById('noProductsMsg');
      const q = document.getElementById('productSearch').value.trim().toLowerCase();
      const cat = document.getElementById('productCategoryFilter').value;
      const stockFilter = document.getElementById('productStockFilter').value;

      const filtered = products.filter(p => {
        const matchQ = !q || p.name.toLowerCase().includes(q) || p.sku.toLowerCase().includes(q);
        const matchCat = cat === 'all' || p.category === cat;
        const status = getStockStatus(p.stock).label;
        const matchStock = stockFilter === 'all' || status === stockFilter;
        return matchQ && matchCat && matchStock;
      });

      if (filtered.length === 0) {
        tbody.innerHTML = '';
        noMsg.classList.remove('hidden');
        return;
      }

      noMsg.classList.add('hidden');
      tbody.innerHTML = filtered.map(p => {
        const st = getStockStatus(p.stock);
        return `
          <tr class="hover:bg-brand-bg/40 transition">
            <td class="py-3.5 px-4"><input type="checkbox" class="rounded accent-brand-primary" /></td>
            <td class="py-3.5 px-4 whitespace-nowrap">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl shadow-inner border border-brand-border shrink-0 flex items-center justify-center text-white/90 text-xs" style="background-color: ${p.color};">
                  <i class="fa-solid fa-vest-patches"></i>
                </div>
                <span class="font-bold text-brand-text">${p.name}</span>
              </div>
            </td>
            <td class="py-3.5 px-4 text-xs font-bold text-brand-muted whitespace-nowrap">${p.sku}</td>
            <td class="py-3.5 px-4 text-brand-text whitespace-nowrap">${p.category}</td>
            <td class="py-3.5 px-4 font-extrabold text-brand-primary whitespace-nowrap">${p.price} ج.م</td>
            <td class="py-3.5 px-4 font-bold whitespace-nowrap">${p.stock ?? '—'} قطعة</td>
            <td class="py-3.5 px-4 whitespace-nowrap">
              <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold ${st.cls}">${st.label}</span>
            </td>
            <td class="py-3.5 px-4 whitespace-nowrap">
              <div class="flex items-center justify-center gap-1.5">
                <button onclick="viewProduct(${p.id})" title="عرض" class="p-2 rounded-lg bg-brand-bg text-brand-text hover:bg-brand-gold hover:text-white transition"><i class="fa-regular fa-eye"></i></button>
                <button onclick="openProductModal('edit', ${p.id})" title="تعديل" class="p-2 rounded-lg bg-brand-goldLight text-brand-primary hover:bg-brand-primary hover:text-white transition"><i class="fa-regular fa-pen-to-square"></i></button>
                <button onclick="confirmDelete('product', ${p.id}, '${p.name.replace(/'/g, "\\'")}')" title="حذف" class="p-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition"><i class="fa-regular fa-trash-can"></i></button>
              </div>
            </td>
          </tr>
        `;
      }).join('');
      updateCounts();
    }

    document.getElementById('productSearch').addEventListener('input', renderProducts);
    document.getElementById('productCategoryFilter').addEventListener('change', renderProducts);
    document.getElementById('productStockFilter').addEventListener('change', renderProducts);

    function openProductModal(mode, id = null) {
      document.getElementById('productModalTitle').textContent = mode === 'add' ? 'إضافة منتج جديد' : 'تعديل بيانات المنتج';
      document.getElementById('productForm').reset();
      if (mode === 'edit' && id) {
        const p = products.find(item => item.id === id);
        if (p) {
          document.getElementById('prodId').value = p.id;
          document.getElementById('prodName').value = p.name;
          document.getElementById('prodSku').value = p.sku;
          document.getElementById('prodCategory').value = p.category;
          document.getElementById('prodPrice').value = p.price;
          document.getElementById('prodStock').value = p.stock;
          document.getElementById('prodColor').value = p.color;
          document.getElementById('prodDesc').value = p.desc || '';
        }
      } else {
        document.getElementById('prodId').value = '';
        document.getElementById('prodColor').value = '#7A0C1E';
      }
      openModal('productModal');
    }

    document.getElementById('productForm').addEventListener('submit', (e) => {
      e.preventDefault();
      const id = document.getElementById('prodId').value;
      const payload = {
        name: document.getElementById('prodName').value.trim(),
        sku: document.getElementById('prodSku').value.trim(),
        category: document.getElementById('prodCategory').value,
        price: Number(document.getElementById('prodPrice').value),
        stock: document.getElementById('prodStock').value || null,
        color: document.getElementById('prodColor').value,
        desc: document.getElementById('prodDesc').value.trim()
      };

      api(id ? 'PUT' : 'POST', 'products' + (id ? '/' + id : ''), payload).then(ok => ok && location.reload());
    });

    function viewProduct(id) {
      const p = products.find(item => item.id === id);
      if (!p) return;
      const st = getStockStatus(p.stock);
      document.getElementById('productViewBody').innerHTML = `
        <div class="flex items-center gap-4">
          <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-white text-2xl shadow-md shrink-0" style="background-color: ${p.color};">
            <i class="fa-solid fa-vest-patches"></i>
          </div>
          <div>
            <h4 class="text-base font-extrabold text-brand-text">${p.name}</h4>
            <p class="text-xs text-brand-muted">كود المنتج: <span class="font-bold">${p.sku}</span></p>
            <span class="inline-flex mt-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold ${st.cls}">${st.label}</span>
          </div>
        </div>
        <div class="grid grid-cols-3 gap-3 pt-3 border-t border-brand-border text-center">
          <div class="p-2.5 rounded-xl bg-brand-bg/70"><p class="text-[11px] text-brand-muted">التصنيف</p><p class="text-xs font-bold mt-1">${p.category}</p></div>
          <div class="p-2.5 rounded-xl bg-brand-bg/70"><p class="text-[11px] text-brand-muted">السعر</p><p class="text-sm font-extrabold text-brand-primary mt-0.5">${p.price} ج.م</p></div>
          <div class="p-2.5 rounded-xl bg-brand-bg/70"><p class="text-[11px] text-brand-muted">المخزون</p><p class="text-sm font-extrabold mt-0.5">${p.stock}</p></div>
        </div>
        <div class="pt-2">
          <p class="text-xs font-bold text-brand-muted mb-1">الوصف:</p>
          <p class="text-sm text-brand-text leading-relaxed">${p.desc || 'لا يوجد وصف مسجل لهذا المنتج.'}</p>
        </div>
      `;
      openModal('productViewModal');
    }

    // -------------------- CSV EXPORT / IMPORT --------------------
    function exportProductsCSV() {
      const headers = ['الاسم', 'SKU', 'التصنيف', 'السعر', 'المخزون', 'اللون', 'الوصف'];
      const rows = products.map(p => [p.name, p.sku, p.category, p.price, p.stock, p.color, (p.desc || '').replace(/,/g, ' ')]);
      const csvContent = '\uFEFF' + [headers.join(','), ...rows.map(r => r.join(','))].join('\n');
      downloadFile(csvContent, 'asya-products.csv', 'text/csv;charset=utf-8;');
      showToast('تم تصدير جدول المنتجات بصيغة CSV بنجاح', 'success');
    }

    function openImportModal() {
      document.getElementById('csvFileInput').value = '';
      openModal('importModal');
    }

    function downloadSampleCSV() {
      const sample = '\uFEFFالاسم,SKU,التصنيف,السعر,المخزون,اللون,الوصف\nإسدال قطن رمادي فاخر,ASY-201,إسدالات قطن,480,15,#6B7280,قطن بارد مريح\nإسدال فسكوز أخضر زمردي,ASY-202,إسدالات فسكوز,520,20,#047857,خامة فسكوز ناعمة';
      downloadFile(sample, 'sample-products.csv', 'text/csv;charset=utf-8;');
      showToast('تم تحميل الملف التجريبي', 'info');
    }

    function handleCSVImport(event) {
      const file = event.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = async function(e) {
        let n = 0;
        for (const line of e.target.result.split(/\r?\n/).slice(1)) {
          const c = line.split(',').map(x => x.trim());
          if (c.length >= 5 && await api('POST', 'products', { name: c[0], sku: c[1], category: c[2], price: c[3], stock: c[4], color: c[5] || '#7A0C1E', desc: c[6] || '' })) n++;
        }
        showToast(`تم استيراد ${n} منتج`, 'success');
        setTimeout(() => location.reload(), 1200);
      };
      reader.readAsText(file, 'UTF-8');
    }

    function downloadFile(content, fileName, mimeType) {
      const blob = new Blob([content], { type: mimeType });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = fileName;
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      URL.revokeObjectURL(url);
    }

    // -------------------- USERS CRUD & RENDER --------------------
    function renderUsers() {
      const tbody = document.getElementById('usersTableBody');
      const noMsg = document.getElementById('noUsersMsg');
      const q = document.getElementById('userSearch').value.trim().toLowerCase();
      const roleFilter = document.getElementById('userRoleFilter').value;

      const filtered = users.filter(u => {
        const matchQ = !q || u.name.toLowerCase().includes(q) || u.email.toLowerCase().includes(q) || u.phone.includes(q);
        const matchRole = roleFilter === 'all' || u.role === roleFilter;
        return matchQ && matchRole;
      });

      if (filtered.length === 0) {
        tbody.innerHTML = '';
        noMsg.classList.remove('hidden');
        return;
      }

      noMsg.classList.add('hidden');
      const roleColors = {
        'مديرة': 'bg-brand-primary text-white',
        'مشرفة': 'bg-brand-goldLight text-brand-primary border border-brand-gold/50',
        'عميلة VIP': 'bg-amber-50 text-amber-800 border border-amber-200',
        'عميلة': 'bg-brand-bg text-brand-muted border border-brand-border'
      };

      tbody.innerHTML = filtered.map(u => {
        const initials = u.name.split(' ').slice(0, 2).map(n => n[0]).join('');
        const stCls = u.status === 'نشط' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200';
        return `
          <tr class="hover:bg-brand-bg/40 transition">
            <td class="py-3.5 px-4 whitespace-nowrap">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-brand-primaryLight text-brand-primary font-extrabold text-xs flex items-center justify-center shrink-0">${initials}</div>
                <div>
                  <p class="font-bold text-brand-text leading-tight">${u.name}</p>
                  <p class="text-[11px] text-brand-muted">${u.email}</p>
                </div>
              </div>
            </td>
            <td class="py-3.5 px-4 font-semibold text-brand-text whitespace-nowrap" dir="ltr">${u.phone}</td>
            <td class="py-3.5 px-4 text-brand-muted whitespace-nowrap">${u.gov}</td>
            <td class="py-3.5 px-4 whitespace-nowrap"><span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold ${roleColors[u.role] || roleColors['عميلة']}">${u.role}</span></td>
            <td class="py-3.5 px-4 font-bold whitespace-nowrap">${u.orders}</td>
            <td class="py-3.5 px-4 font-extrabold text-brand-primary whitespace-nowrap">${u.spent.toLocaleString('en-US')} ج.م</td>
            <td class="py-3.5 px-4 whitespace-nowrap"><span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold ${stCls}">${u.status}</span></td>
            <td class="py-3.5 px-4 whitespace-nowrap">
              <div class="flex items-center justify-center gap-1.5">
                <button onclick="viewUser(${u.id})" title="عرض" class="p-2 rounded-lg bg-brand-bg text-brand-text hover:bg-brand-gold hover:text-white transition"><i class="fa-regular fa-eye"></i></button>
                <button onclick="openUserModal('edit', ${u.id})" title="تعديل" class="p-2 rounded-lg bg-brand-goldLight text-brand-primary hover:bg-brand-primary hover:text-white transition"><i class="fa-regular fa-pen-to-square"></i></button>
                <button onclick="confirmDelete('user', ${u.id}, '${u.name.replace(/'/g, "\\'")}')" title="حذف" class="p-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition"><i class="fa-regular fa-trash-can"></i></button>
              </div>
            </td>
          </tr>
        `;
      }).join('');
      updateCounts();
    }

    document.getElementById('userSearch').addEventListener('input', renderUsers);
    document.getElementById('userRoleFilter').addEventListener('change', renderUsers);

    function openUserModal(mode, id = null) {
      document.getElementById('userModalTitle').textContent = mode === 'add' ? 'إضافة مستخدم جديد' : 'تعديل بيانات المستخدم';
      document.getElementById('userForm').reset();
      if (mode === 'edit' && id) {
        const u = users.find(item => item.id === id);
        if (u) {
          document.getElementById('usrId').value = u.id;
          document.getElementById('usrName').value = u.name;
          document.getElementById('usrEmail').value = u.email;
          document.getElementById('usrPhone').value = u.phone;
          document.getElementById('usrGov').value = u.gov;
          document.getElementById('usrRole').value = u.role;
          document.getElementById('usrStatus').value = u.status;
        }
      } else {
        document.getElementById('usrId').value = '';
      }
      openModal('userModal');
    }

    document.getElementById('userForm').addEventListener('submit', (e) => {
      e.preventDefault();
      const id = document.getElementById('usrId').value;
      const payload = {
        name: document.getElementById('usrName').value.trim(),
        email: document.getElementById('usrEmail').value.trim(),
        phone: document.getElementById('usrPhone').value.trim(),
        gov: document.getElementById('usrGov').value.trim(),
        role: document.getElementById('usrRole').value,
        status: document.getElementById('usrStatus').value
      };

      api(id ? 'PUT' : 'POST', 'customers' + (id ? '/' + id : ''), payload).then(ok => ok && location.reload());
    });

    function viewUser(id) {
      const u = users.find(item => item.id === id);
      if (!u) return;
      document.getElementById('userViewBody').innerHTML = `
        <div class="flex items-center gap-4">
          <div class="w-14 h-14 rounded-2xl bg-brand-primary text-brand-gold font-extrabold text-xl flex items-center justify-center shadow-md">${u.name.split(' ').slice(0,2).map(n=>n[0]).join('')}</div>
          <div>
            <h4 class="text-base font-extrabold text-brand-text">${u.name}</h4>
            <p class="text-xs text-brand-muted">${u.email}</p>
            <p class="text-xs font-bold text-brand-primary mt-0.5">${u.role} • ${u.status}</p>
          </div>
        </div>
        <div class="grid grid-cols-2 gap-3 pt-3 border-t border-brand-border text-sm">
          <div class="p-3 rounded-xl bg-brand-bg/70"><p class="text-[11px] text-brand-muted">الهاتف</p><p class="font-bold mt-0.5" dir="ltr">${u.phone}</p></div>
          <div class="p-3 rounded-xl bg-brand-bg/70"><p class="text-[11px] text-brand-muted">المحافظة</p><p class="font-bold mt-0.5">${u.gov}</p></div>
          <div class="p-3 rounded-xl bg-brand-bg/70"><p class="text-[11px] text-brand-muted">عدد الطلبات</p><p class="font-extrabold mt-0.5">${u.orders}</p></div>
          <div class="p-3 rounded-xl bg-brand-bg/70"><p class="text-[11px] text-brand-muted">إجمالي الإنفاق</p><p class="font-extrabold text-brand-primary mt-0.5">${u.spent.toLocaleString('en-US')} ج.م</p></div>
        </div>
      `;
      openModal('userViewModal');
    }

    function exportUsersCSV() {
      const headers = ['الاسم', 'البريد الإلكتروني', 'الهاتف', 'المحافظة', 'الصلاحية', 'الطلبات', 'إجمالي الإنفاق', 'الحالة'];
      const rows = users.map(u => [u.name, u.email, u.phone, u.gov, u.role, u.orders, u.spent, u.status]);
      const csvContent = '\uFEFF' + [headers.join(','), ...rows.map(r => r.join(','))].join('\n');
      downloadFile(csvContent, 'asya-users.csv', 'text/csv;charset=utf-8;');
      showToast('تم تصدير قائمة العملاء والمستخدمين بصيغة CSV', 'success');
    }

    // -------------------- SHARED DELETE CONFIRMATION --------------------
    let pendingDelete = null;
    function confirmDelete(type, id, name) {
      pendingDelete = { type, id };
      document.getElementById('confirmDeleteText').textContent = `هل أنت متأكد من حذف "${name}"؟ لا يمكن التراجع عن هذا الإجراء.`;
      openModal('confirmDeleteModal');
    }

    document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
      if (!pendingDelete) return;
      const url = (pendingDelete.type === 'product' ? 'products/' : 'customers/') + pendingDelete.id;
      api('DELETE', url).then(ok => ok && location.reload());
    });

    // -------------------- ORDERS TABLE --------------------
    let orderStatusFilter = 'all';
    function renderOrders() {
      const tbody = document.getElementById('ordersTableBody');
      const q = document.getElementById('orderSearch').value.trim().toLowerCase();
      const filtered = orders.filter(o => {
        const matchSt = orderStatusFilter === 'all' || o.status === orderStatusFilter;
        const matchQ = !q || o.id.toLowerCase().includes(q) || o.customer.toLowerCase().includes(q) || o.gov.toLowerCase().includes(q);
        return matchSt && matchQ;
      });

      const statuses = ['جديد', 'قيد التجهيز', 'تم الشحن', 'تم التسليم', 'ملغي'];
      tbody.innerHTML = filtered.map(o => `
        <tr class="hover:bg-brand-bg/40 transition">
          <td class="py-3.5 px-4 font-bold text-brand-primary whitespace-nowrap">${o.id}</td>
          <td class="py-3.5 px-4 font-semibold text-brand-text whitespace-nowrap">${o.customer}</td>
          <td class="py-3.5 px-4 text-brand-muted whitespace-nowrap">${o.gov}</td>
          <td class="py-3.5 px-4 text-brand-text whitespace-nowrap">${o.product}</td>
          <td class="py-3.5 px-4 font-extrabold whitespace-nowrap">${o.amount} ج.م</td>
          <td class="py-3.5 px-4 whitespace-nowrap">
            <select onchange="changeOrderStatus('${o.id}', this.value)" class="px-2.5 py-1 rounded-lg bg-brand-bg border border-brand-border text-xs font-bold focus:outline-none focus:ring-2 focus:ring-brand-primary/30 cursor-pointer">
              ${statuses.map(s => `<option value="${s}" ${o.status === s ? 'selected' : ''}>${s}</option>`).join('')}
            </select>
          </td>
          <td class="py-3.5 px-4 text-xs text-brand-muted whitespace-nowrap">${o.date}</td>
        </tr>
      `).join('');
    }

    function changeOrderStatus(orderId, newStatus) {
      const order = orders.find(o => o.id === orderId);
      if (order) {
        api('PATCH', 'orders/' + order.key, { status: newStatus }).then(ok => {
          if (!ok) return;
          order.status = newStatus;
          showToast(`تم تحديث حالة الطلب ${orderId} إلى "${newStatus}"`, 'success');
        });
      }
    }

    document.getElementById('orderSearch').addEventListener('input', renderOrders);
    document.querySelectorAll('.filter-chip').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.filter-chip').forEach(b => {
          b.classList.remove('active', 'bg-brand-primary', 'text-white');
          b.classList.add('bg-brand-bg', 'text-brand-muted');
        });
        btn.classList.add('active', 'bg-brand-primary', 'text-white');
        btn.classList.remove('bg-brand-bg', 'text-brand-muted');
        orderStatusFilter = btn.dataset.status;
        renderOrders();
      });
    });

    // -------------------- MODALS & TOAST --------------------
    function openModal(id) {
      const m = document.getElementById(id);
      m.classList.remove('hidden');
      m.classList.add('flex');
    }
    function closeModal(id) {
      const m = document.getElementById(id);
      m.classList.add('hidden');
      m.classList.remove('flex');
    }

    let toastTimer;
    function showToast(message, type = 'info') {
      const toast = document.getElementById('toast');
      document.getElementById('toastText').textContent = message;
      document.getElementById('toastIcon').className = type === 'success'
        ? 'fa-solid fa-circle-check text-emerald-400 text-lg'
        : 'fa-solid fa-circle-info text-brand-gold text-lg';
      toast.classList.remove('hidden');
      toast.classList.add('flex');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => {
        toast.classList.add('hidden');
        toast.classList.remove('flex');
      }, 2800);
    }

    // -------------------- CHARTS --------------------
    const CATS = ['إسدالات قطن', 'إسدالات فسكوز', 'إسدالات مشجرة', 'إسدالات قطيفة/شتوية'];
    let revenueChart;
    function initCharts() {
      const revCtx = document.getElementById('revenueChart').getContext('2d');
      const gradient = revCtx.createLinearGradient(0, 0, 0, 280);
      gradient.addColorStop(0, 'rgba(122, 12, 30, 0.22)');
      gradient.addColorStop(1, 'rgba(122, 12, 30, 0.0)');

      revenueChart = new Chart(revCtx, {
        type: 'line',
        data: {
          labels: ASYA.month.labels,
          datasets: [{
            label: 'المبيعات (ج.م)',
            data: ASYA.month.data,
            borderColor: '#7A0C1E',
            backgroundColor: gradient,
            borderWidth: 3,
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#C9A96E',
            pointBorderColor: '#FFFFFF',
            pointBorderWidth: 2,
            pointRadius: 5
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true, grid: { color: '#F0E8DC' } }, x: { grid: { display: false } } }
        }
      });

      new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
          labels: ['إسدالات قطن', 'إسدالات فسكوز', 'إسدالات مشجرة', 'قطيفة/شتوية'],
          datasets: [{
            data: CATS.map(c => ASYA.categories[c] || 0),
            backgroundColor: ['#7A0C1E', '#C9A96E', '#1E3A5F', '#A89F91'],
            borderWidth: 3,
            borderColor: '#FFFFFF'
          }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '66%', plugins: { legend: { display: false } } }
      });

      new Chart(document.getElementById('governoratesChart'), {
        type: 'bar',
        data: {
          labels: Object.keys(ASYA.govs),
          datasets: [{
            label: 'عدد الطلبات',
            data: Object.values(ASYA.govs),
            backgroundColor: ['#7A0C1E', '#962436', '#C9A96E', '#D4B883', '#A89F91'],
            borderRadius: 10,
            barPercentage: 0.5
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true, grid: { color: '#F0E8DC' } }, x: { grid: { display: false } } }
        }
      });
    }

    function switchRevenueChart(mode) {
      const btn7 = document.getElementById('btn7Days');
      const btnM = document.getElementById('btnMonth');
      if (mode === '7days') {
        btn7.className = 'px-3.5 py-1.5 rounded-lg text-xs font-bold bg-brand-primary text-white shadow-sm transition';
        btnM.className = 'px-3.5 py-1.5 rounded-lg text-xs font-bold text-brand-muted hover:text-brand-primary transition';
        revenueChart.data.labels = ASYA.week.labels;
        revenueChart.data.datasets[0].data = ASYA.week.data;
      } else {
        btnM.className = 'px-3.5 py-1.5 rounded-lg text-xs font-bold bg-brand-primary text-white shadow-sm transition';
        btn7.className = 'px-3.5 py-1.5 rounded-lg text-xs font-bold text-brand-muted hover:text-brand-primary transition';
        revenueChart.data.labels = ASYA.month.labels;
        revenueChart.data.datasets[0].data = ASYA.month.data;
      }
      revenueChart.update();
    }

    document.getElementById('globalPeriodFilter').addEventListener('change', (e) => {
      switchRevenueChart(e.target.value);
      showToast('تم تحديث الرسوم البيانية حسب الفترة المختارة', 'info');
    });

    // -------------------- BOOT --------------------
    window.addEventListener('DOMContentLoaded', () => {
      renderProducts();
      renderUsers();
      renderOrders();
      initCharts();
      document.querySelectorAll('[data-cat]').forEach(b => b.textContent = Math.round(100 * (ASYA.categories[b.dataset.cat] || 0) / (Object.values(ASYA.categories).reduce((a, b) => a + b, 0) || 1)));
      updateCounts();
      const set = (id, t) => document.getElementById(id).textContent = t;
      set('kpiSales', ASYA.sales.toLocaleString('en-US') + ' ج.م');
      set('kpiOrders', orders.length + ' طلب');
      set('kpiCustomers', users.length.toLocaleString('en-US'));
    });
  </script>
</body>
</html>@endverbatim
