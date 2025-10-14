<?php
require_once 'config.php';
requireAdmin();

$message = '';
$error = '';

// Handle Add User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $role = $_POST['role'];
    
    if (empty($username) || empty($password) || empty($fullname)) {
        $error = 'تکایە خانە پێویستەکان پڕبکەرەوە';
    } elseif (strlen($password) < 6) {
        $error = 'وشەی نهێنی دەبێت لانیکەم ٦ پیت بێت';
    } else {
        // Check if username exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        
        if ($stmt->get_result()->num_rows > 0) {
            $error = 'ئەم ناوی بەکارهێنەرە پێشتر بەکارهاتووە';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Set NULL for empty email/mobile
            $emailValue = !empty($email) ? $email : null;
            $mobileValue = !empty($mobile) ? $mobile : null;
            
            $stmt = $conn->prepare("INSERT INTO users (username, password, fullname, email, mobile, role) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $username, $hashedPassword, $fullname, $emailValue, $mobileValue, $role);
            
            if ($stmt->execute()) {
                $message = 'بەکارهێنەر بەسەرکەوتوویی زیادکرا';
            } else {
                $error = 'هەڵەیەک لە زیادکردن ڕوویدا';
            }
        }
        $stmt->close();
    }
}

// Handle Delete User
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Prevent deleting yourself
    if ($id === $_SESSION['user_id']) {
        $error = 'ناتوانیت ئەکاونتی خۆت بسڕیتەوە';
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $message = 'بەکارهێنەر سڕایەوە';
        } else {
            $error = 'هەڵەیەک لە سڕینەوە ڕوویدا';
        }
        $stmt->close();
    }
}

// Handle Reset Password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
    $userId = (int)$_POST['user_id'];
    $newPassword = $_POST['new_password'];
    
    if (strlen($newPassword) < 6) {
        $error = 'وشەی نهێنی دەبێت لانیکەم ٦ پیت بێت';
    } else {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashedPassword, $userId);
        
        if ($stmt->execute()) {
            $message = 'وشەی نهێنی نوێکرایەوە';
        } else {
            $error = 'هەڵەیەک لە نوێکردنەوە ڕوویدا';
        }
        $stmt->close();
    }
}

// Get all users
$result = $conn->query("SELECT * FROM users ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بەڕێوەبردنی بەکارهێنەران</title>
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
        .users-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .badge-admin {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .badge-user {
            background: #6c757d;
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
                        <a class="nav-link" href="admin.php">
                            <i class="bi bi-gear"></i> بەڕێوەبردنی PDF
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="users.php">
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

        <!-- Add User Form -->
        <div class="card users-card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-person-plus"></i> زیادکردنی بەکارهێنەری نوێ</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">ناوی بەکارهێنەر *</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">وشەی نهێنی *</label>
                            <input type="password" name="password" class="form-control" minlength="6" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">ناوی تەواو *</label>
                            <input type="text" name="fullname" class="form-control" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">ڕۆڵ *</label>
                            <select name="role" class="form-select" required>
                                <option value="user">بەکارهێنەری ئاسایی</option>
                                <option value="admin">بەڕێوەبەر</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ئیمەیڵ</label>
                            <input type="email" name="email" class="form-control" placeholder="example@domain.com">
                            <small class="text-muted">ئارەزوومەندانە</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ژمارەی مۆبایل</label>
                            <input type="tel" name="mobile" class="form-control" placeholder="07501234567">
                            <small class="text-muted">ئارەزوومەندانە</small>
                        </div>
                    </div>
                    <button type="submit" name="add_user" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> زیادکردنی بەکارهێنەر
                    </button>
                </form>
            </div>
        </div>

        <!-- Users List -->
        <div class="card users-card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-people"></i> لیستی بەکارهێنەران</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>ناوی بەکارهێنەر</th>
                                <th>ناوی تەواو</th>
                                <th>ئیمەیڵ</th>
                                <th>مۆبایل</th>
                                <th>ڕۆڵ</th>
                                <th>بەرواری دروستکردن</th>
                                <th>کردار</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($user = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                        <?php if ($user['id'] === $_SESSION['user_id']): ?>
                                            <span class="badge bg-info">تۆ</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                                    <td>
                                        <?php if (!empty($user['email'])): ?>
                                            <a href="mailto:<?php echo htmlspecialchars($user['email']); ?>">
                                                <i class="bi bi-envelope"></i> <?php echo htmlspecialchars($user['email']); ?>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($user['mobile'])): ?>
                                            <i class="bi bi-phone"></i> <?php echo htmlspecialchars($user['mobile']); ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($user['role'] === 'admin'): ?>
                                            <span class="badge badge-admin">بەڕێوەبەر</span>
                                        <?php else: ?>
                                            <span class="badge badge-user">بەکارهێنەر</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('Y/m/d', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <button type="button" 
                                                class="btn btn-sm btn-warning" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#resetModal<?php echo $user['id']; ?>"
                                                title="گۆڕینی وشەی نهێنی">
                                            <i class="bi bi-key"></i>
                                        </button>
                                        
                                        <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                                            <a href="?delete=<?php echo $user['id']; ?>" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('دڵنیایت لە سڕینەوەی ئەم بەکارهێنەرە؟')"
                                               title="سڕینەوە">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <!-- Reset Password Modal -->
                                <div class="modal fade" id="resetModal<?php echo $user['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">گۆڕینی وشەی نهێنی: <?php echo htmlspecialchars($user['username']); ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST">
                                                <div class="modal-body">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label">وشەی نهێنی نوێ</label>
                                                        <input type="password" name="new_password" class="form-control" minlength="6" required>
                                                        <small class="text-muted">لانیکەم ٦ پیت</small>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">پاشگەزبوونەوە</button>
                                                    <button type="submit" name="reset_password" class="btn btn-primary">
                                                        <i class="bi bi-check-circle"></i> نوێکردنەوە
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="alert alert-info mt-4">
            <h6><i class="bi bi-info-circle"></i> تێبینیەکان:</h6>
            <ul class="mb-0">
                <li><strong>بەڕێوەبەر:</strong> دەتوانێت PDF زیاد بکات، بسڕێتەوە، و بەکارهێنەر بەڕێوە ببات</li>
                <li><strong>بەکارهێنەری ئاسایی:</strong> تەنها دەتوانێت PDFـەکان بخوێنێتەوە و دایبگرێت</li>
                <li>وشەی نهێنی بنەڕەتی بۆ هەموو بەکارهێنەرە نوێیەکان: <code>admin123</code></li>
            </ul>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>