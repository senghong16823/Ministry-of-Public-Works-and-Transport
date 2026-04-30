<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../auth/Login.php"); exit(); }
include('../User/db.php');

$user_id = $_SESSION['user_id'];
$message = "";

// ១. ទាញយកព័ត៌មានខេត្តរបស់ User (ធានាថាមាន Province ID)
$u_stmt = $conn->prepare("SELECT u.province_id, p.province_name_kh FROM users u JOIN provinces p ON u.province_id = p.id WHERE u.id = :uid");
$u_stmt->execute([':uid' => $user_id]);
$curr_user = $u_stmt->fetch(PDO::FETCH_ASSOC);
$my_province_id = $curr_user['province_id'] ?? 0;
$my_province_name = $curr_user['province_name_kh'] ?? "មិនស្គាល់ខេត្ត";

$months = ['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec'];

// ២. ដំណើរការរក្សាទុកទិន្នន័យ
if (isset($_POST['save_data'])) {
    $type = $_POST['entry_type']; 
    $year = $_POST['stat_year'];
    $station_id = $_POST['station_id'];

    try {
        $conn->beginTransaction();

        // ប្រសិនបើ User បញ្ចូលស្ថានីយថ្មីដោយដៃ
        if ($station_id === "new" && !empty($_POST['custom_station'])) {
            $ins_st = $conn->prepare("INSERT INTO weighing_stations (station_name_kh, province_id) VALUES (?, ?)");
            $ins_st->execute([$_POST['custom_station'], $my_province_id]);
            $station_id = $conn->lastInsertId();
        }

        foreach ($_POST['val'] as $item_id => $m_data) {
            $cat_id = ($type == 'category') ? $item_id : 0;
            $per_id = ($type == 'period') ? $item_id : 0;

            $sql = "INSERT INTO overweight_stats (province_id, station_id, category_id, period_id, stat_year, 
                    jan, feb, mar, apr, may, jun, jul, aug, sep, oct, nov, `dec`) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                $my_province_id, $station_id, $cat_id, $per_id, $year,
                (int)$m_data['jan'], (int)$m_data['feb'], (int)$m_data['mar'], (int)$m_data['apr'], 
                (int)$m_data['may'], (int)$m_data['jun'], (int)$m_data['jul'], (int)$m_data['aug'], 
                (int)$m_data['sep'], (int)$m_data['oct'], (int)$m_data['nov'], (int)$m_data['dec']
            ]);
        }
        $conn->commit();
        $message = "<div class='max-w-6xl mx-auto mt-4 bg-green-500 text-white p-4 rounded-xl shadow-lg animate-bounce'>✅ រក្សាទុកទិន្នន័យបានជោគជ័យ!</div>";
    } catch (Exception $e) {
        $conn->rollBack();
        $message = "<div class='max-w-6xl mx-auto mt-4 bg-red-500 text-white p-4 rounded-xl shadow-lg'>❌ កំហុស៖ ".$e->getMessage()."</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>បញ្ចូលទិន្នន័យស្ថិតិ - <?= $my_province_name ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Khmer+OS+Muol+Light&family=Khmer+OS+Siemreap&display=swap');
        body { font-family: 'Khmer OS Siemreap', sans-serif; }
        .tab-active { border-bottom: 4px solid #1e40af; color: #1e40af; font-weight: bold; background-color: #eff6ff; }
    </style>
</head>
<body class="bg-gray-100 p-4 md:p-8">

    <div class="max-w-6xl mx-auto mb-4 flex justify-between items-center">
        <a href="../User/dashboard_user.php" class="inline-flex items-center text-blue-800 hover:text-blue-600 transition font-bold">
            <i class="fas fa-arrow-left mr-2"></i> ត្រឡប់ទៅ Dashboard
        </a>
        <span class="bg-blue-100 text-blue-800 px-4 py-1 rounded-full text-sm font-bold">ខេត្ត៖ <?= $my_province_name ?></span>
    </div>

    <div class="max-w-6xl mx-auto bg-white shadow-2xl rounded-3xl overflow-hidden border border-gray-200">
        <div class="bg-blue-900 p-6 text-white text-center">
            <h1 class="font-muol text-xl uppercase">បញ្ចូលស្ថិតិយានយន្តលើសទម្ងន់</h1>
        </div>

        <?= $message ?>

        <div class="flex border-b bg-gray-50 overflow-x-auto">
            <button type="button" onclick="showTab('category')" id="btn_category" class="flex-1 min-w-[150px] py-4 tab-active transition-all border-r">១. តាមកម្រិតលើសទម្ងន់</button>
            <button type="button" onclick="showTab('period')" id="btn_period" class="flex-1 min-w-[150px] py-4 text-gray-500 hover:text-blue-700 transition-all border-r">២. តាមរយៈពេលឃាត់ទុក</button>
            <button type="button" onclick="showTab('station')" id="btn_station" class="flex-1 min-w-[150px] py-4 text-gray-500 hover:text-blue-700 transition-all">៣. តាមស្ថានីយ (សរុប)</button>
        </div>

        <div class="p-4 md:p-8">
            <form method="POST" id="mainForm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 bg-blue-50 p-6 rounded-2xl border border-blue-100 shadow-inner">
                    <div>
                        <label class="block mb-2 font-bold text-blue-900"><i class="fas fa-gas-pump mr-2"></i>ស្ថានីយជញ្ជីង</label>
                        <select name="station_id" id="station_select" onchange="checkStation(this.value)" required class="w-full p-3 border border-blue-200 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none shadow-sm mb-3">
                            <option value="">-- ជ្រើសរើសស្ថានីយ --</option>
                            <?php
                            $st_stmt = $conn->prepare("SELECT id, station_name_kh FROM weighing_stations WHERE province_id = ?");
                            $st_stmt->execute([$my_province_id]);
                            $found_stations = $st_stmt->fetchAll();
                            foreach($found_stations as $st) {
                                echo "<option value='{$st['id']}'>{$st['station_name_kh']}</option>";
                            }
                            ?>
                            <option value="new" class="text-blue-600 font-bold">+ បញ្ចូលឈ្មោះស្ថានីយថ្មី</option>
                        </select>
                        <input type="text" name="custom_station" id="custom_station_input" placeholder="វាយឈ្មោះស្ថានីយនៅទីនេះ..." class="hidden w-full p-3 border-2 border-blue-400 rounded-xl outline-none focus:ring-2 focus:ring-blue-200 animate-pulse">
                    </div>

                    <div>
                        <label class="block mb-2 font-bold text-blue-900"><i class="fas fa-calendar-alt mr-2"></i>ឆ្នាំស្ថិតិ</label>
                        <input type="number" name="stat_year" value="<?= date('Y') ?>" class="w-full p-3 border border-blue-200 rounded-xl text-center font-bold text-blue-900 outline-none focus:ring-2 focus:ring-blue-400 shadow-sm">
                    </div>
                </div>

                <input type="hidden" name="entry_type" id="entry_type" value="category">

                <div id="tab_category" class="tab-content">
                    <h3 class="text-blue-800 font-bold mb-4 flex items-center"><i class="fas fa-chart-line mr-2"></i> បញ្ចូលតាមកម្រិតលើសទម្ងន់ (%)</h3>
                    <?php 
                    $cats = $conn->query("SELECT * FROM weight_categories ORDER BY id ASC")->fetchAll();
                    renderTable($cats, 'category_name', $months); 
                    ?>
                </div>

                <div id="tab_period" class="tab-content hidden">
                    <h3 class="text-green-700 font-bold mb-4 flex items-center"><i class="fas fa-clock mr-2"></i> បញ្ចូលតាមរយៈពេលឃាត់ទុក</h3>
                    <?php 
                    $pers = $conn->query("SELECT * FROM detention_periods ORDER BY id ASC")->fetchAll();
                    renderTable($pers, 'period_name_kh', $months); 
                    ?>
                </div>

                <div id="tab_station" class="tab-content hidden">
                    <h3 class="text-purple-700 font-bold mb-4 flex items-center"><i class="fas fa-sum mr-2"></i> បញ្ចូលស្ថិតិសរុបប្រចាំស្ថានីយ</h3>
                    <?php renderTable([['id'=>0, 'name'=>'សរុបរួមប្រចាំស្ថានីយ']], 'name', $months); ?>
                </div>

                <div class="mt-8">
                    <button type="submit" name="save_data" class="w-full bg-blue-800 text-white py-4 rounded-2xl font-bold hover:bg-blue-900 transition-all shadow-lg flex items-center justify-center gap-3 text-lg">
                        <i class="fas fa-save"></i> រក្សាទុកទិន្នន័យផ្នែកនេះ
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // ប្តូរ Tab
        function showTab(type) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            document.getElementById('tab_' + type).classList.remove('hidden');
            
            document.querySelectorAll('button[id^="btn_"]').forEach(btn => {
                btn.classList.remove('tab-active');
                btn.classList.add('text-gray-500');
            });
            document.getElementById('btn_' + type).classList.add('tab-active');
            document.getElementById('btn_' + type).classList.remove('text-gray-500');

            document.getElementById('entry_type').value = type;
        }

        // ពិនិត្យមើលថាតើ User ចង់បញ្ចូលដៃឬអត់
        function checkStation(val) {
            const customInput = document.getElementById('custom_station_input');
            if(val === 'new') {
                customInput.classList.remove('hidden');
                customInput.setAttribute('required', 'required');
                customInput.focus();
            } else {
                customInput.classList.add('hidden');
                customInput.removeAttribute('required');
            }
        }
    </script>
</body>
</html>

<?php
function renderTable($items, $label_key, $months) {
    if(empty($items)) {
        echo "<p class='text-red-500 p-4 border rounded bg-red-50'>មិនមានទិន្នន័យក្នុង Database ឡើយ (សូមពិនិត្យ Table របស់អ្នក)</p>";
        return;
    }
    echo '<div class="overflow-x-auto border border-gray-200 rounded-2xl shadow-sm">';
    echo '<table class="w-full text-sm text-center border-collapse">';
    echo '<tr class="bg-blue-900 text-white"><th class="p-4 border-r font-normal min-w-[200px]">ប្រភេទព័ត៌មាន</th>';
    foreach($months as $m) echo "<th class='p-4 border-r font-normal uppercase text-[10px] md:text-xs'>$m</th>";
    echo '</tr>';
    foreach ($items as $row) {
        echo '<tr class="hover:bg-blue-50 transition border-b">';
        echo '<td class="p-4 border-r font-bold text-gray-700 bg-gray-50 text-left">'.$row[$label_key].'</td>';
        foreach ($months as $m) {
            echo "<td class='p-2 border-r'><input type='number' name='val[{$row['id']}][$m]' value='0' min='0' class='w-16 p-2 text-center bg-transparent border-b-2 border-gray-200 focus:border-blue-600 outline-none transition font-semibold text-blue-900'></td>";
        }
        echo '</tr>';
    }
    echo '</table></div>';
}
?>