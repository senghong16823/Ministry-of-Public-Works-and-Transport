<?php

// កូដ SQL គំរូសម្រាប់ Update status ពេល Admin ចុច Approve
if (isset($_GET['approve_id'])) {
    $id = $_GET['approve_id'];
    $conn->query("UPDATE users SET status = 1 WHERE id = $id");
    header("Location: pending_users.php?msg=success");
}
?>