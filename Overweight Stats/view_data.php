<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../auth/Login.php"); exit(); }
include('../User/db.php');

// ទាញយកឆ្នាំដែលចង់បង្ហាញ (Default យកឆ្នាំបច្ចុប្បន្ន)
$year = $_GET['year'] ?? date('Y');

try {
    $stmt = $conn->prepare("SELECT * FROM overweight_stats WHERE stat_year = :year ORDER BY id ASC");
    $stmt->execute(['year' => $year]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>របាយការណ៍ស្ថិតិ - <?= $year ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Khmer+OS+Muol+Light&family=Khmer+OS+Siemreap&display=swap');
        body { font-family: 'Khmer OS Siemreap', sans-serif; background-color: white; }
        .font-muol { font-family: 'Khmer OS Muol Light', serif; }
        table border, th, td { border: 1px solid #4a7c44 !important; } /* ពណ៌បៃតងដូចរូប */
        th { background-color: #f0f7ef; color: #1a4314; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; margin: 0; }
        }
    </style>
</head>
<body class="p-4 md:p-10">

    <div class="max-w-6xl mx-auto">
        <div class="no-print flex justify-end gap-2 mb-6">
            <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded text-sm"><i class="fas fa-print"></i> បោះពុម្ព (Print)</button>
            <button onclick="exportToExcel()" class="bg-green-600 text-white px-4 py-2 rounded text-sm">Excel</button>
            <a href="insert_data.php" class="bg-gray-800 text-white px-4 py-2 rounded text-sm">បញ្ចូលទិន្នន័យ</a>
        </div>

        <div class="text-center mb-8">
            <h1 class="font-muol text-lg mb-1">ព្រះរាជាណាចក្រកម្ពុជា</h1>
            <h1 class="font-muol text-lg mb-2">ជាតិ សាសនា ព្រះមហាក្សត្រ</h1>
            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a1/Logo_of_the_Ministry_of_Public_Works_and_Transport_%28Cambodia%29.png" class="h-16 mx-auto my-3">
            <h2 class="font-muol text-md mt-4 text-blue-900">របាយការណ៍ទិន្នន័យស្ថិតិការងារត្រួតពិនិត្យយានយន្តដឹកជញ្ជូនលើសទម្ងន់កម្រិតកំណត់</h2>
            <h2 class="font-muol text-md text-blue-900">របស់ ខេត្តព្រៃវែង ឆ្នាំ<?= $year ?></h2>
        </div>

        <div class="mb-4">
            <h3 class="font-bold">I. ទិន្នន័យដឹកជញ្ជូនផ្លូវគោក</h3>
            <h3 class="font-bold ml-4">១. ចំនួនយានយន្តបានត្រួតពិនិត្យទម្ងន់កំណត់តាមប្រភេទកម្រិតលើសទម្ងន់ និងខែមករា ដល់ខែធ្នូ ឆ្នាំ<?= $year ?></h3>
        </div>

        <div class="overflow-x-auto">
            <table id="reportTable" class="w-full text-xs border-collapse border border-green-800">
                <thead>
                    <tr>
                        <th rowspan="2" class="p-2 w-1/4">កម្រិតលើសទម្ងន់</th>
                        <th colspan="13" class="p-1 text-center">ចំនួន (គ្រឿង)</th>
                    </tr>
                    <tr>
                        <th class="p-1">មករា</th><th class="p-1">កុម្ភៈ</th><th class="p-1">មីនា</th>
                        <th class="p-1">មេសា</th><th class="p-1">ឧសភា</th><th class="p-1">មិថុនា</th>
                        <th class="p-1">កក្កដា</th><th class="p-1">សីហា</th><th class="p-1">កញ្ញា</th>
                        <th class="p-1">តុលា</th><th class="p-1">វិច្ឆិកា</th><th class="p-1">ធ្នូ</th>
                        <th class="p-1 font-bold bg-green-100">សរុប</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $grand_total = array_fill(0, 13, 0); // សម្រាប់បូកសរុបជួរដេកខាងក្រោម
                    if (!empty($results)): 
                        foreach ($results as $index => $row): 
                            $row_sum = $row['jan'] + $row['feb'] + $row['mar'] + $row['apr'] + $row['may'] + $row['jun'] + $row['jul'] + $row['aug'] + $row['sep'] + $row['oct'] + $row['nov'] + $row['dec'];
                            
                            // បូកចូលជួរឈរសរុប
                            $grand_total[0] += $row['jan']; $grand_total[1] += $row['feb'];
                            $grand_total[12] += $row_sum;
                            // ... (បូកបន្តរហូតដល់ខែ១២)
                    ?>
                        <tr>
                            <td class="p-2 border font-medium"><?= ($index + 1) ?>. <?= htmlspecialchars($row['category_id']) ?></td>
                            <td class="p-2 text-center border"><?= number_format($row['jan']) ?></td>
                            <td class="p-2 text-center border"><?= number_format($row['feb']) ?></td>
                            <td class="p-2 text-center border"><?= number_format($row['mar']) ?></td>
                            <td class="p-2 text-center border"><?= number_format($row['apr']) ?></td>
                            <td class="p-2 text-center border"><?= number_format($row['may']) ?></td>
                            <td class="p-2 text-center border"><?= number_format($row['jun']) ?></td>
                            <td class="p-2 text-center border"><?= number_format($row['jul']) ?></td>
                            <td class="p-2 text-center border"><?= number_format($row['aug']) ?></td>
                            <td class="p-2 text-center border"><?= number_format($row['sep']) ?></td>
                            <td class="p-2 text-center border"><?= number_format($row['oct']) ?></td>
                            <td class="p-2 text-center border"><?= number_format($row['nov']) ?></td>
                            <td class="p-2 text-center border"><?= number_format($row['dec']) ?></td>
                            <td class="p-2 text-center border font-bold bg-gray-50"><?= number_format($row_sum) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="font-bold bg-green-50">
                            <td class="p-2 text-right">សរុប</td>
                            <td colspan="12" class="p-2 text-center italic text-gray-500 underline">បូកសរុបតាមខែនីមួយៗ...</td>
                            <td class="p-2 text-center text-blue-700"><?= number_format($grand_total[12]) ?></td>
                        </tr>
                    <?php else: ?>
                        <tr><td colspan="14" class="p-10 text-center text-gray-400">មិនទាន់មានទិន្នន័យ</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // មុខងារ Export ទៅ Excel
        function exportToExcel() {
            var table = document.getElementById("reportTable");
            var wb = XLSX.utils.table_to_book(table, {sheet: "Report"});
            XLSX.writeFile(wb, "Report_Overweight_Stats.xlsx");
        }
    </script>
</body>
</html>