<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db.php';

// ១. ឆែកមើល Session (លុប Space ចេញឱ្យអស់ពី key នៃ session)
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("Location: ../auth/Login.php");
    exit();
}

// ចាប់យកតម្លៃពី Session
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'] ?? 'user';
$user_full_name = $_SESSION['user_name'] ?? 'អ្នកប្រើប្រាស់';

try {
    // ២. រៀបចំទិន្នន័យសម្រាប់ Widgets
    $widget_data = array_fill(1, 5, 0);
    $stmt_w = $conn->query("SELECT category_id, SUM(total_yearly) as total FROM overweight_stats GROUP BY category_id");
    while ($row = $stmt_w->fetch(PDO::FETCH_ASSOC)) {
        $widget_data[$row['category_id']] = $row['total'];
    }

    // ៣. រៀបចំទិន្នន័យសម្រាប់ Chart
    $chart_labels = ['មករា', 'កុម្ភៈ', 'មីនា', 'មេសា', 'ឧសភា', 'មិថុនា', 'កក្កដា', 'សីហា', 'កញ្ញា', 'តុលា', 'វិច្ឆិកា', 'ធ្នូ'];
    $data_chart = [
        1 => array_fill(0, 12, 0),
        2 => array_fill(0, 12, 0),
        3 => array_fill(0, 12, 0),
        4 => array_fill(0, 12, 0),
        5 => array_fill(0, 12, 0)
    ];

    $sql_c = "SELECT category_id, jan, feb, mar, apr, may, jun, jul, aug, sep, oct, nov, `dec` 
              FROM overweight_stats WHERE stat_year = 2026";
    $stmt_c = $conn->query($sql_c);
    while ($row = $stmt_c->fetch(PDO::FETCH_ASSOC)) {
        $cat = $row['category_id'];
        if (isset($data_chart[$cat])) {
            $data_chart[$cat] = [
                (int)$row['jan'], (int)$row['feb'], (int)$row['mar'], (int)$row['apr'],
                (int)$row['may'], (int)$row['jun'], (int)$row['jul'], (int)$row['aug'],
                (int)$row['sep'], (int)$row['oct'], (int)$row['nov'], (int)$row['dec']
            ];
        }
    }

    // ៤. ទាញចំនួនអ្នកកំពុងស្នើសុំ (សម្រាប់ Admin)
    $pending_count = 0;
    if ($user_role === 'admin') {
        $stmt_p = $conn->query("SELECT COUNT(*) FROM users WHERE status = 0");
        $pending_count = $stmt_p->fetchColumn();
    }

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>Overweight Control Dashboard - MPWT</title>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style2.css">
    
    <style>
        body { font-family: 'Kantumruy Pro', sans-serif; }
        .sidebar { transition: all 0.3s ease; }
        .sub-menu { padding-left: 45px; display: none; }
        .menu-item-with-sub.active-sub .sub-menu { display: block; }
        .menu-item-with-sub.active-sub .chevron-icon { transform: rotate(180deg); }
        
        @media (max-width: 768px) {
            .sidebar { left: -260px; position: fixed; z-index: 1001; }
            .sidebar.active { left: 0; }
            .main-content { margin-left: 0 !important; }
        }
        .sidebar.collapsed { left: -260px; }
        .main-content.expanded { margin-left: 0 !important; }
        .overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; }
        .overlay.active { display: block; }

        /* កំណត់ឱ្យ menu list ដើរតួជា flex container ដើម្បីរុញ item ទៅបាត */
    </style>
</head>
<body class="bg-gray-50">

    <div class="overlay" id="overlay"></div>

    <div class="sidebar fixed top-0 left-0 h-screen w-[260px]  text-white overflow-y-auto shadow-xl">
        <div class="logo p-6 text-center border-b ">
            <img src="../image/icon.jpg" class="w-16 h-16 rounded-full mx-auto mb-3 border-2 border-blue-500 object-cover">
            <span class="text-xs font-bold block leading-tight">ក្រសួងសាធារណការ និងដឹកជញ្ជូន</span>
            <span class="text-[9px] text-gray-400 block mt-1 uppercase">Ministry of Public Works</span>
        </div>
        
        <ul class="menu mt-4">
            <li class="p-3 px-6 active bg-blue-600 border-l-4 border-white">
                <a href="dashboard.php" class="flex items-center gap-3"><i class="fas fa-home w-5"></i> <span>ទំព័រដើម</span></a>
            </li>
            <li class="p-3 px-6 hover:bg-gray-700 cursor-pointer">
                <a href="#" class="flex items-center gap-3"><i class="fas fa-truck-moving w-5"></i> <span>ស្ថិតិលើសទម្ងន់</span></a>
            </li>

            <li class="menu-item-with-sub">
                <div class="p-3 px-1 flex items-center justify-between cursor-pointer" onclick="this.parentElement.classList.toggle('active-sub')">
                    <div class="flex items-center gap-3"><i class="fas fa-users w-5"></i> <span>សមាជិក</span></div>
                    <i class="fas fa-chevron-down text-[10px] chevron-icon transition-transform"></i>
                </div>
                <ul class="sub-menu py-2">
                    <li class="py-2 hover:text-blue-400">
                        <a href="user_list.php"><i class="fas fa-user-check mr-2"></i>អ្នកប្រើប្រាស់</a></li>
                    <?php if($user_role === 'admin'): ?>
                    <li class="py-2 hover:text-orange-400 flex justify-between items-center pr-4">
                        <a href="pending_users.php"><i class="fas fa-user-clock mr-2"></i>កំពុងស្នើសុំ</a>
                        <?php if($pending_count > 0): ?>
                            <span class="bg-red-500 text-white text-[9px] px-1.5 py-0.5 rounded-full animate-bounce"><?= $pending_count ?></span>
                        <?php endif; ?>
                    </li>
                    <?php endif; ?>
                </ul>
            </li>

            <li class="logout-item">
        <a href="../auth/logout.php" class="flex items-center gap-3 w-full no-underline">
            <i class="fas fa-sign-out-alt w-5 text-lg"></i> 
            <span class="font-bold">ចាកចេញ</span>
        </a>
    </li>
        </ul>
    </div>

    <div class="main-content ml-[260px] transition-all duration-300 min-h-screen">
        <header class="bg-white p-4 shadow-sm flex justify-between items-center sticky top-0 z-10 px-6">
            <div class="flex items-center gap-4">
                <i class="fas fa-bars text-xl cursor-pointer text-gray-600" id="menu-btn"></i>
                <h2 class="font-bold text-blue-900 hidden md:block">ប្រព័ន្ធគ្រប់គ្រងស្ថិតិត្រួតពិនិត្យយានយន្តដឹកជញ្ជូនលើសទម្ងន់</h2>
            </div>
            
            <div class="flex items-center gap-6">
                <div class="relative cursor-pointer group">
                    <a href="pending_users.php" </a> <i class="fas fa-bell text-gray-400 text-xl group-hover:text-blue-500 transition-colors" > </hrec></i>
                    <?php if($pending_count > 0): ?>
                        <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[9px] w-4 h-4 flex items-center justify-center rounded-full border-2 border-white">
                            <?= $pending_count ?>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="flex items-center gap-3 border-l pl-6">
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-800 leading-none"><?= htmlspecialchars($user_full_name) ?></p>
                        <p class="text-[10px] text-blue-600 font-bold uppercase mt-1 tracking-wider"><?= $user_role ?></p>
                    </div>
                    <div class="w-9 h-9 bg-blue-900 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-md">
                        <?= mb_substr($user_full_name, 0, 1, 'utf-8') ?>
                    </div>
                </div>
            </div>
        </header>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
                <?php 
                $stats_boxes = [
                    ["id" => 1, "name" => "មិនលើសទម្ងន់", "color" => "#1cc88a", "icon" => "fa-check-circle"],
                    ["id" => 2, "name" => "លើស <= ៥%", "color" => "#4e73df", "icon" => "fa-info-circle"],
                    ["id" => 3, "name" => "លើស ៥% - ១០%", "color" => "#f6c23e", "icon" => "fa-exclamation-triangle"],
                    ["id" => 4, "name" => "លើស ១០% - ២០%", "color" => "#fd7e14", "icon" => "fa-exclamation-circle"],
                    ["id" => 5, "name" => "លើស > ២០%", "color" => "#e74a3b", "icon" => "fa-times-circle"]
                ];
                foreach($stats_boxes as $s){ ?>
                <div class="bg-white p-5 rounded-xl shadow-sm border-l-4" style="border-color: <?= $s['color'] ?>;">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter mb-1"><?= $s['name'] ?></p>
                            <h3 class="text-xl font-bold text-gray-800"><?= number_format($widget_data[$s['id']]) ?></h3>
                        </div>
                        <i class="fas <?= $s['icon'] ?> text-3xl opacity-10" style="color: <?= $s['color'] ?>;"></i>
                    </div>
                </div>
                <?php } ?>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm mb-8">
                <h3 class="font-bold text-gray-700 mb-6 flex items-center gap-2">
                    <i class="fas fa-chart-line text-blue-600"></i> ក្រាហ្វស្ថិតិកម្រិតផ្ទុកតាមខែ (២០២៦)
                </h3>
                <div class="h-[400px]">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sidebar Logic
            const menuBtn = document.getElementById('menu-btn');
            const sidebar = document.querySelector('.sidebar');
            const mainContent = document.querySelector('.main-content');
            const overlay = document.getElementById('overlay');

            menuBtn.addEventListener('click', function() {
                if (window.innerWidth > 768) {
                    sidebar.classList.toggle('collapsed');
                    mainContent.classList.toggle('expanded');
                } else {
                    sidebar.classList.toggle('active');
                    overlay.classList.toggle('active');
                }
            });

            overlay.addEventListener('click', () => {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            });

            // Chart Configuration
            const ctx = document.getElementById('monthlyChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar', // ប្តូរមក Bar chart វិញព្រោះទិន្នន័យខែៗមើលទៅច្បាស់ជាង
                data: {
                    labels: <?php echo json_encode($chart_labels); ?>,
                    datasets: [
                        { label: 'មិនលើស', data: <?php echo json_encode($data_chart[1]); ?>, backgroundColor: '#1cc88a' },
                        { label: '<= ៥%', data: <?php echo json_encode($data_chart[2]); ?>, backgroundColor: '#4e73df' },
                        { label: '៥-១០%', data: <?php echo json_encode($data_chart[3]); ?>, backgroundColor: '#f6c23e' },
                        { label: '១០-២០%', data: <?php echo json_encode($data_chart[4]); ?>, backgroundColor: '#fd7e14' },
                        { label: '> ២០%', data: <?php echo json_encode($data_chart[5]); ?>, backgroundColor: '#e74a3b' }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { stacked: true, grid: { display: false } },
                        y: { stacked: true, beginAtZero: true }
                    },
                    plugins: {
                        legend: { position: 'bottom', labels: { font: { family: 'Kantumruy Pro', size: 11 } } }
                    }
                }
            });
        });
    </script>
</body>
</html>