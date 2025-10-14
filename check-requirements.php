<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پشکنینی پێداویستییەکان</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 50px 0;
        }
        .check-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 30px;
        }
        .success { color: #28a745; }
        .warning { color: #ffc107; }
        .danger { color: #dc3545; }
    </style>
</head>
<body>
    <div class="container">
        <div class="check-card">
            <h2 class="text-center mb-4">
                <i class="bi bi-shield-check"></i> پشکنینی پێداویستییەکانی سیستەم
            </h2>
            
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>پێداویستی</th>
                            <th>دۆخ</th>
                            <th>تێبینی</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- PHP Version -->
                        <tr>
                            <td><strong>PHP Version</strong></td>
                            <td>
                                <?php 
                                $phpOk = version_compare(PHP_VERSION, '7.4.0', '>=');
                                echo $phpOk ? '<i class="bi bi-check-circle success"></i>' : '<i class="bi bi-x-circle danger"></i>';
                                ?>
                            </td>
                            <td><?php echo PHP_VERSION; ?> (پێویست: 7.4+)</td>
                        </tr>
                        
                        <!-- PDO MySQL -->
                        <tr>
                            <td><strong>PDO MySQL</strong></td>
                            <td>
                                <?php 
                                $pdoOk = extension_loaded('pdo_mysql');
                                echo $pdoOk ? '<i class="bi bi-check-circle success"></i>' : '<i class="bi bi-x-circle danger"></i>';
                                ?>
                            </td>
                            <td><?php echo $pdoOk ? 'دامەزراوە' : 'دانەمەزراوە'; ?></td>
                        </tr>
                        
                        <!-- MySQLi -->
                        <tr>
                            <td><strong>MySQLi</strong></td>
                            <td>
                                <?php 
                                $mysqliOk = extension_loaded('mysqli');
                                echo $mysqliOk ? '<i class="bi bi-check-circle success"></i>' : '<i class="bi bi-x-circle danger"></i>';
                                ?>
                            </td>
                            <td><?php echo $mysqliOk ? 'دامەزراوە' : 'دانەمەزراوە'; ?></td>
                        </tr>
                        
                        <!-- GD Library -->
                        <tr>
                            <td><strong>GD Library</strong></td>
                            <td>
                                <?php 
                                $gdOk = extension_loaded('gd');
                                echo $gdOk ? '<i class="bi bi-check-circle success"></i>' : '<i class="bi bi-exclamation-triangle warning"></i>';
                                ?>
                            </td>
                            <td><?php echo $gdOk ? 'دامەزراوە' : 'ئارەزوومەندانە'; ?></td>
                        </tr>
                        
                        <!-- ImageMagick -->
                        <tr>
                            <td><strong>ImageMagick</strong></td>
                            <td>
                                <?php 
                                $imagickOk = extension_loaded('imagick');
                                echo $imagickOk ? '<i class="bi bi-check-circle success"></i>' : '<i class="bi bi-exclamation-triangle warning"></i>';
                                ?>
                            </td>
                            <td>
                                <?php 
                                if ($imagickOk) {
                                    echo 'دامەزراوە - کەڤەرەکان کاردەکەن';
                                } else {
                                    echo 'دانەمەزراوە - placeholder بەکاردێت';
                                }
                                ?>
                            </td>
                        </tr>
                        
                        <!-- File Upload -->
                        <tr>
                            <td><strong>File Upload</strong></td>
                            <td>
                                <?php 
                                $uploadOk = ini_get('file_uploads') == 1;
                                echo $uploadOk ? '<i class="bi bi-check-circle success"></i>' : '<i class="bi bi-x-circle danger"></i>';
                                ?>
                            </td>
                            <td>
                                Max: <?php echo ini_get('upload_max_filesize'); ?> 
                                (Post: <?php echo ini_get('post_max_size'); ?>)
                            </td>
                        </tr>
                        
                        <!-- Uploads Directory -->
                        <tr>
                            <td><strong>Uploads Directory</strong></td>
                            <td>
                                <?php 
                                $uploadDirOk = is_dir('uploads') && is_writable('uploads');
                                echo $uploadDirOk ? '<i class="bi bi-check-circle success"></i>' : '<i class="bi bi-x-circle danger"></i>';
                                ?>
                            </td>
                            <td>
                                <?php 
                                if ($uploadDirOk) {
                                    echo 'فۆڵدەر هەیە و writable ـە';
                                } else {
                                    echo 'فۆڵدەر نییە یان مافی نییە';
                                }
                                ?>
                            </td>
                        </tr>
                        
                        <!-- PDFs Directory -->
                        <tr>
                            <td><strong>PDFs Directory</strong></td>
                            <td>
                                <?php 
                                $pdfDirOk = is_dir('uploads/pdfs') && is_writable('uploads/pdfs');
                                echo $pdfDirOk ? '<i class="bi bi-check-circle success"></i>' : '<i class="bi bi-x-circle danger"></i>';
                                ?>
                            </td>
                            <td>
                                <?php 
                                if ($pdfDirOk) {
                                    echo 'فۆڵدەر هەیە و writable ـە';
                                } else {
                                    echo 'فۆڵدەر نییە یان مافی نییە';
                                }
                                ?>
                            </td>
                        </tr>
                        
                        <!-- Covers Directory -->
                        <tr>
                            <td><strong>Covers Directory</strong></td>
                            <td>
                                <?php 
                                $coverDirOk = is_dir('uploads/covers') && is_writable('uploads/covers');
                                echo $coverDirOk ? '<i class="bi bi-check-circle success"></i>' : '<i class="bi bi-x-circle danger"></i>';
                                ?>
                            </td>
                            <td>
                                <?php 
                                if ($coverDirOk) {
                                    echo 'فۆڵدەر هەیە و writable ـە';
                                } else {
                                    echo 'فۆڵدەر نییە یان مافی نییە';
                                }
                                ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="alert alert-info mt-4">
                <h5><i class="bi bi-info-circle"></i> تێبینیەکان:</h5>
                <ul class="mb-0">
                    <li><i class="bi bi-check-circle success"></i> = تەواو و ئامادەیە</li>
                    <li><i class="bi bi-exclamation-triangle warning"></i> = ئارەزوومەندانە، بەڵام پێویست نییە</li>
                    <li><i class="bi bi-x-circle danger"></i> = پێویستە و دانەمەزراوە</li>
                </ul>
            </div>
            
            <?php if (!$uploadDirOk || !$pdfDirOk || !$coverDirOk): ?>
                <div class="alert alert-warning mt-3">
                    <strong>چارەسەر:</strong> جێبەجێکردنی فەرمانەکان:
                    <pre class="mt-2 mb-0">mkdir -p uploads/pdfs uploads/covers
chmod -R 777 uploads</pre>
                </div>
            <?php endif; ?>
            
            <?php 
            $allGood = $phpOk && $pdoOk && $mysqliOk && $uploadOk && $uploadDirOk && $pdfDirOk && $coverDirOk;
            ?>
            
            <?php if ($allGood): ?>
                <div class="alert alert-success mt-4 text-center">
                    <h4><i class="bi bi-check-circle"></i> هەموو شتێک ئامادەیە!</h4>
                    <p class="mb-0">ئێستا دەتوانیت دەست بە بەکارهێنانی سیستەم بکەیت</p>
                    <a href="login.php" class="btn btn-success mt-3">
                        <i class="bi bi-arrow-left"></i> چوون بۆ چوونەژوورەوە
                    </a>
                </div>
            <?php else: ?>
                <div class="alert alert-danger mt-4 text-center">
                    <h4><i class="bi bi-x-circle"></i> هەندێک پێداویستی نەدۆزرایەوە!</h4>
                    <p class="mb-0">تکایە کێشەکان چارەسەر بکە و دووبارە تاقیبکەرەوە</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
