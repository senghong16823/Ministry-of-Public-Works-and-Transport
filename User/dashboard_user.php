<?php
// ... ទុកកូដ PHP របស់អ្នកនៅផ្នែកខាងលើដដែល ...
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: ../auth/Login.php");
    exit();
}
include('../User/db.php');

$user_id = $_SESSION['user_id'];
$u_stmt = $conn->prepare("SELECT u.*, p.province_name_kh FROM users u 
                          LEFT JOIN provinces p ON u.province_id = p.id 
                          WHERE u.id = :uid");
$u_stmt->execute([':uid' => $user_id]);
$user = $u_stmt->fetch(PDO::FETCH_ASSOC);

$current_year = date('Y');
$total_stmt = $conn->prepare("SELECT SUM(jan+feb+mar+apr+may+jun+jul+aug+sep+oct+nov+`dec`) as total_all 
                              FROM overweight_stats WHERE stat_year = :year");
$total_stmt->execute([':year' => $current_year]);
$total_data = $total_stmt->fetch(PDO::FETCH_ASSOC);

$chart_stmt = $conn->prepare("SELECT 
    SUM(jan) as m1, SUM(feb) as m2, SUM(mar) as m3, SUM(apr) as m4, 
    SUM(may) as m5, SUM(jun) as m6, SUM(jul) as m7, SUM(aug) as m8, 
    SUM(sep) as m9, SUM(oct) as m10, SUM(nov) as m11, SUM(`dec`) as m12 
    FROM overweight_stats WHERE stat_year = :year");
$chart_stmt->execute([':year' => $current_year]);
$c_data = $chart_stmt->fetch(PDO::FETCH_ASSOC);

$monthly_stats = [];
for($i=1; $i<=12; $i++) { $monthly_stats[] = (int)($c_data["m$i"] ?? 0); }
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ប្រព័ន្ធស្ថិតិ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Khmer+OS+Muol+Light&family=Khmer+OS+Siemreap&display=swap');
        body { font-family: 'Khmer OS Siemreap', sans-serif; background-color: #f8fafc; }
        .font-muol { font-family: 'Khmer OS Muol Light', serif; }
        
        .sidebar-link { transition: all 0.3s ease; }
        .sidebar-link:hover { transform: translateX(8px); background-color: rgba(255, 255, 255, 0.1); }
        .sidebar-link.active { background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); color: white !important; }
        
        /* កំណត់សម្រាប់ Mobile Sidebar */
        #sidebar { transition: transform 0.3s ease-in-out; }
        @media (max-width: 768px) {
            #sidebar.closed { transform: translateX(-100%); }
        }
    </style>
</head>
<body class="bg-gray-50 flex">

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-blue-900 text-white p-6 shadow-2xl md:relative md:translate-x-0 closed">
        <button onclick="toggleSidebar()" class="md:hidden absolute right-4 top-4 text-white text-2xl">
            <i class="fas fa-times"></i>
        </button>

        <div class="mb-10 text-center">
            <div class="w-20 h-20 bg-white rounded-full mx-auto mb-4 flex items-center justify-center shadow-lg overflow-hidden border-2 border-blue-400">
                <img src="../image/icon.jpg" class="w-full h-full object-cover" alt="Logo" onerror="this.src='https://via.placeholder.com/150'">
            </div>
            <h2 class="font-muol text-[11px] leading-relaxed tracking-wider">
                ប្រព័ន្ធគ្រប់គ្រងស្ថិតិ<br>យានយន្តលើសទម្ងន់
            </h2>
        </div>
        
        <nav class="space-y-2 flex-1">
            <p class="text-blue-300 text-[10px] font-black uppercase tracking-widest ml-4 mb-4 opacity-70">មឺនុយមេ</p>
            
            <a href="dashboard_user.php" class="sidebar-link active flex items-center gap-3 p-3.5 rounded-2xl group text-white">
                <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center group-hover:bg-white/30 transition-all">
                    <i class="fas fa-chart-pie text-lg"></i>
                </div>
                <span class="font-bold text-sm">ផ្ទាំងគ្រប់គ្រង</span>
            </a>
            
            <a href="../Overweight Stats/report_user.php" class="sidebar-link flex items-center gap-3 p-3.5 rounded-2xl hover:bg-white/10 group text-white">
                <div class="w-8 h-8 rounded-lg bg-blue-800 flex items-center justify-center group-hover:bg-blue-700 transition-all">
                    <i class="fas fa-file-invoice text-lg"></i>
                </div>
                <span class="font-bold text-sm">របាយការណ៍</span>
            </a>
            
            <a href="../Overweight Stats/add_overweight_stats.php" class="sidebar-link flex items-center gap-3 p-3.5 rounded-2xl hover:bg-white/10 group text-white">
                <div class="w-8 h-8 rounded-lg bg-blue-800 flex items-center justify-center group-hover:bg-blue-700 transition-all">
                    <i class="fas fa-plus-circle text-lg"></i>
                </div>
                <span class="font-bold text-sm">បញ្ចូលទិន្នន័យ</span>
            </a>

            <div class="my-6 mx-4 border-t border-blue-800/50"></div>
            
            <p class="text-blue-300 text-[10px] font-black uppercase tracking-widest ml-4 mb-4 opacity-70">ប្រព័ន្ធ</p>
            
            <a href="settings.php" class="sidebar-link flex items-center gap-3 p-3.5 rounded-2xl hover:bg-white/10 group text-white">
                <div class="w-8 h-8 rounded-lg bg-blue-800 flex items-center justify-center group-hover:bg-blue-700 transition-all">
                    <i class="fas fa-cog text-lg"></i>
                </div>
                <span class="font-bold text-sm">ការកំណត់</span>
            </a>

            <a href="profile.php" class="sidebar-link flex items-center gap-3 p-3.5 rounded-2xl hover:bg-white/10 group text-white">
                <div class="w-8 h-8 rounded-lg bg-blue-800 flex items-center justify-center group-hover:bg-blue-700 transition-all">
                    <i class="fas fa-user-shield text-lg"></i>
                </div>
                <span class="font-bold text-sm">គណនីរបស់ខ្ញុំ</span>
            </a>

            <div class="pt-6 mt-6 border-t border-blue-800/50">
                <a href="../auth/Logout.php" class="sidebar-link flex items-center gap-3 p-3.5 text-white hover:bg-red-500 rounded-2xl transition-all group">
                    <div class="w-8 h-8 rounded-lg bg-red-500/20 flex items-center justify-center group-hover:bg-red-600 transition-all">
                        <i class="fas fa-sign-out-alt text-lg"></i>
                    </div>
                    <span class="font-bold text-sm">ចាកចេញ</span>
                </a>
            </div>
        </nav>
    </aside>

    <main class="flex-1 min-w-0 overflow-auto">
        <div class="md:hidden bg-white p-4 shadow-sm flex items-center justify-between">
            <button onclick="toggleSidebar()" class="text-blue-900 text-2xl">
                <i class="fas fa-bars"></i>
            </button>
            <span class="font-muol text-blue-900 text-sm">ប្រព័ន្ធគ្រប់គ្រងស្ថិតិ</span>
            <div class="w-10 h-10 bg-blue-900 rounded-full flex items-center justify-center text-white font-bold">
                <?= mb_substr($user['full_name'] ?? 'U', 0, 1) ?>
            </div>
        </div>

        <div class="p-4 md:p-10">
            <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 bg-white p-6 rounded-2xl shadow-sm border border-gray-100 gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">ផ្ទាំងគ្រប់គ្រងសង្ខេប</h1>
                    <p class="text-blue-700 font-bold text-sm mt-1">
                        <i class="fas fa-map-marker-alt"></i> មន្ទីរសាធារណការ និងដឹកជញ្ជូន <?= htmlspecialchars($user['province_name_kh'] ?? 'ទូទាំងប្រទេស') ?>
                    </p>
                </div>
                
                <div class="hidden md:flex items-center gap-4 bg-gray-50 p-2 pr-5 rounded-full border border-gray-200">
                    <div class="w-10 h-10 bg-blue-900 rounded-full flex items-center justify-center text-white font-bold shadow-md">
                        <?= mb_substr($user['full_name'] ?? 'A', 0, 1) ?>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800 leading-none"><?= htmlspecialchars($user['full_name'] ?? 'អ្នកប្រើប្រាស់') ?></p>
                        <p class="text-[10px] text-green-600 mt-1 font-bold uppercase tracking-tighter italic">● Online</p>
                    </div>
                </div>
            </header>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg transition-all border-b-4 border-b-blue-600">
                    <div class="flex justify-between items-start mb-4">
                        <p class="text-gray-500 text-sm font-bold uppercase tracking-tighter">សរុបក្នុងឆ្នាំ <?= $current_year ?></p>
                        <span class="bg-blue-100 text-blue-600 p-2 rounded-lg text-xs"><i class="fas fa-truck"></i></span>
                    </div>
                    <h3 class="text-4xl font-bold text-blue-900"><?= number_format($total_data['total_all'] ?? 0) ?></h3>
                    <p class="text-xs text-gray-400 mt-2">យានយន្តដែលបានត្រួតពិនិត្យសរុប</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg transition-all border-b-4 border-b-green-600">
                    <div class="flex justify-between items-start mb-4">
                        <p class="text-gray-500 text-sm font-bold uppercase tracking-tighter">មន្ទីរសាធារណការ</p>
                        <span class="bg-green-100 text-green-600 p-2 rounded-lg text-xs"><i class="fas fa-landmark"></i></span>
                    </div>
                    <h3 class="text-xl font-bold text-green-700"><?= $user['province_name_kh'] ?? 'មិនទាន់កំណត់' ?></h3>
                    <p class="text-xs text-gray-400 mt-2">សិទ្ធិគ្រប់គ្រងទិន្នន័យមូលដ្ឋាន</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg transition-all border-b-4 border-b-orange-500">
                    <div class="flex justify-between items-start mb-4">
                        <p class="text-gray-500 text-sm font-bold uppercase tracking-tighter">កាលបរិច្ឆេទ</p>
                        <span class="bg-orange-100 text-orange-600 p-2 rounded-lg text-xs"><i class="fas fa-calendar-day"></i></span>
                    </div>
                    <h3 class="text-2xl font-bold text-orange-600"><?= date('d-M-Y') ?></h3>
                    <p class="text-xs text-gray-400 mt-2">របាយការណ៍បច្ចុប្បន្ន</p>
                </div>
            </div>

            <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="font-bold text-gray-700 flex items-center gap-3 text-lg">
                        <span class="w-1.5 h-8 bg-blue-900 rounded-full"></span>
                        ស្ថិតិប្រៀបធៀបប្រចាំខែ (គ្រឿង)
                    </h3>
                </div>
                <div class="relative h-[300px] md:h-[420px]">
                    <canvas id="myChart"></canvas>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Sidebar Toggle Function
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('closed');
        }

        // Chart.js
        const ctx = document.getElementById('myChart').getContext('2d');
        const dbData = <?= json_encode($monthly_stats) ?>;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['មករា', 'កុម្ភៈ', 'មីនា', 'មេសា', 'ឧសភា', 'មិថុនា', 'កក្កដា', 'សីហា', 'កញ្ញា', 'តុលា', 'វិច្ឆិកា', 'ធ្នូ'],
                datasets: [{
                    label: 'ចំនួនយានយន្ត',
                    data: dbData,
                    borderColor: '#1e3a8a',
                    backgroundColor: 'rgba(30, 58, 138, 0.1)',
                    borderWidth: 4,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#1e3a8a'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>
</html>