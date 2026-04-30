<?php
include('../User/db.php'); 

$message = "";

if (isset($_POST['register'])) {
    $full_name = $_POST['full_name'];
    $username  = $_POST['username'];
    $email     = $_POST['email'];
    $phone     = $_POST['phone'];
    $province  = $_POST['province_id'];
    $pass      = $_POST['password'];
    $conf_pass = $_POST['confirm_password'];

    if ($pass !== $conf_pass) {
        $message = "<div class='bg-red-100 text-red-700 p-3 rounded-lg mb-4 text-sm'>❌ លេខសម្ងាត់មិនត្រូវគ្នាទេ!</div>";
    } else {
        try {
            // ១. ពិនិត្យឈ្មោះអ្នកប្រើប្រាស់
            $check = $conn->prepare("SELECT id FROM users WHERE username = :un");
            $check->execute([':un' => $username]);

            if ($check->rowCount() > 0) {
                $message = "<div class='bg-orange-100 text-orange-700 p-3 rounded-lg mb-4 text-sm'>⚠️ ឈ្មោះអ្នកប្រើប្រាស់នេះមានគេប្រើរួចហើយ!</div>";
            } else {
                
                // ២. រៀបចំ Upload រូបភាព
                $profile_image = "default.png"; // រូបភាព default

                if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
                    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                    $filename = $_FILES['profile_image']['name'];
                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

                    if (in_array($ext, $allowed)) {
                        // បង្កើតឈ្មោះថ្មីការពារជាន់គ្នា
                        $new_name = "img_" . time() . "_" . uniqid() . "." . $ext;
                        $upload_dir = '../uploads/profiles/';
                        
                        // បង្កើត folder បើមិនទាន់មាន
                        if (!is_dir($upload_dir)) {
                            mkdir($upload_dir, 0777, true);
                        }

                        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $upload_dir . $new_name)) {
                            $profile_image = $new_name;
                        }
                    } else {
                        echo "<script>alert('ប្រភេទរូបភាពមិនត្រឹមត្រូវ! អនុញ្ញាតតែ JPG, PNG, WEBP');</script>";
                    }
                }

                $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

                // ៣. បញ្ចូលទៅក្នុង table users (បន្ថែម field profile_image)
                $sql = "INSERT INTO users (full_name, username, password, role, email, phone, province_id, profile_image, status) 
                        VALUES (:fname, :uname, :pass, 'user', :email, :phone, :pid, :img, 0)";
                
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    ':fname' => $full_name,
                    ':uname' => $username,
                    ':pass'  => $hashed_password,
                    ':email' => $email,
                    ':phone' => $phone,
                    ':pid'   => $province,
                    ':img'   => $profile_image
                ]);

                $message = "<div class='bg-green-100 text-green-700 p-3 rounded-lg mb-4 text-sm'>✅ ចុះឈ្មោះជោគជ័យ! សូមរង់ចាំ Admin អនុម័ត។</div>";
            }
        } catch (PDOException $e) {
            $message = "<div class='bg-red-100 text-red-700 p-3 rounded-lg mb-4 text-sm'>❌ Error: " . $e->getMessage() . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>ចុះឈ្មោះអ្នកប្រើប្រាស់ - MPWT Stats</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Khmer+OS+Muol+Light&family=Khmer+OS+Siemreap&display=swap');
        body { font-family: 'Khmer OS Siemreap', sans-serif; }
        .font-muol { font-family: 'Khmer OS Muol Light', serif; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-6">

<div class="max-w-4xl w-full bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row">

    <div class="md:w-1/3 bg-blue-900 p-10 text-white flex flex-col justify-center items-center text-center">
        <img src="../image/icon.jpg" class="w-24 mb-6 shadow-lg rounded-full bg-white p-2 object-cover">
        <h2 class="font-muol text-lg mb-4">ប្រព័ន្ធគ្រប់គ្រងស្ថិតិ</h2>
        <p class="text-blue-200 text-sm leading-relaxed">សូមចុះឈ្មោះដើម្បីគ្រប់គ្រងទិន្នន័យយានយន្តលើសទម្ងន់តាមបណ្តាមន្ទីរខេត្តក្រុងនីមួយៗ។</p>
    </div>

    <div class="md:w-2/3 p-10">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
            <span class="w-8 h-1 bg-blue-900 rounded-full"></span>
            បង្កើតគណនីថ្មី
        </h2>

        <?= $message ?>

        <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase tracking-wider">ឈ្មោះពេញ</label>
                <input type="text" name="full_name" required placeholder="ឈ្មោះពេញ"
                       class="w-full p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase tracking-wider">ឈ្មោះអ្នកប្រើប្រាស់</label>
                <input type="text" name="username" required placeholder="username"
                       class="w-full p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase tracking-wider">មន្ទីរសាធារណការខេត្ត</label>
                <select name="province_id" required class="w-full p-3 border border-gray-200 rounded-xl outline-none bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                    <option value="">-- រើសខេត្ត --</option>
                    <?php
                    $p_stmt = $conn->query("SELECT id, province_name_kh FROM provinces ORDER BY province_name_kh ASC");
                    while($p = $p_stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<option value='{$p['id']}'>{$p['province_name_kh']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase tracking-wider">អ៊ីម៉ែល</label>
                <input type="email" name="email" placeholder="example@gmail.com"
                       class="w-full p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase tracking-wider">លេខទូរស័ព្ទ</label>
                <input type="text" name="phone" placeholder="093 757 079"
                       class="w-full p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase tracking-wider">រូបថតមន្ត្រី (Profile Photo)</label>
                <input type="file" name="profile_image" accept="image/*"
                       class="w-full p-2 border border-gray-200 rounded-xl outline-none focus:border-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
            </div>

            <div class="relative">
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase tracking-wider">លេខសម្ងាត់</label>
                <input id="password" type="password" name="password" required placeholder="********"
                       class="w-full p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition pr-10">
                <i onclick="togglePass('password','eye1')" id="eye1" class="fas fa-eye absolute right-3 top-10 cursor-pointer text-gray-500"></i>
            </div>

            <div class="relative">
                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase tracking-wider">បញ្ជាក់លេខសម្ងាត់</label>
                <input id="confirm_password" type="password" name="confirm_password" required placeholder="********"
                       class="w-full p-3 border border-gray-200 rounded-xl outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition pr-10">
                <i onclick="togglePass('confirm_password','eye2')" id="eye2" class="fas fa-eye absolute right-3 top-10 cursor-pointer text-gray-500"></i>
            </div>

            <div class="md:col-span-2 mt-6">
                <button type="submit" name="register"
                        class="w-full bg-blue-900 text-white font-bold py-4 rounded-xl hover:bg-blue-800 shadow-lg hover:shadow-blue-200 transition-all duration-300">
                    ចុះឈ្មោះឥឡូវនេះ
                </button>
            </div>

        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            មានគណនីរួចហើយមែនទេ? <a href="../auth/Login.php" class="text-blue-700 font-bold hover:underline">ចូលប្រើប្រាស់</a>
        </p>
    </div>
</div>

<script>
function togglePass(inputId, iconId) {
    const passwordInput = document.getElementById(inputId);
    const eyeIcon = document.getElementById(iconId);
    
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