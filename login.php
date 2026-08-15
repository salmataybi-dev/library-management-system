<?php

session_start();

require_once 'config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['Username']);

    $password = trim($_POST['Password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE Username = ?");

    $stmt->execute([$username]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['Password'])&& $user['Role'] === 'admin') {

        $_SESSION['ID'] = $user['ID'];

        $_SESSION['Role'] = 'admin';

        header("Location: admin.php");

        exit();

    } else {

        $error = "اسم المستخدم أو كلمة المرور غير صحيحة.";

    }

}
?>

<!DOCTYPE html>

<html dir="rtl" lang="ar">

<head>

    <meta charset="UTF-8">

    <title>تسجيل الدخول</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">

</head>

<body class="bg-light d-flex align-items-center vh-100">

    <div class="container" style="max-width: 400px;">

        <div class="card shadow p-4">

            <h3 class="text-center mb-3">تسجيل الدخول 🔑</h3>

            <?php if($error): ?>

                <div class="alert alert-danger"><?php echo $error; ?></div>

            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">

                    <label>اسم المستخدم</label>

                    <input type="text" name="Username" class="form-control" required>

                </div>

                <div class="mb-3">

                    <label>كلمة المرور</label>

                    <input type="password" name="Password" class="form-control" required>

                </div>

                <button type="submit" class="btn btn-primary w-100">دخول</button>

            </form>

        </div>

    </div>

</body>

</html>