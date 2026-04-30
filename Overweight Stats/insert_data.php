<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../auth/Login.php"); exit(); }
include('../User/db.php');

$message = "";
$user_id = $_SESSION['user_id'];

// ១. ទាញយកព័ត៌មានមន្ទីរខេត្តរបស់ User ដែលកំពុង Login
$u_stmt = $conn->prepare("SELECT u.province_id, p.province_name_kh 
                          FROM users u 
                          JOIN provinces p ON u.province_id = p.id 
                          WHERE u.id = :uid");
$u_stmt->execute([':uid' => $user_id]);
$curr_user = $u_stmt->fetch(PDO::FETCH_ASSOC);

$my_province_id = $curr_user['province_id'] ?? 0;
$my_province_name = $curr_user['province_name_kh'] ?? "មិនស្គាល់មន្ទីរ";

// កំណត់ឈ្មោះកម្រិតលើសទម្ងន់ទាំង ៥ ជា Array
$categories = [
    "ផ្នែកមិនលើសទម្ងន់",
    "ផ្នែកលើស៥% ចុះក្រោម (<=៥%)",
    "ផ្នែកលើសពី៥% ដល់១០%",
    "ផ្នែកលើសពី១០% ដល់២០%",
    "ផ្នែកលើសពី២០% ឡើង"
];

$months = [
    'jan', 'feb', 'mar', 'apr', 'may', 'jun', 
    'jul', 'aug', 'sep', 'oct', 'nov', 'dec'
];

if (isset($_POST['save_all_data'])) {
    try {
        $conn->beginTransaction(); 

        $sql = "INSERT INTO overweight_stats 
                (stat_year, category_id, province_id, jan, feb, mar, apr, may, jun, jul, aug, sep, oct, nov, `dec`) 
                VALUES (:year, :cat, :p_id, :m1, :m2, :m3, :m4, :m5, :m6, :m7, :m8, :m9, :m10, :m11, :m12)";
        $stmt = $conn->prepare($sql);

        $year = $_POST['stat_year'];
        $province_id = $_POST['province_id']; // ចាប់យកពី hidden input

        foreach ($categories as $index => $cat_name) {
            $data = [
                ':year' => $year,
                ':cat'  => $cat_name,
                ':p_id' => $province_id,
                ':m1'   => (int)($_POST['data'][$index]['jan'] ?: 0),
                ':m2'   => (int)($_POST['data'][$index]['feb'] ?: 0),
                ':m3'   => (int)($_POST['data'][$index]['mar'] ?: 0),
                ':m4'   => (int)($_POST['data'][$index]['apr'] ?: 0),
                ':m5'   => (int)($_POST['data'][$index]['may'] ?: 0),
                ':m6'   => (int)($_POST['data'][$index]['jun'] ?: 0),
                ':m7'   => (int)($_POST['data'][$index]['jul'] ?: 0),
                ':m8'   => (int)($_POST['data'][$index]['aug'] ?: 0),
                ':m9'   => (int)($_POST['data'][$index]['sep'] ?: 0),
                ':m10'  => (int)($_POST['data'][$index]['oct'] ?: 0),
                ':m11'  => (int)($_POST['data'][$index]['nov'] ?: 0),
                ':m12'  => (int)($_POST['data'][$index]['dec'] ?: 0)
            ];
            $stmt->execute($data);
        }

        $conn->commit();
        $message = "<div class='bg-green-500 text-white p-4 rounded-xl mb-6 shadow-lg flex items-center gap-3'>
                        <i class='fas fa-check-circle text-xl'></i>
                        <span>រក្សាទុកទិន្នន័យសម្រាប់មន្ទីរ " . htmlspecialchars($my_province_name) . " បានជោគជ័យ!</span>
                    </div>";
    } catch (Exception $e) {
        $conn->rollBack();
        $message = "<div class='bg-red-500 text-white p-4 rounded-xl mb-6 shadow-lg'>❌ កំហុស៖ " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>បញ្ចូលទិន្នន័យស្ថិតិ - <?= $my_province_name ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Khmer+OS+Muol+Light&family=Khmer+OS+Siemreap&display=swap');
        body { font-family: 'Khmer OS Siemreap', sans-serif; background-color: #f8fafc; }
        .font-muol { font-family: 'Khmer OS Muol Light', serif; }
        input::-webkit-outer-spin-button, input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
        
        /* Custom Scrollbar សម្រាប់តារាង */
        .table-container::-webkit-scrollbar { height: 8px; }
        .table-container::-webkit-scrollbar-track { background: #f1f1f1; }
        .table-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .table-container::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="p-2 md:p-6">

<div class="max-w-[1400px] mx-auto bg-white p-4 md:p-8 rounded-[2rem] shadow-2xl border border-gray-100">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 border-b border-gray-100 pb-6">
        <div>
            <h2 class="text-2xl font-muol text-blue-900 mb-2">បញ្ចូលទិន្នន័យស្ថិតិប្រចាំឆ្នាំ</h2>
            <div class="flex items-center gap-2 text-blue-700 bg-blue-50 px-3 py-1 rounded-full w-fit">
                <i class="fas fa-building text-sm"></i>
                <span class="text-sm font-bold">អង្គភាព៖ <?= htmlspecialchars($my_province_name) ?></span>
            </div>
        </div>
        <a href="../User/dashboard_user.php" class="flex items-center gap-2 bg-gray-100 px-5 py-2.5 rounded-xl hover:bg-gray-200 transition-all text-gray-700 font-bold text-sm">
            <i class="fas fa-arrow-left"></i> ត្រឡប់ទៅវិញ
        </a>
    </div>

    <?= $message ?>

    <form method="POST">
        <input type="hidden" name="province_id" value="<?= $my_province_id ?>">

        <div class="flex flex-wrap items-end gap-6 mb-8 bg-slate-50 p-6 rounded-2xl border border-slate-200">
            <div class="w-full md:w-48">
                <label class="block text-sm font-bold mb-2 text-slate-700">សម្រាប់ឆ្នាំ</label>
                <div class="relative">
                    <i class="fas fa-calendar-alt absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="number" name="stat_year" value="<?= date('Y') ?>" required 
                           class="w-full pl-11 p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none font-bold text-blue-900">
                </div>
            </div>
            <div class="hidden md:block">
                <p class="text-sm text-slate-500 italic mb-3 leading-tight">
                    * សូមបំពេញចំនួនយានយន្តតាមកម្រិតនីមួយៗ និងតាមខែនីមួយៗខាងក្រោម។<br>
                    * ប្រសិនបើគ្មានទិន្នន័យ សូមទុកលេខ ០។
                </p>
            </div>
        </div>

        <div class="table-container overflow-x-auto rounded-2xl border border-slate-200 shadow-sm">
            <table class="w-full text-sm text-left border-collapse">
                <thead class="bg-blue-900 text-white">
                    <tr>
                        <th class="p-4 border-r border-blue-800 sticky left-0 bg-blue-900 z-10 min-w-[260px] shadow-[2px_0_5px_rgba(0,0,0,0.1)]">កម្រិតលើសទម្ងន់</th>
                        <?php 
                        $kh_months = ['មករា','កុម្ភៈ','មីនា','មេសា','ឧសភា','មិថុនា','កក្កដា','សីហា','កញ្ញា','តុលា','វិច្ឆិកា','ធ្នូ'];
                        foreach($kh_months as $m_kh) echo "<th class='p-4 border-r border-blue-800 text-center min-w-[100px]'>$m_kh</th>"; 
                        ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php foreach ($categories as $index => $cat_name): ?>
                    <tr class="hover:bg-blue-50/50 transition-colors group">
                        <td class="p-4 font-bold text-slate-700 border-r bg-slate-50 sticky left-0 z-10 shadow-[2px_0_5px_rgba(0,0,0,0.02)] group-hover:bg-blue-50 transition-colors">
                            <div class="flex items-center gap-3">
                                <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                <?= $cat_name ?>
                            </div>
                        </td>
                        <?php foreach ($months as $m_key): ?>
                        <td class="p-1 border-r">
                            <input type="number" 
                                   name="data[<?= $index ?>][<?= $m_key ?>]" 
                                   value="0" min="0"
                                   class="w-full p-3 bg-transparent text-center focus:bg-white focus:ring-2 focus:ring-inset focus:ring-blue-400 outline-none transition-all rounded-lg font-medium text-slate-800">
                        </td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-10 flex flex-col md:flex-row justify-end gap-4">
            <button type="reset" class="px-8 py-3.5 bg-slate-100 text-slate-600 rounded-2xl hover:bg-slate-200 font-bold transition-all order-2 md:order-1">
                <i class="fas fa-undo mr-2"></i> សម្អាតទិន្នន័យ
            </button>
            <button type="submit" name="save_all_data" class="px-12 py-3.5 bg-blue-800 text-white rounded-2xl hover:bg-blue-900 font-bold shadow-xl transition-all transform hover:-translate-y-1 active:scale-95 order-1 md:order-2">
                <i class="fas fa-save mr-2"></i> រក្សាទុកទិន្នន័យទាំងអស់
            </button>
        </div>
    </form>
</div>

</body>
</html>