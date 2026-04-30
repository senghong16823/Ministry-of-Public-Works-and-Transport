<?php
session_start();
include('db_connection.php');

if (!isset($_GET['id'])) { header("Location: view_data.php"); exit(); }

$id = $_GET['id'];

// ទាញទិន្នន័យចាស់មកបង្ហាញ
$stmt = $conn->prepare("SELECT * FROM overweight_stats WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) { echo "រកមិនឃើញទិន្នន័យ!"; exit(); }

// នៅពេលចុចប៊ូតុង Update
if (isset($_POST['update_report'])) {
    $sql = "UPDATE overweight_stats SET 
            jan=:jan, feb=:feb, mar=:mar, apr=:apr, may=:may, jun=:jun, 
            jul=:jul, aug=:aug, sep=:sep, oct=:oct, nov=:nov, `dec`=:dec 
            WHERE id=:id";
    
    $stmt = $conn->prepare($sql);
    $_POST['id'] = $id; // បន្ថែម ID ទៅក្នុង Array ដើម្បី Update
    unset($_POST['update_report']); // ដកប៊ូតុងចេញពី Array
    
    if ($stmt->execute($_POST)) {
        header("Location: view_data.php?msg=updated");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>កែសម្រួលទិន្នន័យ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>@import url('https://fonts.googleapis.com/css2?family=Khmer+OS+Muol+Light&family=Khmer+OS+Siemreap&display=swap'); body { font-family: 'Khmer OS Siemreap', sans-serif; }</style>
</head>
<body class="bg-gray-100 flex">
    <?php include('sidebar.php'); ?>
    <main class="flex-1 p-8">
        <div class="max-w-4xl mx-auto bg-white p-8 rounded-2xl shadow-lg">
            <h2 class="font-muol text-blue-900 text-xl mb-6 border-b pb-4">កែសម្រួលទិន្នន័យស្ថិតិ (ឆ្នាំ <?= $data['stat_year'] ?>)</h2>
            
            <form method="POST" class="grid grid-cols-3 gap-4">
                <?php 
                $months = ['jan'=>'មករា','feb'=>'កុម្ភៈ','mar'=>'មីនា','apr'=>'មេសា','may'=>'ឧសភា','jun'=>'មិថុនា',
                           'jul'=>'កក្កដា','aug'=>'សីហា','sep'=>'កញ្ញា','oct'=>'តុលា','nov'=>'វិច្ឆិកា','dec'=>'ធ្នូ'];
                foreach ($months as $key => $label): 
                ?>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1"><?= $label ?></label>
                    <input type="number" name="<?= $key ?>" value="<?= $data[$key] ?>" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <?php endforeach; ?>

                <div class="col-span-3 flex gap-3 mt-6">
                    <button type="submit" name="update_report" class="bg-green-600 text-white px-8 py-2 rounded-xl hover:bg-green-700 shadow-lg font-bold transition">រក្សាទុកការកែប្រែ</button>
                    <a href="view_data.php" class="bg-gray-400 text-white px-8 py-2 rounded-xl hover:bg-gray-500 transition">ត្រឡប់ក្រោយ</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>