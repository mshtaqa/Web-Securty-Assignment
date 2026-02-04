<?php
require 'config.php';
session_start();

$error_message = ""; // متغير لتخزين رسالة الخطأ

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // فلترة المدخلات
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // استعلام آمن باستخدام Prepared Statements
    $sql = "SELECT * FROM users WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    // التحقق من كلمة المرور
    if ($user && password_verify($password, $user['password'])) {
        // تجديد Session ID لمنع هجمات Session Fixation
        session_regenerate_id(true);
        $_SESSION['user'] = $user['username'];

        header("Location: main/index.php");
        exit;
    } else {
        // تخزين رسالة الخطأ (ثابتة وآمنة)
        $error_message = "اسم المستخدم أو كلمة المرور غير صحيحة!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" href="style.css"/>
    <title>تسجيل الدخول</title>
    <style>
        /* تنسيق رسالة الخطأ */
        .error-box {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #f5c6cb;
            margin-bottom: 15px;
            font-size: 14px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container">
        <form method="post" class="login-form">
            <h2>تسجيل الدخول</h2>
            
            <?php if (!empty($error_message)): ?>
                <div class="error-box">
                    <!-- استخدام htmlspecialchars لحماية من XSS -->
                    <?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <div class="filed">
                <input type="text" name="username" placeholder="اسم المستخدم" required/>
            </div>
            <div class="filed">
                <input type="password" name="password" placeholder="كلمة المرور" required />
            </div>

            <div class="filed1">
                <input class="submit" type="submit" value="دخول" style="background-color: rgb(167, 238, 238); width: 60%; padding: 10px; border: none; cursor: pointer; border-radius: 5px;">
            </div>

            <div class="signup">
                ليس لدي حساب 
                <a href="Register.php" style="margin-bottom:5px ; color: blue; text-decoration: none;">انشاء حساب جديد</a>
            </div>
        </form>
    </div>
</body>
</html>
