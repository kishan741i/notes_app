<?php
include "auth.php";
requireLogin();
include "db.php";

$id = $_GET['id'] ?? 0;
$category = $conn->query("SELECT * FROM categories WHERE id=$id")->fetch_assoc();

if (!$category) {
    header("Location: admin.php?message=Category not found!");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = trim($_POST['category_name'] ?? '');
    
    if (!empty($category_name)) {
        $stmt = $conn->prepare("UPDATE categories SET name=? WHERE id=?");
        $stmt->bind_param("si", $category_name, $id);
        $stmt->execute();
        header("Location: admin.php?message=Category updated successfully!");
    } else {
        header("Location: admin.php?message=Category name cannot be empty!");
    }
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <title>Edit Category</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <a class="navbar-brand" href="admin.php">← Back to Admin Panel</a>
    </nav>

    <div class="container mt-4">
        <div class="card" style="max-width: 500px; margin: 0 auto;">
            <div class="card-header">
                <h5>Edit Category</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="form-group">
                        <label>Category Name</label>
                        <input type="text" name="category_name" class="form-control" value="<?= htmlspecialchars($category['name']) ?>" required autofocus>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                    <a href="admin.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

