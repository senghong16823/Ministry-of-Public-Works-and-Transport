<?php
session_start();
// ប្រព័ន្ធគ្រប់គ្រងភាសា
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = (isset($_SESSION['lang']) && $_SESSION['lang'] == 'en') ? 'en' : 'kh';

// ទិន្នន័យអក្សរតាមភាសា
$content = [
    'kh' => [
        'title' => "ក្រសួងសាធារណការ និង ដឹកជញ្ជូន",
        'system' => "ប្រព័ន្ធចុះបញ្ជីទិន្នន័យស្ថិតិឌីជីថល",
        'desc' => "ច្រកចេញចូលតែមួយសម្រាប់ផ្ដល់សេវាសាធារណៈតាមបែបឌីជីថល របស់ក្រសួងសាធារណការ និងដឹកជញ្ជូន",
        'login' => "ចូលទៅកាន់ប្រព័ន្ធ",
        'lang_name' => "ភាសាខ្មែរ"
    ],
    'en' => [
        'title' => "MINISTRY OF PUBLIC WORKS AND TRANSPORT",
        'system' => "Digital Statistical Data Registration System",
        'desc' => "The single window for digital public services of the Ministry of Public Works and Transport",
        'login' => "Login to System",
        'lang_name' => "English"
    ]
];

$cur = $content[$lang];
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $cur['title']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;700&family=Moul&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #1b2861; --accent: #1cc6a4; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Kantumruy Pro', sans-serif; }
        
        body { background: #f0f2f5; overflow-x: hidden; }

        .navbar {
            display: flex; justify-content: space-between; align-items: center;
            padding: 15px 5%; background: rgba(27, 40, 97, 0.95);
            backdrop-filter: blur(10px); color: white; position: fixed; width: 100%; z-index: 1000;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        .logo-section { display: flex; align-items: center; gap: 15px; }
        .logo img { width: 50px; height: 50px; border-radius: 50%; border: 2px solid white; }
        .title-kh { font-family: 'Moul', serif; font-size: 14px; display: block; }
        .title-en { font-size: 10px; color: #b3c2ff; }

        .hero-section {
            height: 100vh;
            background: linear-gradient(rgba(27, 40, 97, 0.75), rgba(27, 40, 97, 0.75)), 
                        url("../image/background_Web2.jpg") center/cover no-repeat;
            display: flex; align-items: center; padding: 0 8%;
        }

        .hero-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            padding: 50px; border-radius: 30px; border: 1px solid rgba(255, 255, 255, 0.2);
            max-width: 700px; color: white;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            animation: fadeIn 1s ease-out;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        

        .hero-card h1 { font-family: 'Kantumruy Pro', serif; font-size: 45px; margin-bottom: 20px; line-height: 1.6; }
        .hero-card p { font-size: 18px; margin-bottom: 35px; opacity: 0.9; line-height: 1.8; }

        .btn-main {
            background: linear-gradient(45deg, var(--accent), #16a085);
            color: white; 
            padding: 15px 40px; 
            border-radius: 50px;
            text-decoration: none;  
            display: inline-block;
            font-weight: bold;
            transition: 0.3s; 
            box-shadow: 0 10px 20px rgba(28, 198, 164, 0.3);
        }
        .btn-main:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(28, 198, 164, 0.5); }

        .lang-switch img { width: 30px; height: 20px; border-radius: 3px; cursor: pointer; transition: 0.3s; }
        .lang-switch img:hover { transform: scale(1.2); }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo-section">
            <div class="logo"><img src="../image/icon.jpg" alt="Logo"></div>
            <div>
                <span class="title-kh">ក្រសួងសាធារណការ និង ដឹកជញ្ជូន</span>
                <span class="title-en">MINISTRY OF PUBLIC WORKS AND TRANSPORT</span>
            </div>
        </div>
        <div style="display: flex; gap: 20px; align-items: center;">
            <div class="lang-switch" style="display: flex; gap: 10px;">
                <a href="?lang=kh"><img src="../image/Flag_of_Cambodia.svg.png" alt="KH"></a>
                <a href="?lang=en"><img src="../image/Flag_of_the_United_Kingdom_(1-2).svg.png" alt="EN"></a>
            </div>
            <a href="../auth/Login.php" class="btn-main" style="padding: 8px 25px; font-size: 14px;"><?php echo $cur['login']; ?></a>
        </div>
    </nav>

    <main class="hero-section">
        <div class="hero-card">
            <h1><?php echo $cur['system']; ?></h1>
            <p><?php echo $cur['desc']; ?></p>
            <a href="../auth/Login.php" class="btn-main"><?php echo $cur['login']; ?></a>
        </div>
    </main>

</body>
</html>