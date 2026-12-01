<?php
session_start();
include "config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id = $_POST['id'];
    if ($_POST['action'] == "approve") {
        // Approve: the destination becomes visible to everyone
        $pdo->prepare("UPDATE destinations SET status = 'approved' WHERE id = ?")->execute([$id]);
    } elseif ($_POST['action'] == "decline") {
        // Decline: remove the submission
        $pdo->prepare("DELETE FROM destinations WHERE id = ?")->execute([$id]);
    }
}
header("Location: admin.php");
exit;
?>
