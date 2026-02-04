<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: Login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المخازن - نظام توفير</title>
    <link rel="stylesheet" href="indexss10.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { font-family: 'Cairo', sans-serif; background-color: #f4f7f6; margin: 0; }
    
    /* تنسيق الحاوية الرئيسية */
    .container { padding: 20px; margin-top: 60px; }

    /* هيدر الصفحة */
    .store-header {
        background: linear-gradient(135px, #1a2a6c, #2a5298);
        color: white;
        padding: 20px;
        border-radius: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    /* بطاقات الإحصائيات السريعة */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border-right: 5px solid #b21f1f;
    }

    .stat-card h3 { margin: 0; color: #777; font-size: 16px; }
    .stat-card p { margin: 10px 0 0; font-size: 24px; font-weight: bold; color: #1a2a6c; }

    /* جدول المخازن الاحترافي */
    .table-container {
        background: white;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow-x: auto;
    }

    .store-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }

    .store-table th {
        background-color: #f8f9fa;
        color: #333;
        padding: 15px;
        text-align: right;
        border-bottom: 2px solid #eee;
    }

    .store-table td {
        padding: 15px;
        border-bottom: 1px solid #eee;
        color: #555;
    }

    .store-table tr:hover { background-color: #fdfdfd; }

    /* أزرار التحكم */
    .btn-action {
        padding: 5px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-family: 'Cairo';
        font-size: 14px;
    }
    .btn-edit { background: #ffc107; color: #000; }
    .btn-delete { background: #dc3545; color: #fff; }
    .btn-add { background: #28a745; color: #fff; padding: 10px 25px; font-size: 16px; }

    /* تنسيق القائمة الجانبية (نفس تنسيق الصفحة الرئيسية) */
    #sidebar { position: fixed; top: 0; right: -320px; width: 320px; height: 100vh; z-index: 2000; transition: 0.5s; background: white; box-shadow: -10px 0 25px rgba(0,0,0,0.2); }
    #sidebar.active { right: 0; }
    #overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: none; z-index: 1500; }
    #toggle-button { position: fixed; top: 15px; right: 20px; z-index: 2100; background: white; border: none; width: 45px; height: 45px; border-radius: 10px; cursor: pointer; box-shadow: 0 2px 10px rgba(0,0,0,0.1); font-size: 20px; }
</style>
</head>
<body>

<button id="toggle-button">☰</button>
<div id="overlay"></div>

<div id="sidebar">
    <div style="background: linear-gradient(135px, #1a2a6c, #b21f1f); padding: 30px; text-align: center; color: white;">
        <img src="img/shaar.png" style="width: 80px; border-radius: 50%;">
        <h3>نظام توفير</h3>
    </div>
    <div class="sidebar-content">
        <ul style="list-style: none; padding: 0;">
            <li><a href="../main/index.php" style="display: block; padding: 15px; color: #333; text-decoration: none; border-bottom: 1px solid #eee;">🏠 الرئيسية</a></li>
            <li><a href="#" style="display: block; padding: 15px; color: #333; text-decoration: none; border-bottom: 1px solid #eee; background: #f0f0f0;">📦 إدارة المخازن</a></li>
            <li><a href="../الطلبات/index.php" style="display: block; padding: 15px; color: #333; text-decoration: none; border-bottom: 1px solid #eee;">📝 طلبات الزبائن</a></li>
        </ul>
    </div>
</div>

<div class="container">
    <div class="store-header">
        <div style=" color: #1100ff; ">
            <h2 style="margin: 0;">إدارة المخزون والأصناف</h2>
            <p style="margin: 5px 0 0; opacity: 0.8;">مرحباً بك في وحدة التحكم بالمخازن</p>
        </div>
        <button class="btn-action btn-add" onclick="alert('إضافة صنف جديد')">+ إضافة صنف جديد</button>
    </div>

    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>إجمالي الأصناف</h3>
            <p>1,250</p>
        </div>
        <div class="stat-card" style="border-right-color: #28a745;">
            <h3>أصناف متوفرة</h3>
            <p>1,180</p>
        </div>
        <div class="stat-card" style="border-right-color: #ffc107;">
            <h3>أصناف شارفت على الانتهاء</h3>
            <p>45</p>
        </div>
        <div class="stat-card" style="border-right-color: #dc3545;">
            <h3>أصناف منتهية</h3>
            <p>25</p>
        </div>
    </div>

    <div class="table-container">
        <table class="store-table">
            <thead>
                <tr>
                    <th>كود الصنف</th>
                    <th>اسم الصنف</th>
                    <th>المستودع</th>
                    <th>الكمية المتاحة</th>
                    <th>سعر الوحدة</th>
                    <th>حالة المخزون</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#ST-9901</td>
                    <td>أرز بسمتي 5 كجم</td>
                    <td>المخزن الرئيسي</td>
                    <td>500</td>
                    <td>45.00</td>
                    <td><span style="color: green;">متوفر</span></td>
                    <td>
                        <button class="btn-action btn-edit" onclick="openEditModal('9901', 'أرز بسمتي 5 كجم', '500', '45.00')">تعديل</button>
                        
                        <button class="btn-action btn-delete" onclick="confirmDelete('9901', 'أرز بسمتي 5 كجم')">حذف</button>
                    </td>
                </tr>
                <tr>
                    <td>#ST-8822</td>
                    <td>زيت طعام 1 لتر</td>
                    <td>فرع صنعاء</td>
                    <td>12</td>
                    <td>12.50</td>
                    <td><span style="color: orange;">منخفض</span></td>
                    <td>
                        <button class="btn-action btn-edit">تعديل</button>
                        <button class="btn-action btn-delete">حذف</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>



<dialog id="editModal" style="border:none; border-radius:15px; padding:25px; width:400px; box-shadow:0 0 20px rgba(0,0,0,0.2);">
    <form method="POST" action="update_item.php">
        <h3 style="margin-top:0; color:#1a2a6c;">تعديل بيانات الصنف</h3>
        <hr>
        <input type="hidden" name="item_id" id="edit_id">
        <label>اسم الصنف:</label>
        <input type="text" name="item_name" id="edit_name" style="width:100%; margin:10px 0; padding:8px;">
        
        <label>الكمية:</label>
        <input type="number" name="item_qty" id="edit_qty" style="width:100%; margin:10px 0; padding:8px;">
        
        <label>السعر:</label>
        <input type="text" name="item_price" id="edit_price" style="width:100%; margin:10px 0; padding:8px;">
        
        <div style="text-align:left; margin-top:15px;">
            <button type="button" onclick="document.getElementById('editModal').close()" style="background:#eee; border:none; padding:8px 15px; border-radius:5px; cursor:pointer;">إلغاء</button>
            <button type="submit" style="background:#28a745; color:white; border:none; padding:8px 15px; border-radius:5px; cursor:pointer;">حفظ التغييرات</button>
        </div>
    </form>
</dialog>


<script>
    // برمجة القائمة الجانبية
    const btn = document.getElementById('toggle-button');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    btn.onclick = function() {
        sidebar.classList.toggle('active');
        overlay.style.display = sidebar.classList.contains('active') ? 'block' : 'none';
    };

    overlay.onclick = function() {
        sidebar.classList.remove('active');
        overlay.style.display = 'none';
    };
</script>
<script>
// دالة لفتح نافذة التعديل وتعبئة البيانات تلقائياً
function openEditModal(id, name, qty, price) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_qty').value = qty;
    document.getElementById('edit_price').value = price;
    document.getElementById('editModal').showModal();
}

// دالة الحذف مع رسالة تأكيد
function confirmDelete(id, name) {
    if (confirm("⚠️ هل أنت متأكد من حذف الصنف (" + name + ") نهائياً؟")) {
        // توجيه المتصفح لملف الحذف مع إرسال المعرف
        window.location.href = "delete_item.php?id=" + id;
    }
}
</script>

</body>
</html>