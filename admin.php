<?php
require_once 'config.php';
require_once 'generate_cover.php';
requireAdmin();

$message = '';
$error = '';

// Handle PDF upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload'])) {
    $title = trim($_POST['title']);
    $file = $_FILES['pdf_file'];
    $coverFile = $_FILES['cover_image'];
    
    if (empty($title)) {
        $error = 'تکایە ناونیشانێک بنووسە';
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'هەڵەیەک لە upload کردنی فایل ڕوویدا';
    } elseif (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'pdf') {
        $error = 'تەنها فایلی PDF قبووڵە';
    } else {
        $filename = uniqid() . '_' . basename($file['name']);
        $filepath = UPLOAD_DIR . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            // Handle cover image
            $coverFilename = uniqid() . '_cover.jpg';
            $coverPath = COVER_DIR . $coverFilename;
            
            // Check if user uploaded a custom cover
            if ($coverFile['error'] === UPLOAD_ERR_OK) {
                $coverExt = strtolower(pathinfo($coverFile['name'], PATHINFO_EXTENSION));
                $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                
                if (in_array($coverExt, $allowedExts)) {
                    // Use uploaded cover image
                    move_uploaded_file($coverFile['tmp_name'], $coverPath);
                } else {
                    // Invalid image format, use placeholder
                    CoverGenerator::generate($filepath, $coverPath);
                }
            } else {
                // No cover uploaded, try to generate from PDF or use placeholder
                CoverGenerator::generate($filepath, $coverPath);
            }
            
            $fileSize = filesize($filepath);
            
            $stmt = $conn->prepare("INSERT INTO pdfs (title, filename, cover_image, file_size, uploaded_by) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssii", $title, $filepath, $coverPath, $fileSize, $_SESSION['user_id']);
            
            if ($stmt->execute()) {
                $message = 'PDF بەسەرکەوتوویی زیادکرا';
            } else {
                $error = 'هەڵەیەک لە خەزنکردن ڕوویدا';
            }
            $stmt->close();
        } else {
            $error = 'هەڵەیەک لە گواستنەوەی فایل ڕوویدا';
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    $stmt = $conn->prepare("SELECT filename, cover_image FROM pdfs WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($pdf = $result->fetch_assoc()) {
        // Delete files
        if (file_exists($pdf['filename'])) {
            @unlink($pdf['filename']);
        }
        if (file_exists($pdf['cover_image'])) {
            @unlink($pdf['cover_image']);
        }
        
        // Delete from database
        $stmt = $conn->prepare("DELETE FROM pdfs WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $message = 'PDF سڕایەوە';
        } else {
            $error = 'هەڵەیەک لە سڕینەوە ڕوویدا';
        }
    }
    $stmt->close();
}

// Get all PDFs
$query = "SELECT p.*, u.fullname as uploader FROM pdfs p 
          LEFT JOIN users u ON p.uploaded_by = u.id 
          ORDER BY p.upload_date DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بەڕێوەبردنی PDF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .upload-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .table-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .pdf-thumbnail {
            width: 60px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-dark navbar-expand-lg mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-file-pdf-fill"></i> سیستەمی PDF
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-house"></i> سەرەکی
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="admin.php">
                            <i class="bi bi-gear"></i> بەڕێوەبردنی PDF
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="users.php">
                            <i class="bi bi-people"></i> بەڕێوەبردنی بەکارهێنەران
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['fullname']; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text"><strong>بەڕێوەبەر</strong></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> دەرچوون</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Upload Form -->
        <div class="card upload-card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-cloud-upload"></i> زیادکردنی PDF نوێ</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ناونیشان *</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">فایلی PDF *</label>
                            <input type="file" name="pdf_file" class="form-control" accept=".pdf" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">کەڤەری PDF (ئارەزوومەندانە)</label>
                            <input type="file" name="cover_image" class="form-control" accept="image/*">
                            <small class="text-muted">ئەگەر کەڤەر دانەنێیت، ئۆتۆماتیک دروست دەبێت</small>
                        </div>
                    </div>
                    <button type="submit" name="upload" class="btn btn-primary">
                        <i class="bi bi-upload"></i> Upload
                    </button>
                </form>
            </div>
        </div>

        <!-- PDFs Table -->
        <div class="card table-card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-list-ul"></i> لیستی PDFـەکان</h5>
            </div>
            <div class="card-body p-0">
                <?php if ($result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>کەڤەر</th>
                                    <th>ناونیشان</th>
                                    <th>قەبارە</th>
                                    <th>بەرواری Upload</th>
                                    <th>کردار</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($pdf = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <img src="<?php echo htmlspecialchars($pdf['cover_image']); ?>" 
                                                 class="pdf-thumbnail" 
                                                 alt="Cover">
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($pdf['title']); ?></strong>
                                        </td>
                                        <td><?php echo round($pdf['file_size'] / 1024, 2); ?> KB</td>
                                        <td><?php echo date('Y/m/d', strtotime($pdf['upload_date'])); ?></td>
                                        <td>
                                            <a href="view.php?id=<?php echo $pdf['id']; ?>" class="btn btn-sm btn-info" title="بینین">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="edit_cover.php?id=<?php echo $pdf['id']; ?>" class="btn btn-sm btn-warning" title="گۆڕینی کەڤەر">
                                                <i class="bi bi-image"></i>
                                            </a>
                                            <a href="?delete=<?php echo $pdf['id']; ?>" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('دڵنیایت لە سڕینەوەی ئەم PDFـە؟')"
                                               title="سڕینەوە">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center p-5 text-muted">
                        <i class="bi bi-inbox" style="font-size: 48px;"></i>
                        <p class="mt-3">هیچ PDFـێک نییە</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>