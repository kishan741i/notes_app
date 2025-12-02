<?php
include "auth.php";
requireLogin();
include "db.php";
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-dark">
        <a class="navbar-brand" style="font-size: 1.5rem; font-weight: bold;">
            <i class="fas fa-shield-alt"></i> Admin Dashboard
        </a>
        <div>
            <span class="text-light mr-3"><i class="fa-solid fa-user-tie"></i> &nbsp;<?= htmlspecialchars($_SESSION['admin_username']) ?></span>
            <a href="index.php" class="btn btn-light btn-sm mr-2"><i class="fas fa-home"></i>&nbsp;Home</a>
            <a href="admin_logout.php" class="btn btn-danger btn-sm "><i class="fas fa-sign-out-alt"></i>&nbsp;Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="main-container">
            <!-- Statistics -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="stat-card">
                        <i class="fas fa-sticky-note fa-2x mb-2"></i>
                        <h3><?= $conn->query("SELECT COUNT(*) as count FROM notes")->fetch_assoc()['count'] ?></h3>
                        <p class="mb-0">Total Notes</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card stat-card-2">
                        <i class="fas fa-folder fa-2x mb-2"></i>
                        <h3><?= $conn->query("SELECT COUNT(*) as count FROM categories")->fetch_assoc()['count'] ?></h3>
                        <p class="mb-0">Total Categories</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card stat-card-3">
                        <i class="fas fa-file-upload fa-2x mb-2"></i>
                        <h3><?= $conn->query("SELECT COUNT(*) as count FROM notes WHERE file_path != ''")->fetch_assoc()['count'] ?></h3>
                        <p class="mb-0">Files Uploaded</p>
                    </div>
                </div>
            </div>

        <div class="row">
            <!-- Categories Management -->
            <div class="col-md-6 mb-4">
                <div class="card feature-card">
                    <div class="card-header text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <h5><i class="fas fa-folder"></i> Manage Categories</h5>
                    </div>
                    <div class="card-body">
                        <h6>Add New Category</h6>
                        <form action="admin_category_add.php" method="POST" class="mb-2">
                            <div class="input-group input-group-sm">
                                <input type="text" name="category_name" class="form-control" placeholder="Category name" required>
                                <div class="input-group-append">
                                    <button class="btn btn-success btn-sm" type="submit"><i class="fas fa-plus"></i> Add</button>
                                </div>
                            </div>
                        </form>

                        <h6>Existing Categories</h6>
                        <div style="max-height: 200px; overflow-y: auto;">
                            <table class="table table-striped table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $categories = $conn->query("SELECT * FROM categories ORDER BY id");
                                    while ($cat = $categories->fetch_assoc()):
                                    ?>
                                    <tr>
                                        <td><?= $cat['id'] ?></td>
                                        <td><?= htmlspecialchars($cat['name']) ?></td>
                                        <td>
                                            <a href="admin_category_edit.php?id=<?= $cat['id'] ?>" class="btn btn-xs btn-warning btn-modern"><i class="fas fa-edit"></i></a>
                                            <a href="admin_category_delete.php?id=<?= $cat['id'] ?>" class="btn btn-xs btn-danger btn-modern" onclick="return confirm('Delete this category?')"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Uploaded Files -->
            <div class="col-md-6 mb-4">
                <div class="card feature-card">
                    <div class="card-header text-white" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <h5><i class="fas fa-file-upload"></i> Uploaded Files</h5>
                    </div>
                    <div class="card-body">
                        <a href="admin_files.php" class="btn btn-info btn-block mb-2 btn-modern" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border: none; font-size: 0.85rem;">
                            <i class="fas fa-folder-open"></i> View All Files
                        </a>
                        
                        <h6>Recent Files</h6>
                        <div class="list-group" style="max-height: 200px; overflow-y: auto;">
                            <?php
                            $files = $conn->query("
                                SELECT notes.id, notes.file_path, notes.note_date, notes.note_text 
                                FROM notes 
                                WHERE file_path != '' 
                                ORDER BY note_date DESC 
                                LIMIT 5
                            ");
                            
                            if ($files->num_rows > 0):
                                while ($file = $files->fetch_assoc()):
                            ?>
                            <div class="list-group-item py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <strong class="d-block text-truncate" style="max-width: 200px;"><?= htmlspecialchars($file['file_path']) ?></strong>
                                        <small class="text-muted"><?= $file['note_date'] ?></small>
                                    </div>
                                    <button type="button" class="btn btn-xs btn-primary btn-modern ml-2" onclick="viewFile('uploads/<?= htmlspecialchars($file['file_path']) ?>', '<?= htmlspecialchars($file['file_path']) ?>')">
                                        <i class="fas fa-external-link-alt"></i> View
                                    </button>
                                </div>
                            </div>
                            <?php 
                                endwhile;
                            else:
                            ?>
                            <div class="alert alert-info py-2 mb-0">No files uploaded yet.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>

    <!-- File Viewer Modal -->
    <div class="modal fade" id="fileViewerModal" tabindex="-1" role="dialog" aria-labelledby="fileViewerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="fileViewerModalLabel">View File</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center" style="max-height: 70vh; overflow-y: auto;">
                    <div id="fileViewerContent"></div>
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

        function viewFile(filePath, fileName) {
            // Set modal title
            $('#fileViewerModalLabel').text('View: ' + fileName);
            
            // Get file extension
            const extension = fileName.split('.').pop().toLowerCase();
            const contentDiv = $('#fileViewerContent');
            contentDiv.html('');
            
            // Check file type and display accordingly
            if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(extension)) {
                // Display image
                contentDiv.html('<img src="' + filePath + '" class="img-fluid" style="max-height: 60vh;" alt="' + fileName + '">');
            } else if (extension === 'pdf') {
                // Display PDF
                contentDiv.html('<iframe src="' + filePath + '" style="width: 100%; height: 60vh; border: none;"></iframe>');
            } else {
                // For other file types, show download option
                contentDiv.html('<div class="alert alert-info"><i class="fas fa-file"></i> This file type cannot be previewed. Please download to view.<br><strong>File:</strong> ' + fileName + '</div>');
            }
            
            // Show modal
            $('#fileViewerModal').modal('show');
        }
    </script>
</body>
</html>

