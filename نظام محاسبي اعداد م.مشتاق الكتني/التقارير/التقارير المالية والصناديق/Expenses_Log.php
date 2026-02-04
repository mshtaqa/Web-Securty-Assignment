<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>سجل المصروفات العمومية - نظام توفير</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --expense-red: #e74c3c; --primary-dark: #2c3e50; --bg: #fdfdfd; }
        body { font-family: 'Cairo', sans-serif; background-color: #f4f7f6; margin: 0; }

        .top-nav {
            background: white; padding: 15px 30px; display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
        }
        .back-link { text-decoration: none; color: var(--primary-dark); font-weight: bold; }

        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }

        .expense-summary {
            background: white; padding: 25px; border-radius: 15px; border-right: 8px solid var(--expense-red);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;
        }
        .total-label { color: #7f8c8d; font-size: 16px; }
        .total-amount { font-size: 32px; font-weight: 800; color: var(--expense-red); }

        .table-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .table-header { padding: 20px; background: #fafafa; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; }
        
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 15px; text-align: right; color: #475569; font-size: 14px; }
        td { padding: 15px; border-bottom: 1px solid #f1f1f1; font-size: 14px; }

        .cat-badge { padding: 4px 10px; border-radius: 5px; font-size: 11px; font-weight: bold; }
        .cat-admin { background: #e0f2fe; color: #0369a1; }
        .cat-bills { background: #fef3c7; color: #92400e; } 
        .cat-maintenance { background: #fce7f3; color: #9d174d; } 

        .btn-add { background: var(--expense-red); color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-family: 'Cairo'; }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="../Reports.php" class="back-link">🔙 العودة للتقارير</a>
    <h2 style="margin:0; font-size: 18px;">💸 سجل المصروفات العمومية والإدارية</h2>
    <button class="btn-add">➕ إضافة مصروف جديد</button>
</nav>

<div class="container">
    <div class="expense-summary">
        <div>
            <span class="total-label">إجمالي المصروفات (شهر فبراير 2026)</span>
            <div class="total-amount">342,500 ريال</div>
        </div>
        <button onclick="window.print()" style="padding: 8px 15px; border: 1px solid #ddd; background: none; border-radius: 5px; cursor: pointer;">🖨️ طباعة تقرير المصروفات</button>
    </div>

    <div class="table-card">
        <div class="table-header">
            <input type="text" placeholder="بحث عن مصروف (كهرباء، رواتب...)" style="padding: 8px; border: 1px solid #ddd; border-radius: 5px; width: 300px; font-family: 'Cairo';">
            <select style="padding: 8px; border-radius: 5px; font-family: 'Cairo'; border: 1px solid #ddd;">
                <option>جميع التصنيفات</option>
                <option>رواتب وأجور</option>
                <option>فواتير ومرافق</option>
                <option>إيجارات</option>
            </select>
        </div>
        <table>
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>رقم السند</th>
                    <th>البيان (الوصف)</th>
                    <th>التصنيف</th>
                    <th>المبلغ</th>
                    <th>طريقة الدفع</th>
                    <th>المسؤول</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>2026-02-04</td>
                    <td>#V-1021</td>
                    <td>سداد فاتورة الإنترنت الشهرية</td>
                    <td><span class="cat-badge cat-bills">فواتير ومرافق</span></td>
                    <td style="font-weight:bold; color: var(--expense-red);">15,000</td>
                    <td>نقداً</td>
                    <td>أحمد صالح</td>
                </tr>
                <tr>
                    <td>2026-02-03</td>
                    <td>#V-1020</td>
                    <td>شراء أدوات مكتبية وقرطاسية</td>
                    <td><span class="cat-badge cat-admin">إدارية</span></td>
                    <td style="font-weight:bold; color: var(--expense-red);">8,500</td>
                    <td>عهدة</td>
                    <td>مدير المكتب</td>
                </tr>
                <tr>
                    <td>2026-02-01</td>
                    <td>#V-1019</td>
                    <td>صيانة المكيف الرئيسي (الفرع)</td>
                    <td><span class="cat-badge cat-maintenance">صيانة</span></td>
                    <td style="font-weight:bold; color: var(--expense-red);">25,000</td>
                    <td>من الصندوق</td>
                    <td>المحاسب</td>
                </tr>
                <tr style="background: #fff5f5; font-weight: bold;">
                    <td>2026-02-01</td>
                    <td>#V-1018</td>
                    <td>رواتب الموظفين (شهر يناير)</td>
                    <td><span class="cat-badge cat-admin">رواتب</span></td>
                    <td style="font-weight:bold; color: var(--expense-red);">294,000</td>
                    <td>تحويل بنكي</td>
                    <td>المدير المالي</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>