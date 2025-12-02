<?php
include "db.php";

$search = trim($_GET['search'] ?? "");

// Get search results if search term exists
$searchResult = null;
$searchResultsArray = [];
if (!empty($search)) {
    $query = "
        SELECT notes.*, categories.name AS category_name
        FROM notes
        JOIN categories ON notes.category_id = categories.id
        WHERE note_text LIKE ? OR tags LIKE ?
        ORDER BY note_date DESC
    ";
    $stmt = $conn->prepare($query);
    $like = "%$search%";
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $searchResult = $stmt->get_result();
    // Store results in array for modal
    while ($row = $searchResult->fetch_assoc()) {
        $searchResultsArray[] = $row;
    }
    // Reset pointer for later use
    $searchResult->data_seek(0);
}

// Get all notes for "Your Notes" section (only when not searching)
$allNotesQuery = "
    SELECT notes.*, categories.name AS category_name
    FROM notes
    JOIN categories ON notes.category_id = categories.id
    ORDER BY note_date DESC
";
$allNotesResult = $conn->query($allNotesQuery);
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <title>My Notes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <a class="navbar-brand">Notes App</a>
    <div>
        <a href="admin_login.php" class="btn btn-primary btn-sm"><i class="fas fa-user-circle"></i></a>
    </div>
</nav>

<div class="container mt-4">

<!-- SEARCH BAR -->
<form class="form-inline mb-3" method="GET">
    <input type="text" name="search" class="form-control mr-2" placeholder="Search notes..." value="<?= htmlspecialchars($search) ?>">
    <button class="btn btn-primary mr-2" type="submit">Search</button>
    <?php if (!empty($search)): ?>
        <a href="index.php" class="btn btn-secondary">Clear</a>
    <?php endif; ?>
</form>

<!-- ADD NOTE FORM -->
<div class="card mb-4">
    <div class="card-header">Add New Note</div>
    <div class="card-body">

        <form action="save.php" method="POST" enctype="multipart/form-data">

            <label>Date:</label>
            <input type="date" name="note_date" class="form-control mb-2" required value="<?= date('Y-m-d') ?>">

            <label>Category:</label>
            <select name="category_id" class="form-control mb-2" required>
                <?php
                $cats = $conn->query("SELECT * FROM categories");
                while($c = $cats->fetch_assoc()) {
                    echo "<option value='{$c['id']}'>{$c['name']}</option>";
                }
                ?>
            </select>

            <label>Note:</label>
            <textarea name="note_text" class="form-control mb-2" required></textarea>

            <label>Tags (comma separated):</label>
            <input type="text" name="tags" class="form-control mb-2">

            <label>Attach File (image/PDF):</label>
            <input type="file" name="file" class="form-control mb-3">

            <button class="btn btn-success">Save Note</button>

        </form>
    </div>
</div>

<!-- NOTES LIST -->
<?php if (empty($search)): ?>
    <h3>Your Notes</h3>
    <?php 
    if ($allNotesResult && $allNotesResult->num_rows > 0): 
        while ($row = $allNotesResult->fetch_assoc()): 
    ?>
        <div class="card mb-3">
            <div class="card-body">
                <h5><?= $row['note_date'] ?> - <?= $row['category_name'] ?></h5>
                <p><?= nl2br($row['note_text']) ?></p>
                <small>Tags: <?= $row['tags'] ?></small><br>
                <?php if (!empty($row['file_path'])): ?>
                    <a href="uploads/<?= $row['file_path'] ?>" target="_blank">📎 View File</a><br>
                <?php endif; ?>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this note?')">Delete</a>
            </div>
        </div>
    <?php 
        endwhile; 
    else: 
    ?>
        <div class="alert alert-info">
            No notes found. Create your first note above!
        </div>
    <?php endif; ?>
<?php endif; ?>

</div>

<!-- Search Results Modal -->
<div class="modal fade" id="searchResultsModal" tabindex="-1" role="dialog" aria-labelledby="searchResultsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="searchResultsModalLabel">
                    Search Results for "<?= !empty($search) ? htmlspecialchars($search) : '' ?>"
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                <?php if (!empty($search) && !empty($searchResultsArray)): ?>
                    <?php foreach ($searchResultsArray as $row): ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5><?= $row['note_date'] ?> - <?= $row['category_name'] ?></h5>
                                <p><?= nl2br(htmlspecialchars($row['note_text'])) ?></p>
                                <small>Tags: <?= htmlspecialchars($row['tags']) ?></small><br>
                                <?php if (!empty($row['file_path'])): ?>
                                    <a href="uploads/<?= htmlspecialchars($row['file_path']) ?>" target="_blank">📎 View File</a><br>
                                <?php endif; ?>
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this note?')">Delete</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php elseif (!empty($search)): ?>
                    <div class="alert alert-info">
                        No notes found matching "<?= htmlspecialchars($search) ?>"
                    </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
<?php if (isset($_GET['message'])): ?>
    alert("<?= htmlspecialchars($_GET['message'], ENT_QUOTES) ?>");
<?php endif; ?>

// Auto-open search results modal if search was performed
<?php if (!empty($search)): ?>
    $(document).ready(function() {
        $('#searchResultsModal').modal('show');
    });
<?php endif; ?>
</script>

</body>
</html>