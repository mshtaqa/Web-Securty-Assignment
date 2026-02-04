<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>جرد المخزون الحالي - نظام توفير</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #2c3e50; --danger: #e74c3c; --warning: #f39c12; --success: #27ae60; --bg: #f4f7f6; }
        body { font-family: 'Cairo', sans-serif; background-color: var(--bg); margin: 0; }

        .top-nav {
            background: white; padding: 15px 30px; display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
        }
        .back-link { text-decoration: none; color: var(--primary); font-weight: bold; }

        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }

        .inventory-summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .summary-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); text-align: center; border-bottom: 4px solid #ddd; }
        .summary-card h3 { margin: 0; color: #7f8c8d; font-size: 14px; }
        .summary-card p { margin: 10px 0 0; font-size: 22px; font-weight: bold; color: var(--primary); }
        .inventory-table-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .filter-bar { padding: 20px; background: #fafafa; border-bottom: 1px solid #eee; display: flex; gap: 15px; }
        .filter-bar input { padding: 8px; border: 1px solid #ddd; border-radius: 5px; font-family: 'Cairo'; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 15px; text-align: right; color: #34495e; font-size: 14px; border-bottom: 2px solid #eee; }
        td { padding: 12px 15px; border-bottom: 1px solid #f1f1f1; font-size: 14px; }
        .status-pill { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .status-good { background: #e8f5e9; color: #2e7d32; }
        .status-low { background: #fff3e0; color: #ef6c00; animation: blink 1.5s infinite; }
        .status-empty { background: #ffebee; color: #c62828; }
        @keyframes blink { 50% { opacity: 0.6; } }

        .total-value { background: #2c3e50; color: white; padding: 20px; text-align: left; font-size: 18px; }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="../Reports.php" class="back-link">🔙 العودة للتقارير</a>
    <h2 style="margin:0; font-size: 18px;">📦 تقرير جرد المخزون الفعلي</h2>
    <div>
        <button onclick="window.print()" style="padding: 8px 15px; cursor: pointer; border-radius: 5px; border: 1px solid #ddd;">🖨️ طباعة المسودة</button>
    </div>
</nav>

<div class="container">
    <div class="inventory-summary">
        <div class="summary-card" style="border-color: var(--primary);">
            <h3>إجمالي الأصناف</h3>
            <p>1,240 صنف</p>
        </div>
        <div class="summary-card" style="border-color: var(--success);">
            <h3>قيمة المخزون (سعر التكلفة)</h3>
            <p>3,450,000 ريال</p>
        </div>
        <div class="summary-card" style="border-color: var(--danger);">
            <h3>أصناف نفدت</h3>
            <p>12 صنف</p>
        </div>
        <div class="summary-card" style="border-color: var(--warning);">
            <h3>أصناف تحت حد الطلب</h3>
            <p>28 صنف</p>
        </div>
    </div>

    <div class="inventory-table-card">
        <div class="filter-bar">
            <input type="text" placeholder="بحث باسم المنتج أو الباركود..." style="flex: 2;">
            <select style="flex: 1; font-family: 'Cairo'; padding: 8px; border-radius: 5px; border: 1px solid #ddd;">
                <option>كل المستودعات</option>
                <option>المستودع الرئيسي</option>
                <option>فرع عدن</option>
            </select>
        </div>

        <table>
            <thead>
                <tr>
                    <th>الباركود</th>
                    <th>اسم المنتج</th>
                    <th>المستودع</th>
                    <th>الكمية المتوفرة</th>
                    <th>وحدة القياس</th>
                    <th>سعر التكلفة</th>
                    <th>إجمالي القيمة</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>6291000123</td>
                    <td><strong>زيت نباتي 1.5 لتر</strong></td>
                    <td>الرئيسي</td>
                    <td><strong>450</strong></td>
                    <td>حبة</td>
                    <td>1,200</td>
                    <td>540,000</td>
                    <td><span class="status-pill status-good">متوفر</span></td>
                </tr>
                <tr>
                    <td>6291000555</td>
                    <td><strong>سكر الأسرة 5 كيلو</strong></td>
                    <td>فرع عدن</td>
                    <td><strong>15</strong></td>
                    <td>قطعة</td>
                    <td>2,500</td>
                    <td>37,500</td>
                    <td><span class="status-pill status-low">قارب على النفاد</span></td>
                </tr>
                <tr>
                    <td>6291000999</td>
                    <td><strong>حليب مجفف 900 جرام</strong></td>
                    <td>الرئيسي</td>
                    <td><strong>0</strong></td>
                    <td>علبة</td>
                    <td>4,000</td>
                    <td>0</td>
                    <td><span class="status-pill status-empty">غير متوفر</span></td>
                </tr>
            </tbody>
        </table>
        
        <div class="total-value">
            إجمالي قيمة المخزون الحالي في المستودعات: <strong>3,450,000 ريال يمني</strong>
        </div>
    </div>
</div>

</body>
</html>
