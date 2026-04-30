<?php
session_start();
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "tutorial2";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['submit'])) {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        // Check if username already exists
        $stmt = $conn->prepare("SELECT * FROM userlogin WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existingUser) {
            $error = "គោត្តនាមនេះមានរួចហើយ។ សូមជ្រើសរើសគោត្តនាមផ្សេង។";
        } else {
            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user
            $stmt = $conn->prepare("INSERT INTO userlogin (username, password) VALUES (:username, :password)");
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->execute();

            $_SESSION['username'] = $username;
            header("Location: index2.php");
            exit();
        }
    }

} catch(PDOException $e) {
    $error = "Connection failed: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<title>Register</title>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
<div class="w-full max-w-md bg-white p-8 rounded shadow">
    <h1 class="text-center text-2xl font-bold text-blue-800 mb-6">ចុះឈ្មោះប្រើប្រាស់</h1>

    <?php if(!empty($error)) { ?>
        <div class="bg-red-200 text-red-800 p-2 mb-4 rounded">
            <?php echo $error; ?>
        </div>
    <?php } ?>

    <form action="" method="post">
        <div class="mb-4">
            <label for="username" class="block mb-1">គោត្តនាម-នាមខ្លួន</label>
            <input type="text" name="username" id="username" required class="w-full border px-3 py-2 rounded">
        </div>

        <div class="mb-4">
            <label for="password" class="block mb-1">លេខសម្ងាត់</label>
            <input type="password" name="password" id="password" required class="w-full border px-3 py-2 rounded">
        </div>

        <div class="mb-4">
            <input type="submit" name="submit" value="Register" class="w-full bg-blue-700 text-white py-2 rounded hover:bg-blue-800 cursor-pointer">
        </div>

        <div class="text-center">
            មានគណនីរួចហើយ? <a href="login.php" class="text-blue-700 hover:underline">ចូលប្រើប្រាស់</a>
        </div>
    </form>
</div>
</body>
</html>