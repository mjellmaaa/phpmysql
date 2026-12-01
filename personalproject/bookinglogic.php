<?php
session_start();
include "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: booking.php");
    exit;
}

$user_id   = $_SESSION["user_id"] ?? null;
$stay_id   = isset($_POST["stay_id"]) ? (int) $_POST["stay_id"] : 0;
$check_in  = trim($_POST["check_in"] ?? "");
$check_out = trim($_POST["check_out"] ?? "");
$guests    = isset($_POST["guests"]) ? (int) $_POST["guests"] : 1;

if ($stay_id <= 0 || $check_in === "" || $check_out === "" || $guests < 1) {
    $_SESSION["booking_error"] = "Please fill in all booking fields.";
    header("Location: booking.php");
    exit;
}

if ($check_out <= $check_in) {
    $_SESSION["booking_error"] = "Check-out date must be after check-in date.";
    header("Location: booking.php");
    exit;
}

try {
    // Make sure the stay exists
    $checkStay = $pdo->prepare("SELECT id FROM stays WHERE id = ?");
    $checkStay->execute([$stay_id]);
    if (!$checkStay->fetch()) {
        $_SESSION["booking_error"] = "That stay does not exist.";
        header("Location: booking.php");
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO bookings (user_id, stay_id, check_in, check_out, guests)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$user_id, $stay_id, $check_in, $check_out, $guests]);

    $_SESSION["booking_success"] = "Your booking has been saved!";
} catch (PDOException $e) {
    $_SESSION["booking_error"] = "Could not save booking: " . $e->getMessage();
}

header("Location: booking.php");
exit;