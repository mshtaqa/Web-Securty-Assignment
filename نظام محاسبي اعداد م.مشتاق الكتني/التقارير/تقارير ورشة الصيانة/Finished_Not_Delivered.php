<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>أجهزة منجزة لم تُسلم - نظام توفير</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --success: #2ecc71; --warning: #f1c40f; --danger: #e74c3c; --dark: #34495e; --bg: #f4f7f6; }
        body { font-family: 'Cairo', sans-serif; background-color: var(--bg); margin: 0; }

        .top-nav {
            background: white; padding: 15px 30px; display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
        }
        .back-link { text-decoration: none; color: var(--dark); font-weight: bold; }

        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }

        .storage-alert { 
            background: #fff3e0; border-right: 6px solid var(--warning); padding: 15px 25px; 
            border-radius: 10px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center;
        }
        .report-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 15px; text-align: right; color: var(--dark); font-size: 14px; border-bottom: 2px solid #eee; }
        td { padding: 15px; border-bottom: 1px solid #f1f1f1; font-size: 13px; }

        .ready-badge { background: #e8f5e9; color: var(--success); padding: 4px 10px; border-radius: 5px; font-weight: bold; font-size: 11px; }
        .wait-time { color: var(--danger); font-weight: bold; font-size: 12px; }
        .price-tag { font-weight: 800; color: var(--dark); }

        .btn-call { background: var(--success); color: white; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 12px; }
        .btn-deliver { background: var(--dark); color: white; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; font-size: 12px; }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="Maintenance_Receive_Report.php" class="back-link">🔙 العودة للصيانة</a>
    <h2 style="margin:0; font-size: 18px; color: var(--success);">✅ أجهزة جاهزة بانتظار العميل</h2>
    <button onclick="window.print()" style="padding: 8px 15px; border-radius: 5px; border: 1px solid #ddd; background: white; cursor: pointer;">🖨️ طباعة القائمة</button>
</nav>

<div class="container">
    <div class="storage-alert">
        <div>
            <strong>تنبيه المستودع:</strong> هناك 15 جهازاً تجاوزت مدة بقائها بعد الصيانة 7 أيام.
        </div>
        <div style="font-size: 14px; color: #666;">إجمالي المبالغ المجمدة: <strong>145,000 ريال</strong></div>
    </div>

    <div class="report-card">
        <table>
            <thead>
                <tr>
                    <th>رقم الكرت</th>
                    <th>العميل وهاتفه</th>
                    <th>نوع الجهاز</th>
                    <th>تاريخ الإنجاز</th>
                    <th>مدة الانتظار</th>
                    <th>تكلفة الصيانة</th>
                    <th>الإجراء</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>#JOB-488</strong></td>
                    <td>عبدالله علي<br><small>777123456</small></td>
                    <td>PlayStation 5</td>
                    <td>2026-01-25</td>
                    <td class="wait-time">10 أيام</td>
                    <td class="price-tag">25,000 ريال</td>
                    <td>
                        <a href="tel:777123456" class="btn-call">📞 اتصال</a>
                        <button class="btn-deliver">📦 تسليم</button>
                    </td>
                </tr>
                <tr>
                    <td><strong>#JOB-495</strong></td>
                    <td>سارة عمر<br><small>770000111</small></td>
                    <td>iPad Air 4</td>
                    <td>2026-02-01</td>
                    <td style="color: var(--warning); font-weight: bold;">3 أيام</td>
                    <td class="price-tag">18,000 ريال</td>
                    <td>
                        <button class="btn-call">📞 اتصال</button>
                        <button class="btn-deliver">📦 تسليم</button>
                    </td>
                </tr>
                <tr style="background: #fafafa; font-weight: bold;">
                    <td colspan="5" style="text-align: left;">إجمالي المستحقات المتوقعة عند التسليم:</td>
                    <td colspan="2" style="color: var(--success); font-size: 18px;">43,000 ريال</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>