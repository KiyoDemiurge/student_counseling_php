<?php
session_start();
include "db.php";

// Only allow counselors/admins
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] != 'counselor' && $_SESSION['user']['role'] != 'admin')) {
    header("Location: login.php");
    exit();
}

// Get record ID
if (!isset($_GET['id'])) {
    header("Location: list_counseling.php");
    exit();
}

$id = intval($_GET['id']);

// Delete record
$stmt = $conn->prepare("DELETE FROM counseling_records WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

// Redirect back to the list page
header("Location: list_counseling.php");
exit();
?>
