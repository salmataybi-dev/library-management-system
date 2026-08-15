<?php

session_start();

if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'admin') {

    header("Location: login.php");

    exit();
}

require_once 'config.php';

$books = $pdo->query("SELECT * FROM books ORDER BY ID DESC")->fetchAll();

?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>لوحة تحكم - ادارة الكتب</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">

</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-danger mb-4">

        <div class="container">

            <span class="navbar-brand">لوحة تحكم الأدمن</span>

            <div>

                <a href="index.php" class="btn btn-sm btn-outline-light">الصفحة الرئيسية</a>

                <a href="logout.php" class="btn btn-sm btn-light">تسجيل الخروج</a>

            </div>

        </div>

    </nav>
    
    <div class= "container">

        <div class="row">
            
            <div class="col-md-5 mb-4">

                <div class="card shadow-sm p-3">

                    <h4>إضافة كتاب جديد</h4>

                    <form id="addBookForm" enctype="multipart/form-data">

                        <div class="mb-2">

                            <label>عنوان الكتاب</label>

                            <input type="text" class="form-control" name="Title" required>

                        </div>

                        <div class="mb-2">

                            <label>المؤلف</label>

                            <input type="text" class="form-control" name="Author" required>

                        </div>

                        <div class="mb-2">

                            <label> الوصف</label>

                            <textarea class="form-control" name="Description" rows="2" required></textarea>

                        </div>

                        <div class="mb-2">

                            <label>صورة الغلاف</label>

                            <input type="file" class="form-control" name="Cover_Image" accept="image/*" required>

                        </div>

                        <div class="mb-3">

                            <label>ملف الكتاب (PDF)</label>

                            <input type="file" class="form-control" name="PDF_File" accept=".pdf" required>

                        </div>

                        <button type="submit" class="btn btn-success w-100">إضافة الكتاب</button>

                    </form>

                </div>

            </div>

            <div class="col-md-7">

                <div class="card shadow-sm p-3">

                    <h4>قائمة الكتب</h4>

                    <table class="table table-hover mt-3">

                        <thead>

                            <tr>
                                
                                <th>الغلاف</th>

                                <th>العنوان</th>

                                <th>المؤلف</th>

                                <th>الإجراءات</th>

                            </tr>

                        </thead>

                        <tbody id="booksTable">

                            <?php foreach ($books as $book): ?>

                                <tr id="book-row-<?php echo $book['ID']; ?>">
                                    
                                    <td><img src="<?php echo $book['Cover_Image']; ?>" width="40" height="50" style="object-fit: cover;"></td>

                                    <td><?php echo htmlspecialchars($book['Title']); ?></td>

                                    <td><?php echo htmlspecialchars($book['Author']); ?></td>


                                    <td>
                                        
                                        <button onclick="deleteBook(<?php echo $book['ID']; ?>)" class="btn btn-danger btn-sm">حذف</button>
                                    
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <script>
        
        document.getElementById('addBookForm').addEventListener('submit', async function(e) {

            e.preventDefault();

            const formData = new FormData(this);

            formData.append('Action', 'Add');

            const res = await fetch('api.php', {method: 'POST', body: formData});

            const data = await res.json();

            if (data.status === 'success') {

                alert(data.message);

                location.reload();

            } else {

                alert( "خطأ: " + data.message);

            }

        });

        async function deleteBook(ID) {

            if (!confirm('هل أنت متأكد من حذف هذا الكتاب؟')) return;

            const formData = new FormData();

            formData.append('action', 'delete');

            formData.append('id', ID);

            const res = await fetch('api.php', {method: 'POST', body: formData});

            const data = await res.json();

            if (data.status === 'success') {

                document.getElementById(`book-row-${ID}`).remove();

                alert(data.message);

            } else {

                alert('حدث خطأ أثناء حذف الكتاب.' + data.message);
            }
        }   
    </script>
</body>
</html>