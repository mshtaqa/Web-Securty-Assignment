<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: Login.php");
    exit;
}

$accounts = [
    ['id' => 1, 'name' => 'الصندوق الرئيسي', 'type' => 'صندوق', 'currency' => 'ريال يمني', 'balance' => 5000000, 'status' => 'نشط'],
    ['id' => 2, 'name' => 'بنك التضامن الإسلامي', 'type' => 'بنك', 'currency' => 'دولار', 'balance' => 12500, 'status' => 'نشط'],
    ['id' => 3, 'name' => 'صندوق المبيعات اليومية', 'type' => 'صندوق', 'currency' => 'ريال سعودي', 'balance' => 45000, 'status' => 'نشط'],
    ['id' => 4, 'name' => 'بنك الكريمي', 'type' => 'بنك', 'currency' => 'ريال يمني', 'balance' => 1200000, 'status' => 'متوقف'],
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الصناديق والبنوك - نظام توفير</title>
    <link rel="stylesheet" href="indexss10.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f0f2f5; margin: 0; }
        
        #sidebar { position: fixed; top: 0; right: -320px; width: 320px; height: 100vh; z-index: 2000; transition: 0.5s; background: white; box-shadow: -10px 0 25px rgba(0,0,0,0.2); }
        #sidebar.active { right: 0; }
        .side-header { background: linear-gradient(135px, #0f2027, #203a43, #2c5364); padding: 30px; text-align: center; color: white; }
        #overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: none; z-index: 1500; }
        #toggle-button { position: fixed; top: 20px; right: 20px; z-index: 2100; background: white; border: none; width: 50px; height: 50px; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.1); font-size: 24px; }

        .container { padding: 30px; margin-top: 60px; }
        .page-header {
            background: linear-gradient(135px, #11998e, #38ef7d);
            color: white; padding: 25px; border-radius: 15px;
            display: flex; justify-content: space-between; align-items: center;
        }
        
        .balance-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 25px; }
        .card { background: white; padding: 20px; border-radius: 15px; display: flex; align-items: center; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .card-icon { width: 50px; height: 50px; background: #e8f5e9; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-left: 15px; }

        .table-card { background: white; padding: 20px; border-radius: 15px; margin-top: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 15px; text-align: right; color: #555; }
        td { padding: 15px; border-bottom: 1px solid #eee; }

        .status-badge { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .status-active { background: #e8f5e9; color: #2e7d32; }
        .status-inactive { background: #ffebee; color: #c62828; }

        .btn { padding: 8px 18px; border: none; border-radius: 8px; cursor: pointer; font-family: 'Cairo'; }
        .btn-add { background: #2c5364; color: white; }
        
        dialog { border: none; border-radius: 15px; width: 400px; padding: 0; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .dialog-header { background: #11998e; color: white; padding: 15px; text-align: center; }
        .dialog-body { padding: 20px; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
    </style>
</head>
<body>

<button id="toggle-button">☰</button>
<div id="overlay"></div>

<div id="sidebar">
  <div class="side-header">
      <img src="img/shaar.png" style="width:80px; border-radius:50%;">
      <h3>نظام توفير المحاسبي</h3>
  </div>
  <div class="sidebar-content">
      <ul style="list-style:none; padding:0;">
                <li><a href="../main/index.php" style="display:block; padding:15px; color:#333; text-decoration:none; border-bottom:1px solid #eee;">🏠 الرئيسية</a></li>
        <li><a href="../المخازن/Stores.php" style="display:block; padding:15px; color:#333; text-decoration:none; border-bottom:1px solid #eee;">📦 المخازن</a></li>
        <li><a href="../المصروفات/Expenses.php" style="display:block; padding:15px; color:#333; text-decoration:none; border-bottom:1px solid #eee;">💸 المصروفات</a></li>
        <li><a href="../الطلبات/index.php" style="display:block; padding:15px; color:#333; text-decoration:none; border-bottom:1px solid #eee;">📝 المصروفات</a></li>
        <li><a href="../الاصول/Assets.php" style="display:block; padding:15px; color:#b21f1f; background:#f9f9f9; text-decoration:none; border-bottom:1px solid #eee;">🏛️ إدارة الأصول</a></li>
        <li><a href="Funds.php" style="display:block; padding:15px; color:#11998e; background:#f0f9f8; text-decoration:none; border-bottom:1px solid #eee; font-weight:bold;">🏦 الصناديق والبنوك</a></li>
      </ul>
  </div>
</div>

<div class="container">
    <div class="page-header" style="background: #9efbb3;">
        <div>
            <h2 style="margin:0;">🏦 إدارة الصناديق والحسابات البنكية</h2>
            <p style="margin:5px 0 0; opacity: 0.9;">متابعة السيولة النقدية والأرصدة البنكية اللحظية</p>
        </div>
        <button class="btn btn-add" onclick="openFundModal()">+ إضافة حساب/صندوق</button>
    </div>

    

    <div class="balance-cards">
        <div class="card">
            <div class="card-icon">💵</div>
            <div><h4 style="margin:0; color:#777;">إجمالي النقد (صناديق)</h4><p style="margin:5px 0 0; font-weight:bold; font-size:18px;">5,045,000 ريال</p></div>
        </div>
        <div class="card">
            <div class="card-icon" style="background:#e3f2fd;">🏦</div>
            <div><h4 style="margin:0; color:#777;">إجمالي البنوك</h4><p style="margin:5px 0 0; font-weight:bold; font-size:18px;">12,500 دولار</p></div>
        </div>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>اسم الحساب</th>
                    <th>النوع</th>
                    <th>العملة</th>
                    <th>الرصيد المتاح</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($accounts as $acc): ?>
                <tr>
                    <td><strong><?php echo $acc['name']; ?></strong></td>
                    <td><?php echo $acc['type']; ?></td>
                    <td><?php echo $acc['currency']; ?></td>
                    <td style="font-weight:bold; color:#2c5364;"><?php echo number_format($acc['balance'], 2); ?></td>
                    <td>
                        <span class="status-badge <?php echo ($acc['status'] == 'نشط') ? 'status-active' : 'status-inactive'; ?>">
                            <?php echo $acc['status']; ?>
                        </span>
                    </td>
                    <td>
                        <button class="btn" style="background:#ffc107;" onclick='openFundModal(<?php echo json_encode($acc); ?>)'>تعديل</button>
                        <button class="btn" style="background:#e0e0e0;" onclick="alert('سجل الحركات')">📜</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<dialog id="fundModal">
    <div class="dialog-header"><h3 id="modalTitle" style="margin:0;">إضافة حساب جديد</h3></div>
    <form class="dialog-body" method="POST" action="save_fund.php">
        <input type="hidden" name="id" id="fund_id">
        
        <label>اسم الصندوق أو البنك:</label>
        <input type="text" name="name" id="fund_name" placeholder="مثال: الصندوق الرئيسي" required>
        
        <label>النوع:</label>
        <select name="type" id="fund_type">
            <option>صندوق</option><option>بنك</option><option>محفظة إلكترونية</option>
        </select>
        
        <label>العملة:</label>
        <select name="currency" id="fund_currency">
            <option>ريال يمني</option><option>ريال سعودي</option><option>دولار</option>
        </select>
        
        <label>رصيد الافتتاح:</label>
        <input type="number" name="balance" id="fund_balance" value="0">

        <div style="display:flex; gap:10px; margin-top:15px;">
            <button type="submit" class="btn btn-add" style="flex:1;">حفظ الحساب</button>
            <button type="button" class="btn" style="background:#eee; flex:1;" onclick="document.getElementById('fundModal').close()">إلغاء</button>
        </div>
    </form>
</dialog>

<script>
    const btn = document.getElementById('toggle-button');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    btn.onclick = () => { sidebar.classList.toggle('active'); overlay.style.display = 'block'; };
    overlay.onclick = () => { sidebar.classList.remove('active'); overlay.style.display = 'none'; };

    function openFundModal(data = null) {
        const modal = document.getElementById('fundModal');
        if (data) {
            document.getElementById('modalTitle').innerText = "تعديل بيانات الحساب";
            document.getElementById('fund_id').value = data.id;
            document.getElementById('fund_name').value = data.name;
            document.getElementById('fund_type').value = data.type;
            document.getElementById('fund_currency').value = data.currency;
            document.getElementById('fund_balance').value = data.balance;
        } else {
            document.getElementById('modalTitle').innerText = "إضافة حساب مالي جديد";
            document.getElementById('fund_id').value = "";
            document.getElementById('fund_name').value = "";
        }
        modal.showModal();
    }
</script>
</body>
</html>