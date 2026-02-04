<?php
require 'config.php';
session_start();

// هذا الجزء سيعالج الطلب ويرد بنتيجة JSON لكي يفهمها الجافاسكريبت بدون إعادة تحميل الصفحة
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ajax'])) {
    // فلترة المدخلات
    $username  = trim($_POST['username']);
    $user_type = trim($_POST['type']); 
    $phone     = trim($_POST['tel']);      
    $password  = $_POST['password'];

    // تحقق من اسم المستخدم (أحرف عربية/إنجليزية + أرقام + _ فقط)
    if (!preg_match('/^[a-zA-Z0-9\u0600-\u06FF_]+$/u', $username)) {
        echo json_encode(['status' => 'error', 'message' => htmlspecialchars('اسم المستخدم غير صالح', ENT_QUOTES, 'UTF-8')]);
        exit;
    }

    // تحقق من نوع المستخدم
    $allowed_types = ['admin','accountant','user','manager'];
    if (!in_array($user_type, $allowed_types)) {
        echo json_encode(['status' => 'error', 'message' => htmlspecialchars('نوع مستخدم غير صالح', ENT_QUOTES, 'UTF-8')]);
        exit;
    }

    // تحقق من رقم الهاتف (أرقام فقط وطول لا يقل عن 9)
    if (!ctype_digit($phone) || strlen($phone) < 9) {
        echo json_encode(['status' => 'error', 'message' => htmlspecialchars('رقم الهاتف غير صالح', ENT_QUOTES, 'UTF-8')]);
        exit;
    }

    // تحقق من كلمة المرور (لا تقل عن 6 أحرف)
    if (strlen($password) < 6) {
        echo json_encode(['status' => 'error', 'message' => htmlspecialchars('كلمة المرور قصيرة جداً، يجب أن تكون 6 أحرف على الأقل', ENT_QUOTES, 'UTF-8')]);
        exit;
    }

    // تشفير كلمة المرور
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO users (username, type, phone, password) VALUES (:username, :type, :phone, :password)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'username' => $username,
            'type'     => $user_type,
            'phone'    => $phone,
            'password' => $hashed_password
        ]);

        // تجديد Session ID وتسجيل المستخدم مباشرة بعد إنشاء الحساب
        session_regenerate_id(true);
        $_SESSION['user'] = $username;

        echo json_encode(['status' => 'success', 'message' => htmlspecialchars('تم إنشاء الحساب بنجاح!', ENT_QUOTES, 'UTF-8')]);
    } catch (PDOException $e) {
        // رسالة خطأ آمنة (لا تعرض تفاصيل قاعدة البيانات للمستخدم)
        echo json_encode(['status' => 'error', 'message' => htmlspecialchars('تعذر إنشاء الحساب، قد يكون اسم المستخدم موجود مسبقاً', ENT_QUOTES, 'UTF-8')]);
    }
    exit; // توقف هنا عند معالجة طلب AJAX
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Register.css">
    <title>إنشاء مستخدم</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <main>
        <div class="wrapper" style="background-image: url('images/bod.jpg'); min-height: 100vh; position: relative;">
            <div class="inner">
                <form id="registerForm">
                    <h3>انشاء مستخدم جديد</h3>
                    <div class="form-group">
                        <div class="form-wrapper">
                            <label>الاسم</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="form-wrapper">
                            <label>نوع المستخدم</label>
                            <select name="type" class="form-control" required>
                                <option value="" disabled selected>اختر نوع المستخدم...</option>
                                <option value="admin">مدير النظام</option>
                                <option value="accountant">محاسب</option>
                                <option value="user">مستخدم عادي</option>
                                <option value="manager">مدير مبيعات</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-wrapper">
                        <label>رقم الهاتف</label>
                        <input type="number" name="tel" class="form-control" required>
                    </div>
                    <div class="form-wrapper">
                        <label>كلمة المرور</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" id="submitBtn">حفظ البيانات</button>
                </form>
            </div>
        </div>
    </main>

    <script>
    $(document).ready(function() {
        $('#registerForm').on('submit', function(e) {
            e.preventDefault(); // منع الصفحة من إعادة التحميل

            // تحقق من اسم المستخدم على مستوى العميل
            var username = $('input[name="username"]').val().trim();
            if (!/^[a-zA-Z0-9\u0600-\u06FF_]+$/.test(username)) {
                Swal.fire('خطأ', 'اسم المستخدم يجب أن يحتوي على أحرف عربية أو إنجليزية وأرقام فقط بدون رموز خاصة', 'error');
                return;
            }

            // تحقق من رقم الهاتف
            var phone = $('input[name="tel"]').val().trim();
            if (!/^\d{9,}$/.test(phone)) {
                Swal.fire('خطأ', 'رقم الهاتف يجب أن يحتوي على أرقام فقط ولا يقل عن 9 أرقام', 'error');
                return;
            }

            // تحقق من كلمة المرور
            var password = $('input[name="password"]').val();
            if (password.length < 6) {
                Swal.fire('خطأ', 'كلمة المرور يجب أن تكون 6 أحرف على الأقل', 'error');
                return;
            }

            $('#submitBtn').prop('disabled', true).text('جاري الحفظ...');

            $.ajax({
                type: 'POST',
                url: '', // الإرسال لنفس الصفحة
                data: $(this).serialize() + '&ajax=1',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'تم بنجاح',
                            text: response.message,
                            confirmButtonText: 'حسناً',
                            confirmButtonColor: '#3085d6'
                        }).then((result) => {
                            window.location.href = "index.php"; // الانتقال بعد الضغط على حسناً
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'عذراً',
                            text: response.message,
                            confirmButtonText: 'إغلاق'
                        });
                        $('#submitBtn').prop('disabled', false).text('حفظ البيانات');
                    }
                },
                error: function() {
                    Swal.fire('خطأ', 'تعذر الاتصال بالخادم', 'error');
                    $('#submitBtn').prop('disabled', false).text('حفظ البيانات');
                }
            });
        });
    });
    </script>

    <style>
        .inner {
            position: absolute;
            top: 50%;
            left: 50%;
            text-align: center;
            padding: 60px 32px;
            width: 470px;
            background: rgba(255, 255, 255, 0.8);
            box-shadow: -1px 4px 28px 0px rgba(0,0,0,0.3);
            z-index: 9;
            transform: translate(-50% , -50%);
            border-radius: 7px;
        }
        .form-wrapper { margin-bottom: 10px; text-align: right; }
        .form-control { width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc; }
        button#submitBtn { width: 100%; padding: 10px; cursor: pointer; background: #d6a130; color: white; border: none; border-radius: 5px; }
    </style>
</body>
</html>
