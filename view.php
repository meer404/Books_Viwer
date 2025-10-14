<?php
require_once 'config.php';
requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT p.*, u.fullname as uploader FROM pdfs p 
                        LEFT JOIN users u ON p.uploaded_by = u.id 
                        WHERE p.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if (!$pdf = $result->fetch_assoc()) {
    header('Location: index.php');
    exit();
}

$pdfPath = htmlspecialchars($pdf['filename']);
$pdfTitle = htmlspecialchars($pdf['title']);
$coverImage = htmlspecialchars($pdf['cover_image']);
$fileSize = round($pdf['file_size'] / 1024, 2);
$uploadDate = date('Y/m/d - H:i', strtotime($pdf['upload_date']));
$uploader = htmlspecialchars($pdf['uploader']);
?>
<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pdfTitle; ?> - سیستەمی PDF</title>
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
        .pdf-viewer-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .pdf-viewer {
            width: 100%;
            height: 800px;
            border: none;
        }
        .pdf-info {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
                            <i class="bi bi-arrow-right"></i> گەڕانەوە
                        </a>
                    </li>
                    <?php if (isAdmin()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="admin.php">
                                <i class="bi bi-gear"></i> بەڕێوەبردن
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo htmlspecialchars($pdfPath); ?>" download>
                            <i class="bi bi-download"></i> داگرتن
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mb-4">
        <!-- PDF Info -->
        <div class="pdf-info mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="mb-2"><i class="bi bi-file-pdf text-danger"></i> <?php echo $pdfTitle; ?></h3>
                    <p class="text-muted mb-0">
                        <i class="bi bi-calendar"></i> <?php echo $uploadDate; ?>
                        &nbsp;&nbsp;|&nbsp;&nbsp;
                        <i class="bi bi-file-earmark"></i> <?php echo $fileSize; ?> KB
                        &nbsp;&nbsp;|&nbsp;&nbsp;
                        <i class="bi bi-person"></i> <?php echo $uploader; ?>
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="<?php echo $pdfPath; ?>" 
                       class="btn btn-primary" 
                       download>
                        <i class="bi bi-download"></i> داگرتنی فایل
                    </a>
                </div>
            </div>
        </div>

        <!-- PDF Viewer -->
        <div class="card pdf-viewer-card">
            <div class="card-body p-0">
                <iframe src="<?php echo $pdfPath; ?>" 
                        class="pdf-viewer" 
                        type="application/pdf">
                    <p class="p-4">
                        وێبگەرەکەت پشتگیری پیشاندانی PDF ناکات.
                        <a href="<?php echo $pdfPath; ?>" download>
                            کلیک بکە بۆ داگرتنی فایل
                        </a>
                    </p>
                </iframe>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>