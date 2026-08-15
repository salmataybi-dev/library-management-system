<?php

require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM books ORDER BY ID DESC");
$books = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المكتبة الالكترونية </title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <style>
        .card-img-top {height: 280; object-fit: cover;}
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        
        <div class="container">

            <a class="navbar-brand fw-bold" href="index.php"> مكتبتي الرقمية</a>

            <a href="login.php" class="btn btn-outline-light btn-sm"> دخول الأدمن</a>

        </div>

    </nav>

    <div class="container">

        <h2 class="text-center my-4"> أحدث الكتب المتاحة</h2>

        <div class="row">

            <?php if (!empty($books)): ?>

                <?php foreach ($books as $book): ?>

                    <div class="col-md-4 col-sm-6 mb-4">

                        <div class="card h-100 shadow-sm">

                            <img src="<?php echo htmlspecialchars($book['Cover_Image']); ?>" class="card-img-top" alt="غلاف الكتاب" style="height: 300px; object-fit: cover;">

                            <div class="card-body d-flex flex-column">

                                <h5 class="card-title"><?php echo htmlspecialchars($book['Title']); ?></h5>

                                <h6 class="card-subtitle mb-2 text-muted">الكاتب:  <?php echo htmlspecialchars($book['Author']); ?></h6>

                                <p class="card-text text-truncate"><?php echo nl2br(htmlspecialchars($book['Description'])); ?></p>

                                <div class="mt-auto pt-3 border-top d-flex justify-content-between">

                                    <a href="<?php echo htmlspecialchars($book['PDF_File']); ?>" target="_blank" class="btn btn-sm btn-outline-primary">قراءة الكتاب</a>

                                    <a href="<?php echo htmlspecialchars($book['PDF_File']); ?>" download class="btn btn-sm btn-success">تحميل الكتاب</a>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12 text-center py-5">

                    <p class="text-muted">لا توجد كتب متاحة حالياً.</p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</body>
</html>