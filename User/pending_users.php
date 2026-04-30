<?php
session_start();
include('../User/db.php');

// ឆែកមើលតួនាទី Admin
if (!isset($_SESSION['role']) || strtolower(trim($_SESSION['role'])) !== 'admin') {
    header("Location: ../auth/Login.php");
    exit();
}

// មុខងារអនុម័ត (Approve)
if (isset($_GET['approve_id'])) {
    $id = $_GET['approve_id'];
    $stmt = $conn->prepare("UPDATE users SET status = 1 WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header("Location: pending_users.php?status=success");
    exit();
}

// មុខងារលុប (Reject/Delete)
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header("Location: pending_users.php?status=deleted");
    exit();
}

// ទាញទិន្នន័យអ្នករង់ចាំ (Status = 0)
$query = "SELECT u.*, p.province_name_kh FROM users u LEFT JOIN provinces p ON u.province_id = p.id WHERE u.status = 0 ORDER BY u.id DESC";
$stmt = $conn->query($query);
$pending_users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>អនុម័តអ្នកប្រើប្រាស់ - MPWT System</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;600;700&family=Moul&display=swap');
        
        body { 
            font-family: 'Kantumruy Pro', sans-serif; 
            display: flex; 
            flex-direction: column; 
            min-height: 100vh;
            background-color: #f1f5f9;
        }
        .font-muol { font-family: 'Moul', serif; }
        .content { flex: 1; }
        .glass-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        }
    </style>
</head>
<body>

    <div class="content p-4 md:p-10">
        <div class="max-w-6xl mx-auto">
            
            <?php if(isset($_GET['status'])): ?>
                <div id="alert" class="mb-6 p-4 rounded-xl text-sm font-bold flex items-center justify-between <?= $_GET['status'] == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                    <span><i class="fas <?= $_GET['status'] == 'success' ? 'fa-check-circle' : 'fa-info-circle' ?> mr-2"></i> 
                        <?= $_GET['status'] == 'success' ? 'អ្នកប្រើប្រាស់ត្រូវបានអនុម័តដោយជោគជ័យ!' : 'សំណើត្រូវបានលុបចោល។' ?>
                    </span>
                    <button onclick="document.getElementById('alert').style.display='none'"><i class="fas fa-times"></i></button>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-[2rem] shadow-2xl overflow-hidden border border-white/20">
                
                <div class="glass-header p-8 flex flex-col md:flex-row justify-between items-center gap-6 text-white">
                    <div class="flex items-center gap-5">
                        <div class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center shadow-inner">
                            <i class="fas fa-user-shield text-3xl"></i>
                        </div>
                        <div>
                            <h2 class="font-muol text-xl md:text-2xl tracking-wide">អនុម័តអ្នកប្រើប្រាស់</h2>
                            <p class="text-blue-100 text-sm opacity-80 mt-1 uppercase tracking-widest font-bold">Pending Requests Control</p>
                        </div>
                    </div>
                    <a href="dashboard.php" class="bg-white/10 hover:bg-white text-white hover:text-blue-900 px-6 py-3 rounded-2xl text-sm font-bold transition-all border border-white/30 flex items-center gap-2">
                        <i class="fas fa-th-large"></i> ផ្ទាំងគ្រប់គ្រង
                    </a>
                </div>

                <div class="p-8">
                    <?php if (count($pending_users) > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-slate-400 text-[11px] uppercase tracking-[2px] border-b border-slate-100">
                                    <th class="pb-6 px-4">ព័ត៌មានបុគ្គលិក</th>
                                    <th class="pb-6 px-4">អង្គភាព/មន្ទីរ</th>
                                    <th class="pb-6 px-4">ថ្ងៃចុះឈ្មោះ</th>
                                    <th class="pb-6 px-4 text-center">សកម្មភាព</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50 text-slate-600">
                                <?php foreach ($pending_users as $user): ?>
                                <tr class="hover:bg-slate-50 transition-colors group">
                                    <td class="py-6 px-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg border border-blue-100">
                                                <?= mb_substr($user['full_name'], 0, 1) ?>
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-800 text-base"><?= htmlspecialchars($user['full_name']) ?></div>
                                                <div class="text-xs text-slate-400 font-mono">User: <?= htmlspecialchars($user['username']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-6 px-4">
                                        <div class="inline-flex items-center gap-2 py-1 px-3 bg-blue-50 text-blue-700 rounded-lg text-xs font-bold border border-blue-100">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <?= htmlspecialchars($user['province_name_kh'] ?? 'ក្រសួងកណ្តាល') ?>
                                        </div>
                                    </td>
                                    <td class="py-6 px-4 text-sm font-medium">
                                        <?= date("d-M-Y", strtotime($user['created_at'] ?? 'now')) ?>
                                    </td>
                                    <td class="py-6 px-4">
                                        <div class="flex justify-center gap-3">
                                            <a href="?approve_id=<?= $user['id'] ?>" 
                                               onclick="return confirm('តើអ្នកពិតជាចង់អនុញ្ញាតឱ្យមន្ត្រីនេះប្រើប្រាស់ប្រព័ន្ធ?')"
                                               class="bg-emerald-500 hover:bg-emerald-600 text-white p-3 px-5 rounded-2xl text-xs font-bold transition-all shadow-lg shadow-emerald-200 flex items-center gap-2">
                                               <i class="fas fa-check-circle text-base"></i> អនុម័ត
                                            </a>
                                            <a href="?delete_id=<?= $user['id'] ?>" 
                                               onclick="return confirm('តើអ្នកពិតជាចង់លុបសំណើនេះ?')"
                                               class="bg-white border border-red-200 text-red-500 hover:bg-red-500 hover:text-white p-3 px-4 rounded-2xl text-xs transition-all shadow-sm">
                                               <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                        <div class="text-center py-28 border-2 border-dashed border-slate-100 rounded-[2rem]">
                            <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-user-shield text-4xl text-slate-200"></i>
                            </div>
                            <h3 class="text-slate-500 font-bold text-lg">មិនមានសំណើរង់ចាំ</h3>
                            <p class="text-slate-400 text-sm mt-1">ទិន្នន័យត្រូវបានធ្វើបច្ចុប្បន្នភាពចុងក្រោយបង្អស់។</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-10">
        <?php include('../footer/Footer.php'); ?>
    </div>

    <script>
        // បិទ Alert អូតូក្នុងរយៈពេល ៥ វិនាទី
        setTimeout(() => {
            const alert = document.getElementById('alert');
            if(alert) alert.style.display = 'none';
        }, 5000);
    </script>
</body>
</html>