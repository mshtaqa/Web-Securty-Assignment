<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إجمالي الأرباح والخسائر - نظام توفير</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --profit: #27ae60; --loss: #e74c3c; --dark: #1a2a6c; --bg: #f4f7f6; }
        body { font-family: 'Cairo', sans-serif; background-color: var(--bg); margin: 0; }
        
        #sidebar { position: fixed; top: 0; right: -320px; width: 320px; height: 100vh; z-index: 2000; transition: 0.5s; background: white; box-shadow: -10px 0 25px rgba(0,0,0,0.2); }
        #sidebar.active { right: 0; }
        .side-header { background: linear-gradient(135px, #1a2a6c, #b21f1f); padding: 30px; text-align: center; color: white; }
        #overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: none; z-index: 1500; }

        .top-nav {
            background: white; padding: 15px 30px; display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
        }
        .back-link { text-decoration: none; color: var(--dark); display: flex; align-items: center; gap: 8px; font-weight: bold; }
        .menu-trigger { background: var(--dark); color: white; border: none; padding: 8px 15px; border-radius: 8px; cursor: pointer; }

        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }

        .report-card { background: white; border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .pnl-header { text-align: center; margin-bottom: 40px; }
        
        .net-result { background: #f8fdfa; padding: 25px; border-radius: 15px; text-align: center; border: 1px solid #d4edda; margin-bottom: 30px; }
        .amount { font-size: 38px; font-weight: 800; color: var(--profit); margin: 10px 0; }
        
        .pnl-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .data-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f1f1f1; }
        .total-row { font-weight: bold; background: #fcfcfc; padding: 12px 5px; border-top: 2px solid #eee; }

        @media (max-width: 768px) { .pnl-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<div id="overlay"></div>

<div id="sidebar">
    <div class="side-header">
        <h3>نظام توفير المحاسبي</h3>
    </div>
    <div class="sidebar-content">
        <ul style="list-style:none; padding:20px 0;">
            <li><a href="../main/index.php" style="display:block; padding:15px; color:#333; text-decoration:none; border-bottom:1px solid #eee;">🏠 الرئيسية</a></li>

            <li><a href="../Reports.php" style="display:block; padding:15px; color:#333; text-decoration:none;">📊 مركز التقارير</a></li>
            <li><a href="Daily_Sales.php" style="display:block; padding:15px; color:#333; text-decoration:none;">📅 مبيعات اليوم</a></li>
            <hr>
            <li><a href="Logout.php" style="display:block; padding:15px; color:#d9534f; text-decoration:none;">🚪 تسجيل خروج</a></li>
        </ul>
    </div>
</div>

<nav class="top-nav">
    <a href="Reports.php" class="back-link">🔙 العودة لمركز التقارير</a>
    <button class="menu-trigger" id="toggle-sidebar">☰ القائمة</button>
</nav>

<div class="container">
    <div class="report-card">
        <div class="pnl-header">
            <h1 style="margin:0; color: var(--dark);">📉 قائمة الأرباح والخسائر الشاملة</h1>
            <p style="color: #666;">الفترة المالية: يناير - فبراير 2026</p>
        </div>

        <div class="net-result">
            <h2 style="font-size: 16px; color: #555;">الربح الصافي (بعد الضرائب)</h2>
            <div class="amount">+ 450,200.00 ريال</div>
            <div style="color: var(--profit); font-size: 14px;">نسبة نمو الأرباح: +5.4% عن الشهر السابق</div>
        </div>

        

        <div class="pnl-grid">
            <div>
                <h3 style="color: var(--profit); border-bottom: 2px solid var(--profit); padding-bottom: 10px;">📥 الإيرادات</h3>
                <div class="data-row"><span>مبيعات المنتجات</span><span>2,000,000</span></div>
                <div class="data-row"><span>خدمات الصيانة</span><span>150,000</span></div>
                <div class="total-row"><span>إجمالي الدخل</span><span class="val-plus">2,150,000</span></div>
            </div>

            <div>
                <h3 style="color: var(--loss); border-bottom: 2px solid var(--loss); padding-bottom: 10px;">📤 التكاليف</h3>
                <div class="data-row"><span>تكلفة المخزون</span><span>1,400,000</span></div>
                <div class="data-row"><span>مصاريف تشغيلية</span><span>300,000</span></div>
                <div class="total-row"><span>إجمالي المصاريف</span><span class="val-minus">1,700,000</span></div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 50px;">
            <button onclick="window.print()" style="background:#eee; border:none; padding:10px 20px; border-radius:8px; cursor:pointer;">🖨️ طباعة نسخة رسمية</button>
        </div>
    </div>
</div>

<script>
    const sideBtn = document.getElementById('toggle-sidebar');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    sideBtn.onclick = () => { sidebar.classList.add('active'); overlay.style.display = 'block'; };
    overlay.onclick = () => { sidebar.classList.remove('active'); overlay.style.display = 'none'; };
</script>

</body>
</html>