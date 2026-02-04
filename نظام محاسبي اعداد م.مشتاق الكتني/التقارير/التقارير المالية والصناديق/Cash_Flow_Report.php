<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>حركة الصندوق الرئيسي - نظام توفير</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --in: #2ecc71; --out: #e74c3c; --primary: #2c3e50; --bg: #f8f9fa; }
        body { font-family: 'Cairo', sans-serif; background-color: var(--bg); margin: 0; }

        .top-nav {
            background: white; padding: 15px 30px; display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
        }
        .back-link { text-decoration: none; color: var(--primary); font-weight: bold; }

        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }

        .balance-card { 
            background: linear-gradient(135deg, #2c3e50, #000000); color: white; 
            padding: 30px; border-radius: 20px; text-align: center; margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        .balance-card h2 { margin: 0; font-size: 16px; opacity: 0.8; }
        .balance-card .amount { font-size: 40px; font-weight: 800; margin: 10px 0; }

        .cash-table-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f1f5f9; padding: 15px; text-align: right; color: #475569; font-size: 14px; }
        td { padding: 15px; border-bottom: 1px solid #f1f1f1; font-size: 14px; }

        .val-in { color: var(--in); font-weight: bold; }
        .val-out { color: var(--out); font-weight: bold; }
        .running-balance { background: #fcfcfc; font-weight: bold; color: var(--primary); }

        .note { font-size: 12px; color: #7f8c8d; display: block; }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="../Reports.php" class="back-link">🔙 العودة للتقارير المالية</a>
    <h2 style="margin:0; font-size: 18px;">💰 كشف حركة الصندوق الرئيسي</h2>
    <button onclick="window.print()" style="padding: 8px 15px; cursor: pointer; border-radius: 5px; background: #eee; border: none;">🖨️ طباعة الكشف</button>
</nav>

<div class="container">
    <div class="balance-card">
        <h2>الرصيد النقدي المتوفر حالياً</h2>
        <div class="amount">2,850,400.00 ريال</div>
        <p style="margin:0;">آخر تحديث: اليوم الساعة 10:45 م</p>
    </div>

    <div class="cash-table-card">
        <table>
            <thead>
                <tr>
                    <th>التاريخ/الوقت</th>
                    <th>البيان (الوصف)</th>
                    <th>وارد (قبض)</th>
                    <th>منصرف (صرف)</th>
                    <th class="running-balance">الرصيد التراكمي</th>
                    <th>المسؤول</th>
                </tr>
            </thead>
            <tbody>
                <tr style="background: #fdfdfd;">
                    <td>2026-02-04</td>
                    <td><strong>رصيد منقول من اليوم السابق</strong></td>
                    <td>2,500,000</td>
                    <td>0</td>
                    <td class="running-balance">2,500,000</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>10:30 ص</td>
                    <td>
                        إجمالي مبيعات الفترة الصباحية
                        <span class="note">فواتير رقم #1100 إلى #1125</span>
                    </td>
                    <td class="val-in">+ 450,000</td>
                    <td>0</td>
                    <td class="running-balance">2,950,000</td>
                    <td>كاشير 1</td>
                </tr>
                <tr>
                    <td>01:15 م</td>
                    <td>
                        سداد فاتورة كهرباء (يناير)
                        <span class="note">سند صرف رقم #V-55</span>
                    </td>
                    <td>0</td>
                    <td class="val-out">- 120,000</td>
                    <td class="running-balance">2,830,000</td>
                    <td>المحاسب</td>
                </tr>
                <tr>
                    <td>04:00 م</td>
                    <td>
                        إيداع نقدي للبنك
                        <span class="note">تحويل سيولة للبنك الإسلامي</span>
                    </td>
                    <td>0</td>
                    <td class="val-out">- 500,000</td>
                    <td class="running-balance">2,330,000</td>
                    <td>المدير المالي</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>