<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: Login.php");
    exit;
}

// بيانات تجريبية للأصول
$assets = [
    ['id' => 1, 'name' => 'سيارة توزيع تويوتا', 'type' => 'أصول ثابتة', 'purchase_date' => '2024-01-10', 'value' => 15000, 'depreciation' => '10%', 'current_value' => 13500],
    ['id' => 2, 'name' => 'أجهزة كمبيوتر لابتوب', 'type' => 'أدوات مكتبية', 'purchase_date' => '2025-05-15', 'value' => 3000, 'depreciation' => '20%', 'current_value' => 2400],
    ['id' => 3, 'name' => 'مبنى المستودع الرئيسي', 'type' => 'عقارات', 'purchase_date' => '2023-08-20', 'value' => 100000, 'depreciation' => '2%', 'current_value' => 98000],
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الأصول - نظام توفير</title>
    <link rel="stylesheet" href="indexss10.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f4f7f6; margin: 0; }
        
        /* القائمة الجانبية (نفس التصميم الموحد) */
        #sidebar { position: fixed; top: 0; right: -320px; width: 320px; height: 100vh; z-index: 2000; transition: 0.5s; background: white; box-shadow: -10px 0 25px rgba(0,0,0,0.2); }
        #sidebar.active { right: 0; }
        .side-header { background: linear-gradient(135px, #1a2a6c, #b21f1f); padding: 30px; text-align: center; color: white; }
        #overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: none; z-index: 1500; }
        #toggle-button { position: fixed; top: 20px; right: 20px; z-index: 2100; background: white; border: none; width: 50px; height: 50px; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.1); font-size: 24px; }

        /* محتوى الصفحة */
        .container { padding: 30px; margin-top: 60px; }
        .page-header {
            background: linear-gradient(135px, #2c3e50, #000000);
            color: white; padding: 25px; border-radius: 15px;
            display: flex; justify-content: space-between; align-items: center;
        }
        
        /* بطاقات الملخص */
        .asset-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px; }
        .stat-box { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); text-align: center; border-bottom: 4px solid #1a2a6c; }

        .table-card { background: white; padding: 20px; border-radius: 15px; margin-top: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 15px; text-align: right; }
        td { padding: 15px; border-bottom: 1px solid #eee; }

        .btn { padding: 8px 18px; border: none; border-radius: 8px; cursor: pointer; font-family: 'Cairo'; }
        .btn-add { background: #28a745; color: white; }
        .btn-edit { background: #ffc107; }
        .btn-delete { background: #dc3545; color: white; }
        
        dialog { border: none; border-radius: 15px; width: 450px; padding: 0; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .dialog-header { background: #2c3e50; color: white; padding: 15px; text-align: center; }
        .dialog-body { padding: 20px; }
        input, select { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
    </style>
</head>
<body>

<button id="toggle-button">☰</button>
<div id="overlay"></div>

<div id="sidebar">
  <div class="side-header">
      <img src="img/shaar.png" style="width:80px; border-radius:50%;">
      <h3>نظام توفير</h3>
  </div>
  <div class="sidebar-content">
      <ul style="list-style:none; padding:0;">
        <li><a href="../main/index.php" style="display:block; padding:15px; color:#333; text-decoration:none; border-bottom:1px solid #eee;">🏠 الرئيسية</a></li>
        <li><a href="../المخازن/Stores.php" style="display:block; padding:15px; color:#333; text-decoration:none; border-bottom:1px solid #eee;">📦 المخازن</a></li>
        <li><a href="../المصروفات/Expenses.php" style="display:block; padding:15px; color:#333; text-decoration:none; border-bottom:1px solid #eee;">💸 المصروفات</a></li>
        <li><a href="../الطلبات/index.php" style="display:block; padding:15px; color:#333; text-decoration:none; border-bottom:1px solid #eee;">📝 المصروفات</a></li>
        <li><a href="Assets.php" style="display:block; padding:15px; color:#b21f1f; background:#f9f9f9; text-decoration:none; border-bottom:1px solid #eee;">🏛️ إدارة الأصول</a></li>
      </ul>
  </div>
</div>

<div class="container">
    <div class="page-header" style="background: #97ffaf;">
        <div >
            <h2 style="margin:0;">🏛️ سجل الأصول والممتلكات</h2>
            <p style="margin:5px 0 0; opacity: 0.8;">متابعة الأصول الثابتة والمتداولة وإهلاكها</p>
        </div>
        <button class="btn btn-add" onclick="openAssetModal()">+ إضافة أصل جديد</button>
    </div>

    

    <div class="asset-stats">
        <div class="stat-box"><h3>إجمالي قيمة الأصول</h3><p style="font-size:20px; font-weight:bold; color:#1a2a6c;">118,000 $</p></div>
        <div class="stat-box"><h3>صافي القيمة الحالية</h3><p style="font-size:20px; font-weight:bold; color:#28a745;">113,900 $</p></div>
        <div class="stat-box"><h3>عدد الأصول</h3><p style="font-size:20px; font-weight:bold; color:#d32f2f;">12</p></div>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>اسم الأصل</th>
                    <th>النوع</th>
                    <th>تاريخ الشراء</th>
                    <th>قيمة الشراء</th>
                    <th>الإهلاك</th>
                    <th>القيمة الحالية</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($assets as $asset): ?>
                <tr>
                    <td><strong><?php echo $asset['name']; ?></strong></td>
                    <td><?php echo $asset['type']; ?></td>
                    <td><?php echo $asset['purchase_date']; ?></td>
                    <td><?php echo number_format($asset['value'], 2); ?></td>
                    <td style="color:#d32f2f;"><?php echo $asset['depreciation']; ?></td>
                    <td style="font-weight:bold; color:#28a745;"><?php echo number_format($asset['current_value'], 2); ?></td>
                    <td>
                        <button class="btn btn-edit" onclick='openAssetModal(<?php echo json_encode($asset); ?>)'>تعديل</button>
                        <button class="btn btn-delete" onclick="confirmDelete(<?php echo $asset['id']; ?>)">حذف</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<dialog id="assetModal">
    <div class="dialog-header"><h3 id="modalTitle" style="margin:0;">إضافة أصل</h3></div>
    <form class="dialog-body" method="POST" action="save_asset.php">
        <input type="hidden" name="id" id="asset_id">
        <label>اسم الأصل:</label>
        <input type="text" name="name" id="asset_name" required>
        
        <label>نوع الأصل:</label>
        <select name="type" id="asset_type">
            <option>أصول ثابتة</option><option>عقارات</option><option>سيارات</option><option>أدوات مكتبية</option>
        </select>
        
        <label>تاريخ الشراء:</label>
        <input type="date" name="purchase_date" id="asset_date" required>
        
        <label>قيمة الشراء:</label>
        <input type="number" name="value" id="asset_value" required>

        <label>نسبة الإهلاك السنوي (%):</label>
        <input type="text" name="depreciation" id="asset_dep" placeholder="مثلاً 10%">

        <div style="display:flex; gap:10px; margin-top:15px;">
            <button type="submit" class="btn btn-add" style="flex:1;">حفظ الأصل</button>
            <button type="button" class="btn btn-delete" style="flex:1;" onclick="document.getElementById('assetModal').close()">إلغاء</button>
        </div>
    </form>
</dialog>

<script>
    const btn = document.getElementById('toggle-button');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    btn.onclick = () => { sidebar.classList.toggle('active'); overlay.style.display = 'block'; };
    overlay.onclick = () => { sidebar.classList.remove('active'); overlay.style.display = 'none'; };

    function openAssetModal(data = null) {
        const modal = document.getElementById('assetModal');
        if (data) {
            document.getElementById('modalTitle').innerText = "تعديل بيانات الأصل";
            document.getElementById('asset_id').value = data.id;
            document.getElementById('asset_name').value = data.name;
            document.getElementById('asset_type').value = data.type;
            document.getElementById('asset_date').value = data.purchase_date;
            document.getElementById('asset_value').value = data.value;
            document.getElementById('asset_dep').value = data.depreciation;
        } else {
            document.getElementById('modalTitle').innerText = "إضافة أصل جديد";
            document.getElementById('asset_id').value = "";
            document.getElementById('asset_name').value = "";
        }
        modal.showModal();
    }

    function confirmDelete(id) {
        if (confirm("هل أنت متأكد من حذف هذا الأصل من السجلات؟")) {
            window.location.href = "delete_asset.php?id=" + id;
        }
    }
</script>
</body>
</html>