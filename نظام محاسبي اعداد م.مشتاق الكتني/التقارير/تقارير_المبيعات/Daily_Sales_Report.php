<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقارير المبيعات اليومية - نظام توفير</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #2c3e50; --accent: #27ae60; --bg: #f4f7f6; }
        body { font-family: 'Cairo', sans-serif; background-color: var(--bg); margin: 0; }
        
        .container { padding: 20px; max-width: 1200px; margin: auto; }

        .report-header { 
            display: flex; justify-content: space-between; align-items: center; 
            background: white; padding: 20px; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .btn-print { background: #34495e; color: white; padding: 10px 20px; border-radius: 8px; cursor: pointer; border: none; }
        .btn-export { background: #27ae60; color: white; padding: 10px 20px; border-radius: 8px; cursor: pointer; border: none; margin-right: 5px; }

        .summary-cards { 
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
            gap: 20px; margin-top: 25px; 
        }
        .card { 
            background: white; padding: 20px; border-radius: 15px; text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 5px solid var(--accent);
        }
        .card h3 { margin: 0; color: #7f8c8d; font-size: 16px; }
        .card p { margin: 10px 0 0; font-size: 24px; font-weight: bold; color: var(--primary); }

        .table-section { background: white; margin-top: 25px; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 15px; text-align: right; color: #2c3e50; border-bottom: 2px solid #eee; }
        td { padding: 15px; border-bottom: 1px solid #f1f1f1; font-size: 14px; }
        tr:hover { background-color: #f9f9f9; }

        .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; }
        .paid { background: #e8f5e9; color: #2e7d32; }
        .pending { background: #fff3e0; color: #ef6c00; }

        @media print {
            .btn-print, .btn-export, #toggle-button { display: none; }
            body { background: white; }
            .container { max-width: 100%; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="report-header">
        <div>
            <h2 style="margin:0; color:var(--primary);">📅 تقرير المبيعات اليومية</h2>
            <p style="margin:5px 0 0; color:#7f8c8d;">تاريخ التقرير: 04 فبراير 2026</p>
        </div>
        <div>
            <button class="btn-export">📥 تصدير Excel</button>
            <button class="btn-print" onclick="window.print()">🖨️ طباعة التقرير</button>
        </div>
    </div>

    <div class="summary-cards">
        <div class="card">
            <h3>إجمالي المبيعات</h3>
            <p>1,250,000 ريال</p>
        </div>
        <div class="card" style="border-top-color: #3498db;">
            <h3>عدد الفواتير</h3>
            <p>42 فاتورة</p>
        </div>
        <div class="card" style="border-top-color: #f1c40f;">
            <h3>إجمالي المرتجعات</h3>
            <p>15,000 ريال</p>
        </div>
        <div class="card" style="border-top-color: #e67e22;">
            <h3>صافي الربح التقديري</h3>
            <p>180,000 ريال</p>
        </div>
    </div>

    <div class="table-section">
        <table>
            <thead>
                <tr>
                    <th>رقم الفاتورة</th>
                    <th>وقت العملية</th>
                    <th>اسم العميل</th>
                    <th>طريقة الدفع</th>
                    <th>الإجمالي</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#INV-8801</td>
                    <td>10:30 ص</td>
                    <td>عميل نقدي</td>
                    <td>كاش</td>
                    <td>45,000 ريال</td>
                    <td><span class="badge paid">مدفوعة</span></td>
                </tr>
                <tr>
                    <td>#INV-8802</td>
                    <td>11:15 ص</td>
                    <td>شركة الأمل التجاري</td>
                    <td>آجل</td>
                    <td>120,000 ريال</td>
                    <td><span class="badge pending">غير مدفوعة</span></td>
                </tr>
                <tr>
                    <td>#INV-8803</td>
                    <td>12:45 م</td>
                    <td>محمد علي أحمد</td>
                    <td>شبكة/بطاقة</td>
                    <td>8,500 ريال</td>
                    <td><span class="badge paid">مدفوعة</span></td>
                </tr>
                </tbody>
            <tfoot>
                <tr style="background: #eee; font-weight: bold;">
                    <td colspan="4" style="text-align: left;">المجموع الكلي:</td>
                    <td>173,500 ريال</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

</body>
</html>