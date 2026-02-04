<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقرير صلاحية المنتجات - نظام توفير</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --expired: #c62828; --critical: #e67e22; --safe: #27ae60; --bg: #f4f7f6; }
        body { font-family: 'Cairo', sans-serif; background-color: var(--bg); margin: 0; }

        .top-nav {
            background: white; padding: 15px 30px; display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
        }
        .back-link { text-decoration: none; color: #2c3e50; font-weight: bold; }

        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }

        /* كروت التلخيص */
        .expiry-summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 12px; border-right: 5px solid #ddd; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .stat-card.danger { border-right-color: var(--expired); }
        .stat-card.warning { border-right-color: var(--critical); }

        /* جدول البيانات */
        .table-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 15px; text-align: right; color: #34495e; border-bottom: 2px solid #eee; }
        td { padding: 12px 15px; border-bottom: 1px solid #f1f1f1; font-size: 14px; }

        /* مؤشرات الحالة */
        .status-tag { padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: bold; }
        .status-expired { background: #ffebee; color: var(--expired); }
        .status-near { background: #fff3e0; color: var(--critical); }
        .status-safe { background: #e8f5e9; color: var(--safe); }

        .days-left { font-weight: bold; font-size: 13px; }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="Inventory_Report.php" class="back-link">🔙 العودة للمخازن</a>
    <h2 style="margin:0; font-size: 18px; color: var(--expired);">⏳ تقرير رقابة تواريخ الانتهاء</h2>
    <button onclick="window.print()" style="padding: 8px 15px; cursor: pointer; border-radius: 5px; background: #2c3e50; color: white; border: none;">🖨️ تصدير التقرير</button>
</nav>

<div class="container">
    <div class="expiry-summary">
        <div class="stat-card danger">
            <h4 style="margin:0; color:#7f8c8d;">منتجات منتهية فعلياً</h4>
            <p style="font-size: 24px; font-weight: bold; margin:10px 0; color: var(--expired);">14 صنف</p>
        </div>
        <div class="stat-card warning">
            <h4 style="margin:0; color:#7f8c8d;">تنتهي خلال أقل من 30 يوم</h4>
            <p style="font-size: 24px; font-weight: bold; margin:10px 0; color: var(--critical);">28 صنف</p>
        </div>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>اسم المنتج</th>
                    <th>رقم الدفعة (Batch)</th>
                    <th>الكمية المتوفرة</th>
                    <th>تاريخ الانتهاء</th>
                    <th>الأيام المتبقية</th>
                    <th>الحالة</th>
                    <th>المورد</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>زبادي طبيعي 150 جرام</strong></td>
                    <td><small>B-99021</small></td>
                    <td>45 حبة</td>
                    <td style="color: var(--expired);">2026-02-01</td>
                    <td class="days-left" style="color: var(--expired);">منتهي منذ 3 أيام</td>
                    <td><span class="status-tag status-expired">يجب سحبه فوراً</span></td>
                    <td>ألبان الهناء</td>
                </tr>
                <tr>
                    <td><strong>عصير برتقال 1 لتر</strong></td>
                    <td><small>B-77200</small></td>
                    <td>120 قطعة</td>
                    <td style="color: var(--critical);">2026-03-05</td>
                    <td class="days-left" style="color: var(--critical);">باقي 29 يوم</td>
                    <td><span class="status-tag status-near">عرض ترويجي</span></td>
                    <td>شركة النعمان</td>
                </tr>
                <tr>
                    <td><strong>دقيق السعيد 5 كيلو</strong></td>
                    <td><small>B-55101</small></td>
                    <td>200 كيس</td>
                    <td style="color: var(--safe);">2026-12-30</td>
                    <td class="days-left" style="color: var(--safe);">باقي 329 يوم</td>
                    <td><span class="status-tag status-safe">آمن</span></td>
                    <td>مخازن السعيد</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>