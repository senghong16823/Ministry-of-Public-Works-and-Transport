<?php
// (រក្សារទុកកូដ PHP ផ្នែកខាងលើរបស់អ្នកទាំងអស់ឱ្យនៅដដែល...)
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../auth/Login.php"); exit(); }
include('../User/db.php');

function toKhmerNumber($number) {
    $khmerNumbers = ['០', '១', '២', '៣', '៤', '៥', '៦', '៧', '៨', '៩'];
    $latinNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    return str_replace($latinNumbers, $khmerNumbers, $number);
}

$user_id = $_SESSION['user_id'];
$u_stmt = $conn->prepare("SELECT u.*, p.province_name_kh FROM users u LEFT JOIN provinces p ON u.province_id = p.id WHERE u.id = :uid");
$u_stmt->execute([':uid' => $user_id]);
$user = $u_stmt->fetch(PDO::FETCH_ASSOC);

$my_province_id = $user['province_id'] ?? 0;
$my_province_name = $user['province_name_kh'] ?? 'មិនទាន់កំណត់';
$current_year = date('Y');
$filter_year = isset($_GET['year']) ? $_GET['year'] : $current_year;

$months_kh = ['មករា', 'កុម្ភៈ', 'មីនា', 'មេសា', 'ឧសភា', 'មិថុនា', 'កក្កដា', 'សីហា', 'កញ្ញា', 'តុលា', 'វិច្ឆិកា', 'ធ្នូ'];
$months = ['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec'];

// SQL Queries... (រក្សាទុកដូចដើម)
$sql_weight = "SELECT c.category_name as row_label, SUM(jan) as jan, SUM(feb) as feb, SUM(mar) as mar, SUM(apr) as apr, SUM(may) as may, SUM(jun) as jun, SUM(jul) as jul, SUM(aug) as aug, SUM(sep) as sep, SUM(oct) as oct, SUM(nov) as nov, SUM(`dec`) as `dec`, SUM(jan+feb+mar+apr+may+jun+jul+aug+sep+oct+nov+`dec`) as row_total FROM weight_categories c LEFT JOIN overweight_stats s ON s.category_id = c.id AND s.province_id = :pid AND s.stat_year = :year GROUP BY c.id ORDER BY c.id ASC";
$stmt_w = $conn->prepare($sql_weight); $stmt_w->execute([':pid' => $my_province_id, ':year' => $filter_year]);
$weight_data = $stmt_w->fetchAll(PDO::FETCH_ASSOC);

$sql_period = "SELECT p.period_name_kh as row_label, SUM(jan) as jan, SUM(feb) as feb, SUM(mar) as mar, SUM(apr) as apr, SUM(may) as may, SUM(jun) as jun, SUM(jul) as jul, SUM(aug) as aug, SUM(sep) as sep, SUM(oct) as oct, SUM(nov) as nov, SUM(`dec`) as `dec`, SUM(jan+feb+mar+apr+may+jun+jul+aug+sep+oct+nov+`dec`) as row_total FROM detention_periods p LEFT JOIN overweight_stats s ON s.period_id = p.id AND s.province_id = :pid AND s.stat_year = :year GROUP BY p.id ORDER BY p.id ASC";
$stmt_p = $conn->prepare($sql_period); $stmt_p->execute([':pid' => $my_province_id, ':year' => $filter_year]);
$period_data = $stmt_p->fetchAll(PDO::FETCH_ASSOC);

$sql_station = "SELECT ws.station_name_kh as row_label, SUM(CASE WHEN s.category_id = 1 THEN (jan+feb+mar+apr+may+jun+jul+aug+sep+oct+nov+`dec`) ELSE 0 END) as cat1, SUM(CASE WHEN s.category_id = 2 THEN (jan+feb+mar+apr+may+jun+jul+aug+sep+oct+nov+`dec`) ELSE 0 END) as cat2, SUM(CASE WHEN s.category_id = 3 THEN (jan+feb+mar+apr+may+jun+jul+aug+sep+oct+nov+`dec`) ELSE 0 END) as cat3, SUM(CASE WHEN s.category_id = 4 THEN (jan+feb+mar+apr+may+jun+jul+aug+sep+oct+nov+`dec`) ELSE 0 END) as cat4, SUM(CASE WHEN s.category_id = 5 THEN (jan+feb+mar+apr+may+jun+jul+aug+sep+oct+nov+`dec`) ELSE 0 END) as cat5 FROM weighing_stations ws LEFT JOIN overweight_stats s ON s.station_id = ws.id AND s.stat_year = :year WHERE ws.province_id = :pid GROUP BY ws.id ORDER BY ws.id ASC";
$stmt_s = $conn->prepare($sql_station); $stmt_s->execute([':pid' => $my_province_id, ':year' => $filter_year]);
$station_data = $stmt_s->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>របាយការណ៍ - <?= htmlspecialchars($my_province_name) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Khmer+OS+Muol+Light&family=Khmer+OS+Siemreap&display=swap');
        body { font-family: 'Khmer OS Siemreap', sans-serif; }
        .font-muol { font-family: 'Khmer OS Muol Light', serif; }
        .table-report th, .table-report td { border: 1px solid #000; padding: 4px; }
        
        /* កំណត់ Print ធម្មតា (លាក់ប៊ូតុង) */
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; background: white; }
            .report-section { border: none !important; margin: 0 !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-7xl mx-auto">
    <div class="no-print flex justify-between items-center mb-6 bg-white p-4 rounded shadow">
        <a href="../User/dashboard_user.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded flex items-center gap-2 transition font-bold">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            ត្រឡប់ក្រោយ
        </a>
        <h2 class="font-muol text-blue-800">ប្រព័ន្ធគ្រប់គ្រងរបាយការណ៍</h2>
        <div class="flex gap-2">
            <button onclick="exportToExcel()" class="bg-green-600 text-white px-4 py-2 rounded flex items-center gap-2 hover:bg-green-700 transition">
                ទាញយក Excel ទាំងអស់
            </button>
            <button onclick="window.print()" class="bg-gray-800 text-white px-4 py-2 rounded flex items-center gap-2 hover:bg-black transition">
                បោះពុម្ពទំព័រទាំងមូល
            </button>
        </div>
    </div>

    <div id="mainReport" class="space-y-10">
        
        <div id="sec_weight" class="report-section bg-white p-8 shadow-sm border rounded">
            <div class="flex justify-between items-center mb-4 no-print border-b pb-2">
                <h3 class="font-muol text-green-700 italic">១. តាមកម្រិតលើសទម្ងន់</h3>
                <button onclick="printSingleTable('sec_weight')" class="text-[12px] bg-blue-100 text-blue-700 px-3 py-1 rounded hover:bg-blue-200 border border-blue-300">
                    🖨️ ព្រីនតែតារាងនេះ
                </button>
            </div>
            
            <div class="hidden print:block text-center mb-6">
                <h2 class="font-muol text-md">របាយការណ៍ស្ថិតិយានយន្តល្មើសតាមកម្រិតលើសទម្ងន់ - <?= toKhmerNumber($filter_year) ?></h2>
                <p>ខេត្ត៖ <?= htmlspecialchars($my_province_name) ?></p>
            </div>

            <table id="table_weight" class="table-report w-full text-[11px] text-center border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th rowspan="2">កម្រិតលើសទម្ងន់</th>
                        <?php foreach($months_kh as $m) echo "<th>$m</th>"; ?>
                        <th>សរុប</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $g_total = 0; $m_sums = array_fill(0, 12, 0);
                    foreach($weight_data as $row): $r_total = $row['row_total'] ?? 0; $g_total += $r_total; ?>
                    <tr>
                        <td class="text-left font-bold p-2"><?= $row['row_label'] ?></td>
                        <?php foreach($months as $idx => $m_key): $val = $row[$m_key] ?? 0; $m_sums[$idx] += $val; ?>
                            <td><?= number_format($val) ?></td>
                        <?php endforeach; ?>
                        <td class="font-bold"><?= number_format($r_total) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div id="sec_period" class="report-section bg-white p-8 shadow-sm border rounded">
            <div class="flex justify-between items-center mb-4 no-print border-b pb-2">
                <h3 class="font-muol text-blue-700 italic">២. តាមរយៈពេលឃាត់ទុក</h3>
                <button onclick="printSingleTable('sec_period')" class="text-[12px] bg-blue-100 text-blue-700 px-3 py-1 rounded hover:bg-blue-200 border border-blue-300">
                    🖨️ ព្រីនតែតារាងនេះ
                </button>
            </div>

            <div class="hidden print:block text-center mb-6">
                <h2 class="font-muol text-md">របាយការណ៍ស្ថិតិយានយន្តល្មើសតាមរយៈពេលឃាត់ទុក - <?= toKhmerNumber($filter_year) ?></h2>
                <p>ខេត្ត៖ <?= htmlspecialchars($my_province_name) ?></p>
            </div>

            <table id="table_period" class="table-report w-full text-[11px] text-center">
                <thead>
                    <tr class="bg-gray-100">
                        <th>រយៈពេលឃាត់ទុក</th>
                        <?php foreach($months_kh as $m) echo "<th>$m</th>"; ?>
                        <th>សរុប</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($period_data as $row): ?>
                    <tr>
                        <td class="text-left p-2"><?= $row['row_label'] ?></td>
                        <?php foreach($months as $m_key): ?>
                            <td><?= number_format($row[$m_key] ?? 0) ?></td>
                        <?php endforeach; ?>
                        <td class="font-bold"><?= number_format($row['row_total'] ?? 0) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div id="sec_station" class="report-section bg-white p-8 shadow-sm border rounded">
            <div class="flex justify-between items-center mb-4 no-print border-b pb-2">
                <h3 class="font-muol text-orange-700 italic">៣. តាមស្ថានីយជញ្ជីង</h3>
                <button onclick="printSingleTable('sec_station')" class="text-[12px] bg-blue-100 text-blue-700 px-3 py-1 rounded hover:bg-blue-200 border border-blue-300">
                    🖨️ ព្រីនតែតារាងនេះ
                </button>
            </div>

            <div class="hidden print:block text-center mb-6">
                <h2 class="font-muol text-md">របាយការណ៍ស្ថិតិយានយន្តល្មើសតាមស្ថានីយជញ្ជីង - <?= toKhmerNumber($filter_year) ?></h2>
                <p>ខេត្ត៖ <?= htmlspecialchars($my_province_name) ?></p>
            </div>

            <table id="table_station" class="table-report w-full text-[11px] text-center border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th rowspan="2">ឈ្មោះស្ថានីយ</th>
                        <th colspan="4">ផ្ទុកលើសទម្ងន់</th>
                        <th rowspan="2">សរុប</th>
                    </tr>
                    <tr class="bg-gray-100">
                        <th><= ៥%</th><th>៥-១០%</th><th>១០-២០%</th><th>> ២០%</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($station_data as $row): ?>
                    <tr>
                        <td class="text-left p-2 font-bold"><?= $row['row_label'] ?></td>
                        <td><?= number_format($row['cat2']) ?></td><td><?= number_format($row['cat3']) ?></td>
                        <td><?= number_format($row['cat4']) ?></td><td><?= number_format($row['cat5']) ?></td>
                        <td class="font-bold"><?= number_format($row['cat2']+$row['cat3']+$row['cat4']+$row['cat5']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // មុខងារពិសេស៖ ព្រីនតែផ្នែកដែលចង់បាន
    function printSingleTable(divId) {
        // ១. ចាប់យក Content ក្នុង Div នោះ
        var content = document.getElementById(divId).innerHTML;
        var originalBody = document.body.innerHTML;

        // ២. បង្កើតទម្រង់សម្រាប់ Print (បន្ថែម Font និង Style)
        document.body.innerHTML = `
            <html>
                <head>
                    <title>Print Report</title>
                    <style>
                        body { font-family: 'Khmer OS Siemreap', sans-serif; padding: 40px; }
                        .font-muol { font-family: 'Khmer OS Muol Light', serif; }
                        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                        th, td { border: 1px solid black; padding: 5px; text-align: center; font-size: 11px; }
                        .no-print { display: none !important; }
                        .text-center { text-align: center; }
                    </style>
                </head>
                <body>
                    <div class="text-center">
                        <h2 class="font-muol">ព្រះរាជាណាចក្រកម្ពុជា</h2>
                        <h2 class="font-muol">ជាតិ សាសនា ព្រះមហាក្សត្រ</h2>
                        <br>
                    </div>
                    ${content}
                    <div style="margin-top: 50px; display: flex; justify-content: flex-end;">
                        <div class="text-center">
                            <p>ថ្ងៃទី...... ខែ...... ឆ្នាំ <?= toKhmerNumber(date('Y')) ?></p>
                            <p class="font-muol">មន្ត្រីត្រួតពិនិត្យ</p>
                        </div>
                    </div>
                </body>
            </html>
        `;

        window.print();
        
        // ៣. បោះ Content ដើមមកវិញ
        document.body.innerHTML = originalBody;
        window.location.reload(); // Reload ដើម្បីឱ្យ JavaScript ដើមដំណើរការវិញ
    }

    function exportToExcel() {
        var wb = XLSX.utils.book_new();
        var tables = [
            { id: 'table_weight', name: 'កម្រិតលើសទម្ងន់' },
            { id: 'table_period', name: 'រយៈពេលឃាត់ទុក' },
            { id: 'table_station', name: 'តាមស្ថានីយ' }
        ];
        tables.forEach(t => {
            var ws = XLSX.utils.table_to_sheet(document.getElementById(t.id));
            XLSX.utils.book_append_sheet(wb, ws, t.name);
        });
        XLSX.writeFile(wb, "Report_Full_<?= $filter_year ?>.xlsx");
    }
</script>
</body>
</html>