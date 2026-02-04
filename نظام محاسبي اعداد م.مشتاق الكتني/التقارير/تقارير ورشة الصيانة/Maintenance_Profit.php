<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>صافي أرباح الصيانة - نظام توفير</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --main-color: #8e44ad; --profit-color: #27ae60; --cost-color: #e67e22; --dark: #2c3e50; }
        body { font-family: 'Cairo', sans-serif; background-color: #f8f9fa; margin: 0; }

        .top-nav {
            background: white; padding: 15px 30px; display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
        }
        .back-link { text-decoration: none; color: var(--dark); font-weight: bold; }

        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }

        /* ملخص الأرباح التشغيلية */
        .profit-header-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .summary-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; }
        .summary-card h3 { margin: 0; color: #7f8c8d; font-size: 15px; }
        .summary-card .val { font-size: 32px; font-weight: 800; margin: 10px 0; }

        /* جدول التفاصيل المالية */
        .table-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f1f5f9; padding: 15px; text-align: right; color: var(--dark); font-size: 14px; }
        td { padding: 15px; border-bottom: 1px solid #f1f1f1; font-size: 13px; }

        .labor-fee { color: var(--main-color); font-weight: bold; }
        .parts-cost { color: var(--cost-color); }
        .net-profit { color: var(--profit-color); font-weight: 800; background: #f0fff4; padding: 5px 10px; border-radius: 4px; }

        .tech-name { background: #eee; padding: 2px 8px; border-radius: 4px; font-size: 11px; }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="../Reports.php" class="back-link">🔙 العودة لمركز التقارير</a>
    <h2 style="margin:0; font-size: 18px; color: var(--main-color);">📈 تقرير الأرباح التشغيلية للورشة</h2>
    <div class="date-filter">
        <input type="month" value="2026-02" style="font-family:'Cairo'; padding: 5px; border: 1px solid #ddd; border-radius: 5px;">
    </div>
</nav>

<div class="container">
    <div class="profit-header-grid">
        <div class="summary-card" style="border-top: 5px solid var(--main-color);">
            <h3>إجمالي دخل الصيانة</h3>
            <div class="val" style="color: var(--main-color);">850,000 <small>ريال</small></div>
            <p style="color: #999; font-size: 12px;">(أجور يد + قطع غيار)</p>
        </div>
        <div class="summary-card" style="border-top: 5px solid var(--profit-color);">
            <h3>صافي ربح القسم</h3>
            <div class="val" style="color: var(--profit-color);">320,000 <small>ريال</small></div>
            <p style="color: #27ae60; font-size: 12px;">هامش الربح: 37.6%</p>
        </div>
    </div>

    <div class="table-card">
        <div style="padding: 20px; border-bottom: 1px solid #eee; font-weight: bold;">تحليل العمليات المنجزة</div>
        <table>
            <thead>
                <tr>
                    <th>رقم الكرت</th>
                    <th>نوع الجهاز</th>
                    <th>الفني المسؤول</th>
                    <th>أجور اليد (ربح)</th>
                    <th>تكلفة القطع</th>
                    <th>إجمالي الفاتورة</th>
                    <th>صافي الربح</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>#JOB-450</strong></td>
                    <td>Samsung S23 Ultra</td>
                    <td><span class="tech-name">م. سامر</span></td>
                    <td class="labor-fee">15,000</td>
                    <td class="parts-cost">45,000 <small>(شاشة)</small></td>
                    <td>60,000</td>
                    <td><span class="net-profit">15,000</span></td>
                </tr>
                <tr>
                    <td><strong>#JOB-451</strong></td>
                    <td>Laptop HP G8</td>
                    <td><span class="tech-name">م. خالد</span></td>
                    <td class="labor-fee">20,000</td>
                    <td class="parts-cost">0 <small>(برمجة)</small></td>
                    <td>20,000</td>
                    <td><span class="net-profit">20,000</span></td>
                </tr>
                <tr>
                    <td><strong>#JOB-452</strong></td>
                    <td>iPhone 13</td>
                    <td><span class="tech-name">م. سامر</span></td>
                    <td class="labor-fee">12,000</td>
                    <td class="parts-cost">8,000 <small>(بطارية)</small></td>
                    <td>25,000 <small>(+5k ربح قطع)</small></td>
                    <td><span class="net-profit">17,000</span></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px; text-align: center; color: #7f8c8d; font-size: 13px;">
        * ملاحظة: صافي الربح = أجور اليد + (سعر بيع القطع - سعر تكلفتها).
    </div>
</div>

</body>
</html>