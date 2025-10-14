<?php
require_once 'config.php';
requireLogin();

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
    <title>سیستەمی بەڕێوەبردنی PDF</title>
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
        .pdf-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 15px;
            overflow: hidden;
            height: 100%;
        }
        .pdf-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .pdf-cover {
            width: 100%;
            height: 250px;
            object-fit: cover;
            background: #e9ecef;
        }
        .pdf-title {
            font-weight: bold;
            color: #495057;
            font-size: 16px;
        }
        .btn-view {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-view:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 80px;
            opacity: 0.3;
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
                        <a class="nav-link active" href="index.php">
                            <i class="bi bi-house"></i> سەرەکی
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
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['fullname']; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text"><strong><?php echo $_SESSION['role'] === 'admin' ? 'بەڕێوەبەر' : 'بەکارهێنەر'; ?></strong></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> دەرچوون</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="row mb-4">
            <div class="col">
                <h2><i class="bi bi-collection"></i> کتێبخانەی PDF</h2>
                <p class="text-muted">هەموو فایلە PDF ـەکان</p>
            </div>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <div class="row g-4">
                <?php while ($pdf = $result->fetch_assoc()): ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="card pdf-card shadow-sm">
                            <img src="<?php echo htmlspecialchars($pdf['cover_image']); ?>" 
                                 class="pdf-cover" 
                                 alt="<?php echo htmlspecialchars($pdf['title']); ?>">
                            <div class="card-body">
                                <h5 class="pdf-title mb-2"><?php echo htmlspecialchars($pdf['title']); ?></h5>
                                <p class="text-muted small mb-2">
                                    <i class="bi bi-calendar"></i> <?php echo date('Y/m/d', strtotime($pdf['upload_date'])); ?>
                                </p>
                                <p class="text-muted small mb-3">
                                    <i class="bi bi-file-earmark"></i> <?php echo round($pdf['file_size'] / 1024, 2); ?> KB
                                </p>
                                <a href="view.php?id=<?php echo $pdf['id']; ?>" class="btn btn-primary btn-view w-100">
                                    <i class="bi bi-eye"></i> بینین
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h3 class="mt-3">هیچ PDF ـێک نەدۆزرایەوە</h3>
                <p class="text-muted">هێشتا هیچ فایلێک upload نەکراوە</p>
                <?php if (isAdmin()): ?>
                    <a href="admin.php" class="btn btn-primary mt-3">
                        <i class="bi bi-plus-circle"></i> زیادکردنی PDF
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>