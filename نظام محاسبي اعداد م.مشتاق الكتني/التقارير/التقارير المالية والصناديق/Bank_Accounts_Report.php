<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقارير الحسابات البنكية - نظام توفير</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bank-blue: #1e40af; --bank-green: #065f46; --primary: #2c3e50; --bg: #f1f5f9; }
        body { font-family: 'Cairo', sans-serif; background-color: var(--bg); margin: 0; }

        .top-nav {
            background: white; padding: 15px 30px; display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
        }
        .back-link { text-decoration: none; color: var(--primary); font-weight: bold; }

        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }

        .bank-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .bank-card { 
            background: white; padding: 25px; border-radius: 15px; border-top: 5px solid var(--bank-blue);
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); position: relative;
        }
        .bank-logo { position: absolute; left: 20px; top: 20px; font-size: 24px; opacity: 0.2; }
        .bank-name { font-size: 18px; font-weight: 700; color: var(--primary); margin-bottom: 5px; }
        .acc-number { font-size: 14px; color: #64748b; margin-bottom: 15px; }
        .acc-balance { font-size: 26px; font-weight: 800; color: var(--bank-blue); }

        .table-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .table-header { padding: 20px; background: #fafafa; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
        
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 15px; text-align: right; color: #475569; font-size: 14px; }
        td { padding: 12px 15px; border-bottom: 1px solid #f1f1f1; font-size: 14px; }

        .val-deposit { color: #10b981; font-weight: bold; } /* إيداع */
        .val-withdraw { color: #ef4444; font-weight: bold; } /* سحب */
        
        .method-tag { padding: 3px 8px; border-radius: 4px; font-size: 11px; background: #f1f5f9; color: #475569; }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="../Reports.php" class="back-link">🔙 العودة للتقارير المالية</a>
    <h2 style="margin:0; font-size: 18px; color: var(--bank-blue);">🏦 كشف الحسابات البنكية</h2>
    <button class="btn-view" onclick="window.print()" style="padding: 8px 15px; background: var(--primary); color: white; border: none; border-radius: 5px; cursor: pointer;">🖨️ طباعة الكشوفات</button>
</nav>

<div class="container">
    <div class="bank-cards">
        <div class="bank-card">
            <div class="bank-logo">🏦</div>
            <div class="bank-name">البنك الإسلامي اليمني</div>
            <div class="acc-number">رقم الحساب: 100200300</div>
            <div class="acc-balance">12,450,000 <small>ريال</small></div>
        </div>
        <div class="bank-card" style="border-top-color: var(--bank-green);">
            <div class="bank-logo">💰</div>
            <div class="bank-name">بنك الكريمي</div>
            <div class="acc-number">رقم الحساب: 700800900</div>
            <div class="acc-balance">4,120,500 <small>ريال</small></div>
        </div>
    </div>

    <div class="table-card">
        <div class="table-header">
            <h3 style="margin:0; font-size: 16px;">آخر العمليات البنكية (البنك الإسلامي)</h3>
            <select style="padding: 5px; border-radius: 5px; font-family: 'Cairo';">
                <option>آخر 30 يوم</option>
                <option>يناير 2026</option>
            </select>
        </div>
        <table>
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>نوع العملية</th>
                    <th>المرجع (رقم العملية)</th>
                    <th>الوسيلة</th>
                    <th>إيداع (+)</th>
                    <th>سحب (-)</th>
                    <th>الرصيد التراكمي</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>2026-02-04</td>
                    <td>توريد مبيعات اليوم</td>
                    <td>#TR-9901</td>
                    <td><span class="method-tag">تحويل بنكي</span></td>
                    <td class="val-deposit">+ 850,000</td>
                    <td>0</td>
                    <td>12,450,000</td>
                </tr>
                <tr>
                    <td>2026-02-03</td>
                    <td>سداد مورد (شركة النخبة)</td>
                    <td>#CHQ-220</td>
                    <td><span class="method-tag">شيك بنكي</span></td>
                    <td>0</td>
                    <td class="val-withdraw">- 500,000</td>
                    <td>11,600,000</td>
                </tr>
                <tr>
                    <td>2026-02-02</td>
                    <td>دفع رواتب موظفين</td>
                    <td>#PAY-77</td>
                    <td><span class="method-tag">نظام آلي</span></td>
                    <td>0</td>
                    <td class="val-withdraw">- 1,200,000</td>
                    <td>12,100,000</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>