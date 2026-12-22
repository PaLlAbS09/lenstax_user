<?php
    ob_start();
    session_start();
    include 'base/databaseConnection.php';

    // --- Configuration ---
    // Path to the folder containing the photos. 
    // Based on input: "purifylooks.com/public_html/crm/cashReceivedReceiptFile"
    // We assume this script is running inside the 'crm' folder.
    $targetFolder = __DIR__ . '/cashPaymentReceiptFile'; 
    // ---------------------

    $message = "";
    $filesFound = [];
    $showDeleteButton = false;

    // Handle Form Submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $startDate = $_POST['start_date'] ?? '';
        $endDate   = $_POST['end_date'] ?? '';
        $action    = $_POST['action'] ?? '';

        if (!empty($startDate) && !empty($endDate)) {
            if (is_dir($targetFolder)) {
                $startTs = strtotime($startDate . " 00:00:00");
                $endTs   = strtotime($endDate . " 23:59:59");

                // Scan directory
                $files = scandir($targetFolder);
                foreach ($files as $file) {
                    if ($file === '.' || $file === '..') continue;

                    $filePath = $targetFolder . '/' . $file;
                    if (is_file($filePath)) {
                        $fileTime = filemtime($filePath);
                        if ($fileTime >= $startTs && $fileTime <= $endTs) {
                            $filesFound[] = [
                                'name' => $file,
                                'path' => $filePath,
                                'time' => $fileTime,
                                'size' => filesize($filePath)
                            ];
                        }
                    }
                }

                if ($action === 'preview') {
                    $count = count($filesFound);
                    $message = "<div class='alert alert-info'>Found <strong>$count</strong> files in the selected range. Review them below before deleting.</div>";
                    $showDeleteButton = $count > 0;
                } elseif ($action === 'delete') {
                    $deletedCount = 0;
                    foreach ($filesFound as $f) {
                        if (unlink($f['path'])) {
                            $deletedCount++;
                        }
                    }
                    $message = "<div class='alert alert-success'>Successfully deleted <strong>$deletedCount</strong> files.</div>";
                    $filesFound = []; // Clear list after deletion
                }
            } else {
                $message = "<div class='alert alert-danger'>Target directory does not exist: $targetFolder</div>";
            }
        } else {
            $message = "<div class='alert alert-warning'>Please select both start and end dates.</div>";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Photos - CRM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container" style="max-width: 900px;">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Delete Receipt Files by Date Range</h5>
            </div>
            <div class="card-body">
                <?= $message ?>
                <form method="POST" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($_POST['start_date'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($_POST['end_date'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" name="action" value="preview" class="btn btn-secondary w-100">Preview Files</button>
                    </div>
                    
                    <?php if ($showDeleteButton): ?>
                    <div class="col-12 mt-3">
                        <div class="alert alert-warning border-warning">
                            <strong>Warning:</strong> You are about to delete <?= count($filesFound) ?> files. This action cannot be undone.
                        </div>
                        <button type="submit" name="action" value="delete" class="btn btn-danger w-100" onclick="return confirm('Are you sure you want to PERMANENTLY delete these files?');">
                            Confirm Delete Files
                        </button>
                    </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <?php if (!empty($filesFound) && $action === 'preview'): ?>
        <div class="card mt-4 shadow-sm">
            <div class="card-header">
                Files to be Deleted (<?= count($filesFound) ?>)
            </div>
            <div class="card-body p-0" style="max-height: 500px; overflow-y: auto;">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th>Filename</th>
                            <th>Modified Date</th>
                            <th>Size</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($filesFound as $file): ?>
                        <tr>
                            <td><?= htmlspecialchars($file['name']) ?></td>
                            <td><?= date('Y-m-d H:i:s', $file['time']) ?></td>
                            <td><?= round($file['size'] / 1024, 2) ?> KB</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
