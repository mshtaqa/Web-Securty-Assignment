<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التقارير الذكية - نظام توفير</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #00d2ff;
            --secondary: #3a7bd5;
            --dark: #2c3e50;
            --light: #f8f9fa;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f0f4f8;
            margin: 0; padding: 0;
            color: var(--dark);
        }

        #sidebar { position: fixed; top: 0; right: -320px; width: 320px; height: 100vh; z-index: 2000; transition: 0.5s; background: white; box-shadow: -10px 0 25px rgba(0,0,0,0.2); }
        #sidebar.active { right: 0; }
        .side-header { background: linear-gradient(135px, #1a2a6c, #b21f1f); padding: 30px; text-align: center; color: white; }
        #overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: none; z-index: 1500; }
        #toggle-button { position: fixed; top: 20px; right: 20px; z-index: 2100; background: white; border: none; width: 50px; height: 50px; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.1); font-size: 24px; }

        .container { max-width: 900px; margin: 80px auto 40px; padding: 0 20px; }

        .report-header {
            background: linear-gradient(135px, var(--primary), var(--secondary));
            color: white; padding: 30px; border-radius: 20px;
            text-align: center; box-shadow: 0 10px 20px rgba(58, 123, 213, 0.2);
            margin-bottom: 30px;
        }

        .filter-card {
            background: white; padding: 20px; border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 25px;
        }
        .date-inputs { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px; }
        .date-inputs div { display: flex; flex-direction: column; }
        input[type="date"] {
            padding: 10px; border: 1px solid #ddd; border-radius: 8px;
            font-family: 'Cairo'; margin-top: 5px;
        }

        .period-selector { display: flex; justify-content: space-around; background: #eee; padding: 5px; border-radius: 10px; }
        .period-selector label { flex: 1; text-align: center; padding: 8px; cursor: pointer; border-radius: 8px; transition: 0.3s; }
        .period-selector input { display: none; }
        .period-selector input:checked + label { background: var(--secondary); color: white; }

        .report-group { background: white; border-radius: 12px; margin-bottom: 10px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.03); border-right: 5px solid var(--secondary); }
        .group-title {
            padding: 18px 25px; cursor: pointer; display: flex; justify-content: space-between; align-items: center;
            font-weight: bold; font-size: 17px; transition: 0.3s;
        }
        .group-title:hover { background: #fcfcfc; }
        .group-title i { font-size: 12px; transition: 0.3s; }
        
        .report-list { display: none; background: #fdfdfd; padding: 10px 20px; border-top: 1px solid #eee; }
        .report-list a {
            display: block; padding: 12px 15px; color: #555; text-decoration: none;
            border-bottom: 1px solid #f5f5f5; font-size: 14px; transition: 0.2s;
        }
        .report-list a:last-child { border-bottom: none; }
        .report-list a:hover { color: var(--secondary); padding-right: 25px; background: #f0f7ff; border-radius: 5px; }

        .active-group .report-list { display: block; }
        .active-group .group-title i { transform: rotate(180deg); }
    </style>
</head>
<body>

<button id="toggle-button">☰</button>
<div id="overlay"></div>

<div id="sidebar">
    <div class="side-header">
        <img src="img/shaar.png" style="width:70px; border-radius:50%;" alt="Logo">
        <h3>نظام توفير</h3>
    </div>
    <div class="sidebar-content">
        <ul style="list-style:none; padding:20px 0;">
            <li><a href="../main/index.php" style="display:block; padding:15px; color:#333; text-decoration:none;">🏠 الرئيسية</a></li>
            <li><a href="Reports.php" style="display:block; padding:15px; color:var(--secondary); background:#f0f7ff; text-decoration:none; font-weight:bold;">📊 التقارير</a></li>
            <li><a href="Logout.php" style="display:block; padding:15px; color:#d9534f; text-decoration:none;">🚪 خروج</a></li>
        </ul>
    </div>
</div>

<div class="container">
    <div class="report-header" style="color: #20adff;" >
        <h2 style="margin:0;">📊 مركز التقارير الذكي</h2>
        <p style="margin:10px 0 0; opacity:0.9;">استعرض وحلل بياناتك المالية في لحظات</p>
    </div>

    <div class="filter-card">
        <div class="date-inputs">
            <div><label>من تاريخ:</label><input type="date" value="2026-01-01"></div>
            <div><label>إلى تاريخ:</label><input type="date" value="2026-12-31"></div>
        </div>
        <div class="period-selector">
            <input type="radio" name="p" id="d" checked><label for="d">يومي</label>
            <input type="radio" name="p" id="m"><label for="m">شهري</label>
            <input type="radio" name="p" id="y"><label for="y">سنوي</label>
            <input type="radio" name="p" id="a"><label for="a">الكل</label>
        </div>
    </div>

    
    <div class="reports-accordion">
        
        <div class="report-group">
            <div class="group-title" onclick="toggleGroup(this)">
                <span>🛒 تقارير المبيعات والأرباح</span>
                <i>▼</i>
            </div>
            <div class="report-list">
                <a href="تقارير_المبيعات\Daily_Sales_Report.php">📈 تقارير المبيعات اليومية</a>
                <a href="تقارير_المبيعات\Total_Profit_Loss.php">💰 تقارير الأرباح والخسائر - إجمالي</a>
                <a href="تقارير_المبيعات\Product_Profits.php">📦 أرباح المبيعات حسب المنتج</a>
                <a href="تقارير_المبيعات\Customer_Sales_Report.php">👥 تقارير المبيعات حسب العميل</a>
            </div>
        </div>

        <div class="report-group">
            <div class="group-title" onclick="toggleGroup(this)">
                <span>📦 تقارير المخازن والجرد</span>
                <i>▼</i>
            </div>
            <div class="report-list">
                <a href="تقارير المخازن والجرد\Inventory_Report.php">📋 جرد المخزون الحالي</a>
                <a href="تقارير المخازن والجرد\Low_Stock_Alert.php">⚠️ منتجات وصلت للحد الأدنى</a>
                <a href="تقارير المخازن والجرد\Stock_Movement.php">🔄 حركة الأصناف (وارد/منصرف)</a>
                <a href="تقارير المخازن والجرد\Expiry_Report.php">📅 تقارير تاريخ الانتهاء</a>
            </div>
        </div>

        <div class="report-group">
            <div class="group-title" onclick="toggleGroup(this)">
                <span>💳 التقارير المالية والصناديق</span>
                <i>▼</i>
            </div>
            <div class="report-list">
                <a href="التقارير المالية والصناديق/Cash_Flow_Report.php">🏧 كشف حركة الصندوق الرئيسي</a>
                <a href="التقارير المالية والصناديق/Bank_Accounts_Report.php">🏦 تقارير الحسابات البنكية</a>
                <a href="التقارير المالية والصناديق/Expenses_Log.php">💸 سجل المصروفات العمومية</a>
                <a href="التقارير المالية والصناديق/VAT_Report.php">🧾 الإقرار الضريبي والقيمة المضافة</a>
            </div>
        </div>

        <div class="report-group">
            <div class="group-title" onclick="toggleGroup(this)">
                <span>🔧 تقارير ورشة الصيانة</span>
                <i>▼</i>
            </div>
            <div class="report-list">
                <a href="تقارير ورشة الصيانة/Maintenance_Receive_Report.php">🛠️ تقارير استلام الأجهزة</a>
                <a href="تقارير ورشة الصيانة/Finished_Not_Delivered.php">✅ الأجهزة المنجزة وغير المستلمة</a>
                <a href="تقارير ورشة الصيانة/Maintenance_Profit.php">💵 صافي ربح قسم الصيانة</a>
            </div>
        </div>

    </div>
</div>

<script>
    const btn = document.getElementById('toggle-button');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    btn.onclick = () => { sidebar.classList.toggle('active'); overlay.style.display = 'block'; };
    overlay.onclick = () => { sidebar.classList.remove('active'); overlay.style.display = 'none'; };

    function toggleGroup(element) {
        const group = element.parentElement;
        const isActive = group.classList.contains('active-group');
        
        document.querySelectorAll('.report-group').forEach(g => g.classList.remove('active-group'));
        
        if (!isActive) {
            group.classList.add('active-group');
        }
    }
</script>

</body>
</html>