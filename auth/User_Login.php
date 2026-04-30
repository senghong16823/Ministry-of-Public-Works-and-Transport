$include 
<?php
session_start();
// Database Connection
$servername = "localhost"; $dbusername = "root"; $dbpassword = ""; $dbname = "tutorial2";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['submit'])) {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $stmt = $conn->prepare("SELECT * FROM userlogin WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            header("Location: /ASSIGNMENT/User/dashboard.php");
            exit();
        } else {
            $error = "ឈ្មោះអ្នកប្រើប្រាស់ ឬលេខសម្ងាត់មិនត្រឹមត្រូវ!";
        }
    }
} catch(PDOException $e) { $error = "មានបញ្ហាបច្ចេកទេសក្នុងការតភ្ជាប់!"; }
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ចូលប្រើប្រាស់ប្រព័ន្ធ - MPWT Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;700&family=Moul&display=swap');
        
        :root {
            --mpwt-blue: #1b2861;
            --mpwt-light-blue: #2b4ba3;
        }

        body { font-family: 'Kantumruy Pro', sans-serif; }
        .font-muol { font-family: 'Moul', serif; letter-spacing: 1px; }
        
        .bg-login {
            background: linear-gradient(rgba(27, 40, 97, 0.85), rgba(43, 75, 163, 0.7)), 
                        url("../image/background_Web2.jpg") center/cover no-repeat fixed;
            min-height: 100vh;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .input-style {
            transition: all 0.3s ease;
            border: 1.5px solid #e5e7eb;
        }

        .input-style:focus {
            border-color: var(--mpwt-light-blue);
            box-shadow: 0 0 0 4px rgba(43, 75, 163, 0.15);
        }
    </style>
</head>
<body class="bg-login flex items-center justify-center p-6">

    <div class="relative z-10 w-full max-w-[420px] animate-fade-in">
        <div class="glass-card p-10 rounded-[40px] shadow-[0_20px_50px_rgba(0,0,0,0.3)] text-center">
            
            <div class="relative inline-block mb-6">
                <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-cyan-400 rounded-full blur opacity-30"></div>
                <img src="../image/icon.jpg" class="relative w-24 h-24 mx-auto rounded-full border-4 border-white shadow-xl" alt="Logo">
            </div>
            
            <h2 class="font-muol text-xl md:text-2xl text-[#1b2861] mb-2">ចូលប្រើប្រាស់ប្រព័ន្ធ</h2>
            <p class="text-gray-500 text-sm mb-8 font-medium">គ្រប់គ្រងទិន្នន័យស្ថិតិឌីជីថល</p>

            <?php if(!empty($error)){ ?>
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-xl text-sm text-left flex items-center gap-3">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <form method="post" class="space-y-5 text-left">
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase ml-1 mb-2 tracking-wider">ឈ្មោះអ្នកប្រើប្រាស់</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <i class="fas fa-user"></i>
                        </span>
                        <input type="text" name="username" required placeholder="Username"
                               class="input-style w-full pl-11 pr-5 py-4 bg-gray-50/50 rounded-2xl outline-none transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase ml-1 mb-2 tracking-wider">លេខសម្ងាត់</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" id="password" name="password" required placeholder="••••••••"
                               class="input-style w-full pl-11 pr-12 py-4 bg-gray-50/50 rounded-2xl outline-none transition-all">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-blue-600 transition-colors">
                            <i id="eyeIcon" class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" name="submit" 
                        class="w-full bg-[#003399] hover:bg-[#0066cc] text-white py-4 rounded-2xl shadow-lg transition-all transform active:scale-[0.98] mt-4 flex items-center justify-center gap-2">
                    <span>ចូលប្រព័ន្ធ</span>
                    <i class="fas fa-arrow-right text-sm"></i>
                </button>
            </form>

            <div class="mt-10 pt-6 border-t border-gray-100">
                <p class="text-[11px] text-gray-400 uppercase tracking-widest leading-relaxed">
                    © ២០២៦ រក្សាសិទ្ធិដោយ<br>
                    <span class="text-gray-500">ក្រសួងសាធារណការ និងដឹកជញ្ជូន</span>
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
