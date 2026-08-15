<?php

session_start();

header("Content-Type: application/json");

require_once 'config.php';

if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'admin') {

    echo json_encode(["status" => "error", "message" => "غير مسموح لك بالقيام بهذه العملية!"]);

    exit();
}

$action = $_POST['Action'] ?? '';

if ($action === 'Add') {

    $title = trim($_POST['Title']);

    $author = trim($_POST['Author']);

    $description = trim($_POST['Description']);

    $cover = $_FILES['Cover_Image'];

    $pdf = $_FILES['PDF_File'];
    
    $coverName = time() . '_' . basename($cover['name']);

    $pdfName = time() . '_' . basename($pdf['name']);
    
    $coverPath = 'uploads/covers/' . $coverName;

    $pdfPath = 'uploads/pdfs/' . $pdfName;

    if (move_uploaded_file($cover['tmp_name'], $coverPath) && move_uploaded_file($pdf['tmp_name'], $pdfPath)) {

        $stmt = $pdo->prepare("INSERT INTO books (Title, Author, Description, Cover_Image, PDF_File) VALUES (?, ?, ?, ?, ?)");

        $stmt->execute([$title, $author, $description, $coverPath, $pdfPath]);

        echo json_encode(["status" => "success", "message" => "تم إضافة الكتاب بنجاح."]);

    } else {

        echo json_encode(["status" => "error", "message" => "فشل في رفع الملفات."]);

    }
}

if ($action === 'Delete') {

    $id = $_POST['ID'] ?? 0;

    $stmt = $pdo->prepare("SELECT Cover_Image, PDF_File FROM books WHERE ID = ?");

    $stmt->execute([$id]);

    $book = $stmt->fetch();

    if ($book) {

        if (file_exists($book['Cover_Image'])) {

            unlink($book['Cover_Image']);

        }

        if (file_exists($book['PDF_File'])) {

            unlink($book['PDF_File']);

        }

        $deletestmt = $pdo->prepare("DELETE FROM books WHERE ID = ?");

        $deletestmt->execute([$id]);

        echo json_encode(["status" => "success", "message" => "تم حذف الكتاب بنجاح."]);

    } else {

        echo json_encode(["status" => "error", "message" => "الكتاب غير موجود."]);

    }

}
?>