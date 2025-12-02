<?php
include "auth.php";
requireLogin();
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = trim($_POST['category_name'] ?? '');
    
    if (!empty($category_name)) {
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $category_name);
        $stmt->execute();
        header("Location: admin.php?message=Category added successfully!");
    } else {
        header("Location: admin.php?message=Category name cannot be empty!");
    }
    exit();
}

header("Location: admin.php");
exit();

