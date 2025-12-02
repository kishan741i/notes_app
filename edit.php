<?php
include "db.php";
$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM notes WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$note = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Note</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h3>Edit Note</h3>

<form action="update.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $note['id'] ?>">

<label>Date:</label>
<input type="date" name="note_date" class="form-control mb-2" value="<?= $note['note_date'] ?>">

<label>Category:</label>
<select name="category_id" class="form-control mb-2">
<?php
$cats = $conn->query("SELECT * FROM categories");
while ($c = $cats->fetch_assoc()) {
    $sel = ($c['id'] == $note['category_id']) ? "selected" : "";
    echo "<option value='{$c['id']}' $sel>{$c['name']}</option>";
}
?>
</select>

<label>Note:</label>
<textarea name="note_text" class="form-control mb-2"><?= $note['note_text'] ?></textarea>

<label>Tags:</label>
<input type="text" name="tags" class="form-control mb-2" value="<?= $note['tags'] ?>">

<label>Replace File (optional):</label>
<input type="file" name="file" class="form-control mb-2">

<button class="btn btn-primary">Update</button>

</form>

</body>
</html>