<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: Login.php");
    exit;
}

// بيانات تجريبية للمصروفات
$expenses = [
    ['id' => 1, 'date' => '2026-02-01', 'category' => 'إيجار', 'amount' => 1500, 'notes' => 'إيجار المخزن الرئيسي'],
    ['id' => 2, 'date' => '2026-02-02', 'category' => 'كهرباء', 'amount' => 200, 'notes' => 'فاتورة شهر يناير'],
    ['id' => 3, 'date' => '2026-02-03', 'category' => 'رواتب', 'amount' => 5000, 'notes' => 'رواتب الموظفين'],
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المصروفات - نظام توفير</title>
    <link rel="stylesheet" href="indexss10.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f8f9fa; margin: 0; }
        
        /* --- تنسيق القائمة الجانبية (نفس الصفحة السابقة) --- */
        #sidebar {
            position: fixed; top: 0; right: -320px; width: 320px; height: 100vh;
            z-index: 2000; transition: all 0.5s cubic-bezier(0.77, 0, 0.175, 1);
            box-shadow: -10px 0 25px rgba(0,0,0,0.2); background: #ffffff; overflow-y: auto;
        }
        #sidebar.active { right: 0; }
        .side-header {
            background: linear-gradient(135px, #1a2a6c, #b21f1f, #fdbb2d);
            padding: 30px 20px; text-align: center; color: white;
            
        }
        .side-header img { width: 80px; height: 80px; border-radius: 50%; border: 3px solid rgba(255,255,255,0.3); }
        .sidebar-content ul { padding: 0; margin: 0; list-style: none; }
        .sidebar-content li a {
            display: flex; align-items: center; padding: 15px 25px; color: #444;
            text-decoration: none; font-weight: 600; border-bottom: 1px solid #f0f0f0; transition: 0.3s;
        }
        .sidebar-content li a:hover { background-color: #f8f9fa; color: #b21f1f; padding-right: 35px; }

        /* طبقة التعتيم وزر القائمة */
        #overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); backdrop-filter: blur(3px); display: none; z-index: 1500; }
        #toggle-button { position: fixed; top: 20px; right: 20px; z-index: 2100; background: #ffffff; color: #b21f1f; border: none; font-size: 24px; width: 50px; height: 50px; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 15px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: center; }

        /* --- محتوى الصفحة --- */
        .container { padding: 30px; margin-top: 60px; }
        .page-header {
            background: linear-gradient(135px, #d32f2f, #7b1fa2);
            color: white; padding: 25px; border-radius: 15px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .table-card { background: white; padding: 20px; border-radius: 15px; margin-top: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 600px; }
        th { background: #f1f3f5; padding: 15px; text-align: right; }
        td { padding: 15px; border-bottom: 1px solid #eee; }

        /* الأزرار */
        .btn { padding: 8px 18px; border: none; border-radius: 8px; cursor: pointer; font-family: 'Cairo'; transition: 0.3s; }
        .btn-add { background: #28a745; color: white; }
        .btn-edit { background: #ffc107; color: #000; }
        .btn-delete { background: #dc3545; color: white; }

        /* Dialog */
        dialog { border: none; border-radius: 15px; width: 400px; padding: 0; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .dialog-header { background: #d32f2f; color: white; padding: 15px; text-align: center; }
        .dialog-body { padding: 20px; }
        input, select, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
    </style>
</head>
<body>

<button id="toggle-button">☰</button>
<div id="overlay"></div>

<div id="sidebar">
  <div class="side-header">
      <img src="img/shaar.png" alt="Logo">
      <h3 style="margin:0; font-size: 18px;">نظام توفير الإلكتروني</h3>
      <p style="margin:5px 0 0; font-size: 14px; opacity: 0.8;">لإدارة المراكز التجارية</p>
  </div>
  <div class="sidebar-content">
      <ul>
        <li><a href="../main/index.php"><span style="margin-left:10px;">🏠</span> الرئيسية</a></li>
        <li><a href="../المخازن/Stores.php"><span style="margin-left:10px;">📦</span> إدارة المخازن</a></li>
        <li><a href="Expenses.php" style="background:#f8f9fa; color:#b21f1f;"><span style="margin-left:10px;">💸</span> إدارة المصروفات</a></li>
        <li><a href="../الطلبات/index.php"><span style="margin-left:10px;">📝</span> طلبات الزبائن</a></li>
        <li><a href="../index.php" style="color: #d9534f;"><span style="margin-left:10px;">🚪</span> تسجيل الخروج</a></li>
      </ul>
  </div>
</div>

<div class="container">
    <div class="page-header" style="background: #9efbb3;">
        <div>
            <h2 style="margin:0;">💸 إدارة المصروفات</h2>
            <p style="margin:5px 0 0; opacity: 0.9;">مرحباً بك في سجل الصرف المالي</p>
        </div>
        <button class="btn btn-add" onclick="openExpenseModal()">+ إضافة مصروف جديد</button>
    </div>

    

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>الفئة</th>
                    <th>المبلغ</th>
                    <th>ملاحظات</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($expenses as $exp): ?>
                <tr>
                    <td><?php echo $exp['date']; ?></td>
                    <td><span style="background:#fce4ec; color:#c2185b; padding:4px 10px; border-radius:15px; font-size:13px;"><?php echo $exp['category']; ?></span></td>
                    <td style="font-weight:bold; color:#d32f2f;"><?php echo number_format($exp['amount'], 2); ?></td>
                    <td><?php echo $exp['notes']; ?></td>
                    <td>
                        <button class="btn btn-edit" onclick='openExpenseModal(<?php echo json_encode($exp); ?>)'>تعديل</button>
                        <button class="btn btn-delete" onclick="confirmDelete(<?php echo $exp['id']; ?>)">حذف</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<dialog id="expenseModal">
    <div class="dialog-header"><h3 id="modalTitle" style="margin:0;">إضافة مصروف</h3></div>
    <form class="dialog-body" method="POST" action="save_expense.php">
        <input type="hidden" name="id" id="exp_id">
        <label>التاريخ:</label>
        <input type="date" name="date" id="exp_date" required>
        <label>الفئة:</label>
        <select name="category" id="exp_category">
            <option>إيجار</option><option>رواتب</option><option>كهرباء</option><option>صيانة</option><option>أخرى</option>
        </select>
        <label>المبلغ:</label>
        <input type="number" step="0.01" name="amount" id="exp_amount" required>
        <label>ملاحظات:</label>
        <textarea name="notes" id="exp_notes" rows="2"></textarea>
        <div style="display:flex; gap:10px; margin-top:10px;">
            <button type="submit" class="btn btn-add" style="flex:1;">حفظ</button>
            <button type="button" class="btn btn-delete" style="flex:1;" onclick="document.getElementById('expenseModal').close()">إغاء</button>
        </div>
    </form>
</dialog>

<script>
    // برمجة القائمة الجانبية
    const btn = document.getElementById('toggle-button');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    btn.onclick = () => { sidebar.classList.toggle('active'); overlay.style.display = sidebar.classList.contains('active') ? 'block' : 'none'; };
    overlay.onclick = () => { sidebar.classList.remove('active'); overlay.style.display = 'none'; };

    // برمجة المودال
    function openExpenseModal(data = null) {
        const modal = document.getElementById('expenseModal');
        if (data) {
            document.getElementById('modalTitle').innerText = "تعديل مصروف";
            document.getElementById('exp_id').value = data.id;
            document.getElementById('exp_date').value = data.date;
            document.getElementById('exp_category').value = data.category;
            document.getElementById('exp_amount').value = data.amount;
            document.getElementById('exp_notes').value = data.notes;
        } else {
            document.getElementById('modalTitle').innerText = "إضافة مصروف جديد";
            document.getElementById('exp_id').value = "";
            document.getElementById('exp_date').value = new Date().toISOString().split('T')[0];
        }
        modal.showModal();
    }

    function confirmDelete(id) {
        if (confirm("هل أنت متأكد من حذف هذا المصروف؟")) { window.location.href = "delete_expense.php?id=" + id; }
    }
</script>

</body>
</html>