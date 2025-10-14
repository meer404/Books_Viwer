<?php
require_once 'config.php';
requireAdmin();

$message = '';
$error = '';
$pdf = null;

// Get PDF ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch PDF details
$stmt = $conn->prepare("SELECT * FROM pdfs WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if (!$pdf = $result->fetch_assoc()) {
    header('Location: admin.php');
    exit();
}

// Handle cover update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cover'])) {
    $coverFile = $_FILES['new_cover'];
    
    if ($coverFile['error'] === UPLOAD_ERR_OK) {
        $coverExt = strtolower(pathinfo($coverFile['name'], PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($coverExt, $allowedExts)) {
            // Delete old cover
            if (file_exists($pdf['cover_image'])) {
                @unlink($pdf['cover_image']);
            }
            
            // Save new cover
            $coverFilename = uniqid() . '_cover.' . $coverExt;
            $coverPath = COVER_DIR . $coverFilename;
            
            if (move_uploaded_file($coverFile['tmp_name'], $coverPath)) {
                // Update database
                $stmt = $conn->prepare("UPDATE pdfs SET cover_image = ? WHERE id = ?");
                $stmt->bind_param("si", $coverPath, $id);
                
                if ($stmt->execute()) {
                    $message = 'کەڤەر بەسەرکەوتوویی نوێکرایەوە';
                    // Refresh PDF data
                    $pdf['cover_image'] = $coverPath;
                } else {
                    $error = 'هەڵەیەک لە نوێکردنەوە ڕوویدا';
                }
            } else {
                $error = 'هەڵەیەک لە خەزنکردنی وێنە ڕوویدا';
            }
        } else {
            $error = 'فۆرماتی وێنە پشتگیری ناکرێت';
        }
    } else {
        $error = 'تکایە وێنەیەک هەڵبژێرە';
    }
}
?>
<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>گۆڕینی کەڤەر - <?php echo htmlspecialchars($pdf['title']); ?></title>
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
        .edit-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .current-cover {
            max-width: 300px;
            border: 3px solid #e9ecef;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        #preview {
            max-width: 300px;
            border: 3px solid #667eea;
            border-radius: 10px;
            margin-top: 15px;
            display: none;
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
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php">
                            <i class="bi bi-arrow-right"></i> گەڕانەوە بۆ بەڕێوەبردن
                        </a>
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

        <div class="card edit-card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-image"></i> گۆڕینی کەڤەر: <?php echo htmlspecialchars($pdf['title']); ?></h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="mb-3">کەڤەری ئێستا:</h6>
                        <img src="<?php echo htmlspecialchars($pdf['cover_image']); ?>" 
                             class="current-cover img-fluid" 
                             alt="Current Cover">
                    </div>
                    <div class="col-md-6">
                        <h6 class="mb-3">کەڤەری نوێ:</h6>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">هەڵبژاردنی وێنەی نوێ</label>
                                <input type="file" 
                                       name="new_cover" 
                                       class="form-control" 
                                       accept="image/*" 
                                       required
                                       onchange="previewImage(event)">
                                <small class="text-muted">فۆرماتەکان: JPG, PNG, GIF, WebP</small>
                            </div>
                            
                            <img id="preview" class="img-fluid" alt="Preview">
                            
                            <div class="mt-3">
                                <button type="submit" name="update_cover" class="btn btn-primary">
                                    <i class="bi bi-upload"></i> نوێکردنەوەی کەڤەر
                                </button>
                                <a href="admin.php" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i> پاشگەزبوونەوە
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewImage(event) {
            const preview = document.getElementById('preview');
            const file = event.target.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>