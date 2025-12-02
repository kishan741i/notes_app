<?php
include "db.php";

$id = $_POST['id'];
$note_date = $_POST['note_date'];
$category_id = $_POST['category_id'];
$note_text = $_POST['note_text'];
$tags = $_POST['tags'];

// Get old file path before updating
$stmt = $conn->prepare("SELECT file_path FROM notes WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$oldNote = $stmt->get_result()->fetch_assoc();
$oldFilePath = $oldNote['file_path'] ?? '';

$filename = "";

if (!empty($_FILES['file']['name'])) {
    // Delete old file if it exists
    if (!empty($oldFilePath) && file_exists("uploads/" . $oldFilePath)) {
        unlink("uploads/" . $oldFilePath);
    }
    
    // Upload new file
    $filename = time() . "_" . $_FILES['file']['name'];
    move_uploaded_file($_FILES['file']['tmp_name'], "uploads/" . $filename);

    $stmt = $conn->prepare("
        UPDATE notes SET note_date=?, category_id=?, note_text=?, tags=?, file_path=? WHERE id=?
    ");
    $stmt->bind_param("sisssi", $note_date, $category_id, $note_text, $tags, $filename, $id);
} else {
    $stmt = $conn->prepare("
        UPDATE notes SET note_date=?, category_id=?, note_text=?, tags=? WHERE id=?
    ");
    $stmt->bind_param("sissi", $note_date, $category_id, $note_text, $tags, $id);
}

$stmt->execute();
header("Location: index.php?message=Note updated successfully!");