<?php
session_start();
include('../User/db.php');

// ១. ឆែកមើល Session
if (!isset($_SESSION['role'])) {
    header("Location: ../auth/Login.php");
    exit();
}

// ២. Logic សម្រាប់ Reset Password
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_reset'])) {
    $u_id = $_POST['u_id'];
    $new_p = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password = :p WHERE id = :id");
    $stmt->execute([':p' => $new_p, ':id' => $u_id]);
    header("Location: " . $_SERVER['PHP_SELF'] . "?status=updated");
    exit();
}

// ៣. Logic សម្រាប់ Soft Delete (បិទគណនី)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_delete'])) {
    $u_id = $_POST['u_id'];
    $stmt = $conn->prepare("UPDATE users SET status = 0 WHERE id = :id");
    $stmt->execute([':id' => $u_id]);
    header("Location: " . $_SERVER['PHP_SELF'] . "?status=deleted");
    exit();
}

// ៤. ទាញទិន្នន័យអ្នកប្រើប្រាស់ (status = 1) រួមទាំងរូបភាព Profile
try {
    $query = "SELECT u.id, u.full_name, u.username, u.email, u.phone, u.role, u.profile_image, p.province_name_kh 
              FROM users u 
              LEFT JOIN provinces p ON u.province_id = p.id 
              WHERE u.status = 1 
              ORDER BY u.role ASC, u.full_name ASC";
    $stmt = $conn->query($query);
    $active_users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>បញ្ជីអ្នកប្រើប្រាស់ - MPWT Digital System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;600;700&family=Moul&display=swap');
        body { font-family: 'Kantumruy Pro', sans-serif; display: flex; flex-direction: column; min-height: 100vh; background-color: #f1f5f9; }
        .font-muol { font-family: 'Moul', serif; }
        .content { flex: 1; }
        .header-gradient { background: linear-gradient(135deg, #1b2861 0%, #2563eb 100%); }
    </style>
</head>
<body>

    <div class="content p-4 md:p-10">
        <div class="max-w-6xl mx-auto">
            
            <?php if(isset($_GET['status'])): ?>
                <?php if($_GET['status'] == 'updated'): ?>
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-2xl text-sm font-bold animate-pulse">
                        <i class="fas fa-check-circle mr-2"></i> លេខសម្ងាត់ត្រូវបានផ្លាស់ប្តូរដោយជោគជ័យ!
                    </div>
                <?php elseif($_GET['status'] == 'deleted'): ?>
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-2xl text-sm font-bold">
                        <i class="fas fa-trash-alt mr-2"></i> គណនីត្រូវបានបិទ/លុបដោយជោគជ័យ!
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="bg-white rounded-[2rem] shadow-2xl overflow-hidden border border-white">
                <div class="header-gradient p-8 flex flex-col md:flex-row justify-between items-center gap-6 text-white">
                    <div class="flex items-center gap-5">
                        <div class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center shadow-lg border border-white/30">
                            <i class="fas fa-users-viewfinder text-3xl"></i>
                        </div>
                        <div>
                            <h2 class="font-muol text-xl md:text-2xl tracking-wide">បញ្ជីអ្នកប្រើប្រាស់ក្នុងប្រព័ន្ធ</h2>
                            <p class="text-blue-100 text-xs font-bold uppercase tracking-[2px] opacity-80 mt-1">Authorized Personnel List</p>
                        </div>
                    </div>
                    <a href="dashboard.php" class="bg-white/10 hover:bg-white hover:text-blue-900 text-white px-6 py-3 rounded-2xl text-sm font-bold transition-all flex items-center gap-2 border border-white/20">
                        <i class="fas fa-arrow-left"></i> ត្រឡប់ក្រោយ
                    </a>
                </div>

                <div class="p-8">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-slate-400 text-[11px] uppercase tracking-[2px] border-b border-slate-100 font-black">
                                    <th class="pb-6 px-4">ព័ត៌មានមន្ត្រី</th>
                                    <th class="pb-6 px-4">អង្គភាព/មន្ទីរ</th>
                                    <th class="pb-6 px-4 text-center">តួនាទី</th>
                                    <th class="pb-6 px-4 text-center">សកម្មភាព</th>
                                </tr>
                            </thead>
                           <tbody class="divide-y divide-slate-50">
                                <?php if (count($active_users) > 0): ?>
                                    <?php foreach ($active_users as $user): ?>
                                    <tr class="hover:bg-blue-50/40 transition-all group">
                                        <td class="py-6 px-4">
                                            <div class="flex items-center gap-4">
                                                <div class="w-12 h-12 rounded-xl overflow-hidden border-2 border-white shadow-sm flex-shrink-0 bg-slate-100">
                                                    <?php 
                                                        $user_img = !empty($user['profile_image']) ? $user['profile_image'] : 'default.png';
                                                        $img_path = "../uploads/profiles/" . $user_img;
                                                        
                                                        if (file_exists($img_path)): 
                                                    ?>
                                                        <img src="<?= $img_path ?>" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110" alt="Profile">
                                                    <?php else: ?>
                                                        <div class="w-full h-full bg-gradient-to-tr from-blue-600 to-blue-400 text-white flex items-center justify-center font-bold text-lg">
                                                            <?= mb_substr($user['full_name'], 0, 1) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                
                                                <div>
                                                    <div class="font-bold text-slate-800 text-sm"><?= htmlspecialchars($user['full_name']) ?></div>
                                                    <div class="text-[11px] text-slate-400 font-mono italic">User: <?= htmlspecialchars($user['username']) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td class="py-6 px-4 text-sm text-slate-600 font-semibold">
                                            <?= htmlspecialchars($user['province_name_kh'] ?? 'ទីស្តីការក្រសួង') ?>
                                        </td>
                                        
                                        <td class="py-6 px-4 text-center">
                                            <span class="inline-block <?= strtolower($user['role']) == 'admin' ? 'bg-orange-50 text-orange-600 border-orange-100' : 'bg-slate-50 text-slate-600 border-slate-100' ?> text-[10px] font-black px-3 py-1.5 rounded-lg border uppercase">
                                                <?= htmlspecialchars($user['role']) ?>
                                            </span>
                                        </td>
                                        
                                        <td class="py-6 px-4 text-center flex justify-center gap-2 mt-2">
                                            <button onclick="openResetModal(<?= $user['id'] ?>, '<?= htmlspecialchars($user['full_name']) ?>')" 
                                                    class="p-2.5 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition-all shadow-sm" title="Reset Password">
                                                <i class="fas fa-key"></i>
                                            </button>
                                            <button onclick="openDeleteModal(<?= $user['id'] ?>, '<?= htmlspecialchars($user['full_name']) ?>')" 
                                                    class="p-2.5 bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all shadow-sm" title="Delete User">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="py-10 text-center text-slate-400 italic">មិនមានទិន្នន័យអ្នកប្រើប្រាស់ឡើយ</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="resetModal" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-md overflow-hidden">
            <div class="bg-blue-600 p-6 text-white flex justify-between items-center">
                <h3 class="font-muol tracking-wider">កំណត់លេខសម្ងាត់ថ្មី</h3>
                <button onclick="closeModal('resetModal')" class="hover:rotate-90 transition-transform"><i class="fas fa-times text-xl"></i></button>
            </div>
            <form method="POST" class="p-8">
                <input type="hidden" name="u_id" id="modal_u_id">
                <p class="text-slate-500 text-sm mb-6">កំពុងកែប្រែគណនី៖ <span id="modal_u_name" class="font-bold text-blue-700"></span></p>
                <div class="mb-6">
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-2">លេខសម្ងាត់ថ្មី</label>
                    <input type="password" name="new_password" required minlength="6" class="w-full p-4 bg-slate-100 rounded-2xl border-2 border-transparent focus:border-blue-500 focus:bg-white outline-none transition-all font-mono" placeholder="••••••••">
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="closeModal('resetModal')" class="flex-1 py-4 text-slate-400 font-bold hover:bg-slate-50 rounded-2xl transition">បោះបង់</button>
                    <button type="submit" name="confirm_reset" class="flex-1 py-4 bg-blue-600 text-white font-bold rounded-2xl shadow-lg hover:bg-blue-700 transition">យល់ព្រម</button>
                </div>
            </form>
        </div>
    </div>

    <div id="deleteModal" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-md overflow-hidden">
            <div class="bg-red-600 p-6 text-white flex justify-between items-center">
                <h3 class="font-muol tracking-wider">បញ្ជាក់ការលុប</h3>
                <button onclick="closeModal('deleteModal')" class="hover:rotate-90 transition-transform"><i class="fas fa-times text-xl"></i></button>
            </div>
            <form method="POST" class="p-8 text-center">
                <input type="hidden" name="u_id" id="delete_u_id">
                <div class="w-20 h-20 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h4 class="text-lg font-bold text-slate-800 mb-2">តើអ្នកពិតជាចង់បិទគណនីនេះ?</h4>
                <p class="text-slate-500 text-sm mb-8">គណនីរបស់មន្ត្រី <span id="delete_u_name" class="font-bold text-red-600"></span> នឹងមិនអាចប្រើប្រាស់បានទៀតទេក្នុងប្រព័ន្ធ។</p>
                <div class="flex gap-3">
                    <button type="button" onclick="closeModal('deleteModal')" class="flex-1 py-4 text-slate-400 font-bold hover:bg-slate-50 rounded-2xl transition">បោះបង់</button>
                    <button type="submit" name="confirm_delete" class="flex-1 py-4 bg-red-600 text-white font-bold rounded-2xl shadow-lg hover:bg-red-700 transition">យល់ព្រមលុប</button>
                </div>
            </form>
        </div>
    </div>

    <div class="mt-auto">
        <?php include('../footer/Footer.php'); ?>
    </div>

    <script>
        function openResetModal(id, name) {
            document.getElementById('modal_u_id').value = id;
            document.getElementById('modal_u_name').innerText = name;
            document.getElementById('resetModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function openDeleteModal(id, name) {
            document.getElementById('delete_u_id').value = id;
            document.getElementById('delete_u_name').innerText = name;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('fixed')) {
                closeModal('resetModal');
                closeModal('deleteModal');
            }
        }
    </script>
</body>
</html>