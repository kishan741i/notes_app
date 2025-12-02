<?php
include "auth.php";
requireLogin();
include "db.php";

$id = $_GET['id'] ?? 0;

// Check if category is being used by any notes
$check = $conn->query("SELECT COUNT(*) as count FROM notes WHERE category_id=$id")->fetch_assoc();

if ($check['count'] > 0) {
    header("Location: admin.php?message=Cannot delete category! It is being used by " . $check['count'] . " note(s).");
    exit();
}

$stmt = $conn->prepare("DELETE FROM categories WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin.php?message=Category deleted successfully!");
exit();

