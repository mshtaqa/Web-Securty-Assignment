<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الإقرار الضريبي - نظام توفير</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --vat-color: #6366f1; --dark: #1e293b; --bg: #f8fafc; }
        body { font-family: 'Cairo', sans-serif; background-color: var(--bg); margin: 0; }

        .top-nav {
            background: white; padding: 15px 30px; display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
        }
        .back-link { text-decoration: none; color: var(--dark); font-weight: bold; }

        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }

        .vat-summary-box {
            background: linear-gradient(135deg, #6366f1, #4338ca); color: white;
            padding: 30px; border-radius: 20px; text-align: center; margin-bottom: 30px;
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
        }
        .vat-summary-box h2 { margin: 0; font-size: 16px; opacity: 0.9; }
        .vat-summary-box .amount { font-size: 38px; font-weight: 800; margin: 10px 0; }

        .grid-sections { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .section-card { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .section-card h3 { margin-top: 0; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; font-size: 16px; color: var(--dark); }

        .data-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px dashed #eee; font-size: 14px; }
        .data-row:last-child { border-bottom: none; font-weight: bold; margin-top: 10px; }

        .details-table { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f1f5f9; padding: 15px; text-align: right; color: #475569; font-size: 13px; }
        td { padding: 12px 15px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }

        .highlight-vat { color: var(--vat-color); font-weight: bold; }
        .btn-print { background: var(--dark); color: white; border: none; padding: 10px 25px; border-radius: 8px; cursor: pointer; font-family: 'Cairo'; }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="../Reports.php" class="back-link">🔙 العودة للتقارير</a>
    <h2 style="margin:0; font-size: 18px; color: var(--vat-color);">📄 تقرير القيمة المضافة (VAT)</h2>
    <button class="btn-print" onclick="window.print()">🖨️ طباعة الإقرار</button>
</nav>

<div class="container">
    <div class="vat-summary-box">
        <h2>صافي الضريبة المستحقة للفترة الحالية</h2>
        <div class="amount">42,650.00 ريال</div>
        <p style="margin:0;">الرقم الضريبي للمنشأة: 310123456700003</p>
    </div>

    <div class="grid-sections">
        <div class="section-card">
            <h3 style="color: #10b981;">📈 المبيعات (المخرجات)</h3>
            <div class="data-row"><span>إجمالي المبيعات (شامل الضريبة)</span><span>1,150,000</span></div>
            <div class="data-row"><span>المبيعات الخاضعة للضريبة</span><span>1,000,000</span></div>
            <div class="data-row" style="color: #10b981;"><span>ضريبة القيمة المضافة (15%)</span><span>150,000</span></div>
        </div>

        <div class="section-card">
            <h3 style="color: #ef4444;">📉 المشتريات (المدخلات)</h3>
            <div class="data-row"><span>إجمالي المشتريات (شامل الضريبة)</span><span>820,350</span></div>
            <div class="data-row"><span>المشتريات الخاضعة للضريبة</span><span>713,347</span></div>
            <div class="data-row" style="color: #ef4444;"><span>ضريبة القيمة المضافة (15%)</span><span>107,350</span></div>
        </div>
    </div>

    <div class="details-table">
        <div style="padding: 20px; font-weight: bold; background: #fafafa;">تفصيل العمليات الخاضعة للضريبة (15%)</div>
        <table>
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>نوع العملية</th>
                    <th>رقم الفاتورة</th>
                    <th>المبلغ الصافي</th>
                    <th>قيمة الضريبة</th>
                    <th>الإجمالي</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>2026-02-04</td>
                    <td>فاتورة مبيعات</td>
                    <td>#INV-8801</td>
                    <td>40,000</td>
                    <td class="highlight-vat">6,000</td>
                    <td>46,000</td>
                </tr>
                <tr>
                    <td>2026-02-03</td>
                    <td>فاتورة مشتريات</td>
                    <td>#PUR-550</td>
                    <td>20,000</td>
                    <td class="highlight-vat">3,000</td>
                    <td>23,000</td>
                </tr>
                <tr style="background: #f1f5f9; font-weight: bold;">
                    <td colspan="4" style="text-align: left;">الإجماليات:</td>
                    <td class="highlight-vat">9,000</td>
                    <td>69,000</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>