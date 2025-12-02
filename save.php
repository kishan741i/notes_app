<?php
include "db.php";

$note_date = $_POST['note_date'];
$category_id = $_POST['category_id'];
$note_text = $_POST['note_text'];
$tags = $_POST['tags'];

$filename = "";
if (!empty($_FILES['file']['name'])) {
    $filename = time() . "_" . $_FILES['file']['name'];
    move_uploaded_file($_FILES['file']['tmp_name'], "uploads/" . $filename);
}

$stmt = $conn->prepare("
    INSERT INTO notes (note_date, category_id, note_text, tags, file_path)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("sisss", $note_date, $category_id, $note_text, $tags, $filename);
$stmt->execute();

header("Location: index.php?message=Note saved successfully!");