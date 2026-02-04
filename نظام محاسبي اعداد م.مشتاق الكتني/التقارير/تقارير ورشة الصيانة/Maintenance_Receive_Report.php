<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقرير استلام أجهزة - ورشة توفير</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --repair-blue: #34495e; --action-orange: #f39c12; --bg: #f7f9fc; }
        body { font-family: 'Cairo', sans-serif; background-color: var(--bg); margin: 0; }

        .top-nav {
            background: white; padding: 15px 30px; display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
        }
        .back-link { text-decoration: none; color: var(--repair-blue); font-weight: bold; }

        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }

        /* كروت الإحصائيات */
        .repair-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-box { background: white; padding: 20px; border-radius: 12px; text-align: center; border-bottom: 4px solid var(--action-orange); box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .stat-box h4 { margin: 0; color: #7f8c8d; font-size: 14px; }
        .stat-box p { margin: 10px 0 0; font-size: 22px; font-weight: bold; color: var(--repair-blue); }

        /* جدول الاستلام */
        .table-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f1f5f9; padding: 15px; text-align: right; color: #475569; font-size: 14px; }
        td { padding: 15px; border-bottom: 1px solid #f1f1f1; font-size: 13px; vertical-align: top; }

        .device-info { font-weight: bold; color: #2c3e50; }
        .serial { font-family: monospace; color: #e67e22; font-size: 12px; }
        
        /* أوسمة الحالة */
        .status-badge { padding: 4px 10px; border-radius: 5px; font-size: 11px; font-weight: bold; }
        .status-new { background: #e0f2fe; color: #0369a1; } /* مستلم جديد */
        .status-check { background: #fef3c7; color: #92400e; } /* قيد الفحص */

        .btn-print-receipt { background: #eee; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-family: 'Cairo'; font-size: 11px; }
        .btn-print-receipt:hover { background: #ddd; }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="../Reports.php" class="back-link">🔙 العودة للتقارير</a>
    <h2 style="margin:0; font-size: 18px; color: var(--repair-blue);">🛠️ تقرير استلام أجهزة الصيانة</h2>
    <button style="background: var(--action-orange); color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; font-family: 'Cairo';">➕ استلام جهاز جديد</button>
</nav>

<div class="container">
    <div class="repair-stats">
        <div class="stat-box"><h4>أجهزة مستلمة اليوم</h4><p>12 جهاز</p></div>
        <div class="stat-box" style="border-bottom-color: #3498db;"><h4>قيد الفحص الآن</h4><p>5 أجهزة</p></div>
        <div class="stat-box" style="border-bottom-color: #27ae60;"><h4>جاهزة للتسليم</h4><p>8 أجهزة</p></div>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>تاريخ الاستلام</th>
                    <th>رقم الكرت</th>
                    <th>العميل والجهاز</th>
                    <th>وصف العطل (إفادة العميل)</th>
                    <th>الملحقات المستلمة</th>
                    <th>الحالة</th>
                    <th>الإجراء</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>2026-02-04<br><small>10:00 ص</small></td>
                    <td><strong>#JOB-501</strong></td>
                    <td>
                        <span class="device-info">محمد أحمد</span><br>
                        <span>iPhone 14 Pro Max</span><br>
                        <span class="serial">SN: DX3004455KK</span>
                    </td>
                    <td style="max-width: 200px;">شاشة مكسورة + الجهاز لا يشحن</td>
                    <td>بدون ملحقات</td>
                    <td><span class="status-badge status-new">مستلم جديد</span></td>
                    <td><button class="btn-print-receipt">🖨️ طباعة تذكرة</button></td>
                </tr>
                <tr>
                    <td>2026-02-04<br><small>11:30 ص</small></td>
                    <td><strong>#JOB-502</strong></td>
                    <td>
                        <span class="device-info">شركة السلام</span><br>
                        <span>Laptop Dell G15</span><br>
                        <span class="serial">Service Tag: 778899</span>
                    </td>
                    <td style="max-width: 200px;">تحديث نظام + تنظيف مروحة التبريد</td>
                    <td>شاحن أصلي + حقيبة</td>
                    <td><span class="status-badge status-check">قيد الفحص</span></td>
                    <td><button class="btn-print-receipt">🖨️ طباعة تذكرة</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>