<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tbl_countries";

try {
    // ប្តូរពី mysqli_connect មកជា PDO វិញ
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    
    // កំណត់ឱ្យវាបង្ហាញ Error ច្បាស់ៗពេលមានបញ្ហា (ជួយស្រួល Debug)
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // ចំណាំ៖ ប្រសិនបើភ្ជាប់ជោគជ័យ វានឹងមិនបង្ហាញអ្វីទាំងអស់ (ដើម្បីសុវត្ថិភាព)
} catch (PDOException $e) {
    // បង្ហាញ Error បើការតភ្ជាប់បរាជ័យ
    die("ការតភ្ជាប់ Database បរាជ័យ: " . $e->getMessage());
}
?>