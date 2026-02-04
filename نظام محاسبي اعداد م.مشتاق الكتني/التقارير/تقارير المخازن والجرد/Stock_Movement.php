<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>حركة الأصناف - نظام توفير</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --in: #27ae60; --out: #e67e22; --dark: #2c3e50; --bg: #f8f9fa; }
        body { font-family: 'Cairo', sans-serif; background-color: var(--bg); margin: 0; }

        .top-nav {
            background: white; padding: 15px 30px; display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
        }
        .back-link { text-decoration: none; color: var(--dark); font-weight: bold; }

        .container { max-width: 1200px; margin: 25px auto; padding: 0 20px; }
        .search-box { 
            background: white; padding: 20px; border-radius: 12px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.02); margin-bottom: 25px;
            display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 15px;
        }
        .search-box input, .search-box select { 
            padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Cairo'; 
        }
        .btn-filter { background: var(--dark); color: white; border: none; border-radius: 8px; cursor: pointer; }
        .movement-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f1f5f9; padding: 15px; text-align: right; color: #475569; border-bottom: 2px solid #eee; }
        td { padding: 12px 15px; border-bottom: 1px solid #f1f1f1; }

        .type-badge { padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: bold; display: inline-flex; align-items: center; gap: 5px; }
        .type-in { background: #e8f5e9; color: var(--in); }
        .type-out { background: #fff3e0; color: var(--out); }

        .qty-box { font-weight: bold; font-size: 15px; }
        .stock-after { color: #7f8c8d; font-size: 13px; }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="Inventory_Report.php" class="back-link">🔙 العودة للمخازن</a>
    <h2 style="margin:0; font-size: 18px;">🔄 سجل حركة الأصناف (Log)</h2>
    <button onclick="window.print()" style="padding: 8px 15px; cursor: pointer; border: 1px solid #ddd; background: white; border-radius: 5px;">🖨️ طباعة السجل</button>
</nav>

<div class="container">
    <div class="search-box">
        <input type="text" placeholder="ابحث باسم الصنف أو الباركود...">
        <select><option>جميع أنواع الحركة</option><option>وارد (مشتريات)</option><option>منصرف (مبيعات)</option></select>
        <input type="date">
        <button class="btn-filter">تطبيق الفلتر</button>
    </div>

    <div class="movement-card">
        <table>
            <thead>
                <tr>
                    <th>التاريخ والوقت</th>
                    <th>اسم الصنف</th>
                    <th>نوع الحركة</th>
                    <th>الكمية</th>
                    <th>الرصيد بعد الحركة</th>
                    <th>رقم المرجع (فاتورة)</th>
                    <th>المسؤول</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>2026-02-04 | 09:15 ص</td>
                    <td><strong>دقيق السعيد 10 كيلو</strong></td>
                    <td><span class="type-badge type-in">📥 وارد (شراء)</span></td>
                    <td class="qty-box" style="color: var(--in);">+ 100</td>
                    <td class="stock-after">450 حبة</td>
                    <td>#PUR-5501</td>
                    <td>أحمد صالح</td>
                </tr>
                <tr>
                    <td>2026-02-04 | 10:30 ص</td>
                    <td><strong>دقيق السعيد 10 كيلو</strong></td>
                    <td><span class="type-badge type-out">📤 منصرف (بيع)</span></td>
                    <td class="qty-box" style="color: var(--out);">- 12</td>
                    <td class="stock-after">438 حبة</td>
                    <td>#INV-8801</td>
                    <td>نظام الكاشير</td>
                </tr>
                 <tr>
                    <td>2026-02-04 | 11:00 ص</td>
                    <td><strong>حليب نيدو 900ج</strong></td>
                    <td><span class="type-badge type-in">🔄 مرتجع مبيعات</span></td>
                    <td class="qty-box" style="color: var(--in);">+ 2</td>
                    <td class="stock-after">14 حبة</td>
                    <td>#RET-220</td>
                    <td>مشرف الفرع</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>