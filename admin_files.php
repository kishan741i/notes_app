<?php
include "auth.php";
requireLogin();
include "db.php";
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <title>Uploaded Files - Admin Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <a class="navbar-brand" href="admin.php"><i class="fas fa-arrow-left"></i> Back to Admin Panel</a>
        <a href="admin_logout.php" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>

    <div class="container mt-4">
        <h3><i class="fas fa-file-upload"></i> All Uploaded Files</h3>

        <div class="card">
            <div class="card-body">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>File Name</th>
                            <th>Note Date</th>
                            <th>Note Preview</th>
                            <th>File Size</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $files = $conn->query("
                            SELECT notes.id, notes.file_path, notes.note_date, notes.note_text 
                            FROM notes 
                            WHERE file_path != '' 
                            ORDER BY note_date DESC
                        ");
                        
                        if ($files->num_rows > 0):
                            while ($file = $files->fetch_assoc()):
                                $file_path = "uploads/" . $file['file_path'];
                                $file_size = file_exists($file_path) ? filesize($file_path) : 0;
                                $file_size_formatted = $file_size > 0 ? number_format($file_size / 1024, 2) . " KB" : "N/A";
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($file['file_path']) ?></strong></td>
                            <td><?= $file['note_date'] ?></td>
                            <td>
                                <small><?= htmlspecialchars(substr($file['note_text'], 0, 50)) ?><?= strlen($file['note_text']) > 50 ? '...' : '' ?></small>
                            </td>
                            <td><?= $file_size_formatted ?></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary" onclick="viewFile('<?= htmlspecialchars($file_path) ?>', '<?= htmlspecialchars($file['file_path']) ?>')">
                                    <i class="fas fa-external-link-alt"></i> View
                                </button>
                                <a href="<?= htmlspecialchars($file_path) ?>" download class="btn btn-sm btn-success">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="5" class="text-center">
                                <div class="alert alert-info">No files uploaded yet.</div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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

