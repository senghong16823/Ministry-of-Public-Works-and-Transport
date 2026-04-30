<?php
session_start();
// ១. ហៅឯកសារភ្ជាប់ Database (ពិនិត្យ Path ឱ្យត្រឹមត្រូវ)
require_once __DIR__ . '/../User/db.php'; 

$error = ""; 

if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    try {
        // ២. ទាញទិន្នន័យអ្នកប្រើប្រាស់
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // ៣. ផ្ទៀងផ្ទាត់ Password
        if ($user && password_verify($password, $user['password'])) {
            
            // ៤. ឆែកមើលស្ថានភាពគណនី (ត្រូវតែ status = 1)
            if ((int)$user['status'] !== 1) {
                $error = "❌ គណនីរបស់អ្នកមិនទាន់ត្រូវបានអនុម័តដោយ Admin នៅឡើយទេ!";
            } else {
                // ៥. បង្កើត Session និង Redirect
                session_regenerate_id(true);
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['role']      = strtolower(trim($user['role']));

                if ($_SESSION['role'] === 'admin') {
                    header("Location: ../User/dashboard.php");
                } else {
                    header("Location: ../User/dashboard_user.php");
                }
                exit();
            }
        } else {
            $error = "❌ ឈ្មោះអ្នកប្រើប្រាស់ ឬលេខសម្ងាត់មិនត្រឹមត្រូវ!";
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ចូលប្រើប្រាស់ប្រព័ន្ធ - MPWT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;700&family=Moul&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kantumruy Pro', sans-serif; }
        .font-muol { font-family: 'Moul', serif; }
        .bg-login {
            background: linear-gradient(rgba(27, 40, 97, 0.75), rgba(27, 40, 97, 0.75)), 
                        url("../image/background_Web2.jpg") center/cover no-repeat;
            min-height: 100vh;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .input-style:focus {
            border-color: #1b2861;
            box-shadow: 0 0 0 4px rgba(27, 40, 97, 0.1);
            background: white;
        }
    </style>
</head>
<body class="bg-login flex items-center justify-center p-6">

    <div class="relative z-10 w-full max-w-[420px]">
        <div class="glass-card p-10 rounded-[40px] shadow-[0_20px_50px_rgba(0,0,0,0.3)] text-center">
            
            <div class="relative inline-block mb-6">
                <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-cyan-400 rounded-full blur opacity-30"></div>
                <img src="../image/icon.jpg" class="relative w-24 h-24 mx-auto rounded-full border-4 border-white shadow-xl object-cover" alt="Logo">
            </div>
            
            <h2 class="font-muol text-xl md:text-2xl text-[#1b2861] mb-2">ចូលប្រើប្រាស់ប្រព័ន្ធ</h2>
            <p class="text-gray-500 text-sm mb-8 font-medium">គ្រប់គ្រងទិន្នន័យស្ថិតិឌីជីថល</p>

            <?php if(!empty($error)){ ?>
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-xl text-xs text-left flex items-center gap-3 animate-pulse">
                    <i class="fas fa-exclamation-circle text-lg"></i>
                    <span><?php echo $error; ?></span>
                </div>
            <?php } ?>

            <form method="post" class="space-y-5 text-left">
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase ml-1 mb-2 tracking-wider">ឈ្មោះអ្នកប្រើប្រាស់</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <i class="fas fa-user"></i>
                        </span>
                        <input type="text" name="username" required placeholder="បញ្ចូលឈ្មោះអ្នកប្រើប្រាស់"
                               class="input-style w-full pl-11 pr-5 py-4 bg-gray-50/50 border border-gray-200 rounded-2xl outline-none transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase ml-1 mb-2 tracking-wider">លេខសម្ងាត់</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" id="password" name="password" required placeholder="••••••••"
                               class="input-style w-full pl-11 pr-12 py-4 bg-gray-50/50 border border-gray-200 rounded-2xl outline-none transition-all">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-blue-600 transition-colors">
                            <i id="eyeIcon" class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" name="submit" 
                         class="w-full bg-[#1b2861] hover:bg-[#2b4ba3] text-white py-4 rounded-2xl shadow-lg transition-all transform active:scale-[0.98] mt-4 flex items-center justify-center gap-2 font-bold">
                    <span>ចូលប្រព័ន្ធ</span>
                    <i class="fas fa-arrow-right text-sm"></i>
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-gray-100">
                <p class="text-sm text-gray-600">
                    មិនទាន់មានគណនីមែនទេ? 
                    <a href="register_user.php" class="text-blue-700 font-bold hover:underline ml-1">បង្កើតគណនីថ្មី</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>