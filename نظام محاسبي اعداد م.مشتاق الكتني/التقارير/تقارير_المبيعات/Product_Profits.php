<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>أرباح المنتجات - نظام توفير</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #2c3e50; --success: #27ae60; --info: #3498db; --warning: #f1c40f; }
        body { font-family: 'Cairo', sans-serif; background-color: #f0f2f5; margin: 0; }

        .top-nav {
            background: white; padding: 15px 30px; display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
        }
        .back-link { text-decoration: none; color: var(--primary); font-weight: bold; display: flex; align-items: center; gap: 5px; }
        
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); border-right: 4px solid var(--info); }
        .stat-card h4 { margin: 0; color: #7f8c8d; font-size: 14px; }
        .stat-card p { margin: 10px 0 0; font-size: 20px; font-weight: bold; color: var(--primary); }

        .table-container { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 18px; text-align: right; color: #34495e; font-weight: 700; border-bottom: 2px solid #eee; }
        td { padding: 15px 18px; border-bottom: 1px solid #f1f1f1; vertical-align: middle; }
        
        .profit-bar-container { width: 100px; background: #eee; height: 8px; border-radius: 4px; margin-top: 5px; }
        .profit-bar-fill { height: 100%; background: var(--success); border-radius: 4px; }

        .price-tag { font-weight: bold; color: #2ecc71; }
        .cost-tag { color: #e74c3c; font-size: 13px; }
        
        .high-profit { color: var(--success); font-weight: bold; }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="Reports.php" class="back-link">🔙 العودة للتقارير</a>
    <h2 style="margin:0; font-size: 18px;">분 تحليل أرباح المنتجات</h2>
    <div style="width: 100px;"></div> </nav>

<div class="container">
    <div class="stats-grid">
        <div class="stat-card"><h4>أكثر منتج ربحاً</h4><p>آيفون 15 برو</p></div>
        <div class="stat-card" style="border-right-color: var(--success);"><h4>متوسط هامش الربح</h4><p>18.5%</p></div>
        <div class="stat-card" style="border-right-color: var(--warning);"><h4>منتجات منخفضة الربح</h4><p>5 أصناف</p></div>
    </div>

    

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>اسم المنتج</th>
                    <th>الكمية المباعة</th>
                    <th>تكلفة الوحدة</th>
                    <th>سعر البيع (متوسط)</th>
                    <th>هامش ربح القطعة</th>
                    <th>إجمالي الأرباح</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>شاشة سامسونج 32 بوصة</strong><br>
                        <small style="color:#999;">قسم الإلكترونيات</small>
                    </td>
                    <td>25 قطعة</td>
                    <td class="cost-tag">180$</td>
                    <td class="price-tag">240$</td>
                    <td>
                        <span class="high-profit">60$ (25%)</span>
                        <div class="profit-bar-container"><div class="profit-bar-fill" style="width: 25%;"></div></div>
                    </td>
                    <td class="high-profit">1,500$</td>
                </tr>
                <tr>
                    <td>
                        <strong>سماعات بلوتوث M10</strong><br>
                        <small style="color:#999;">إكسسوارات</small>
                    </td>
                    <td>140 قطعة</td>
                    <td class="cost-tag">5$</td>
                    <td class="price-tag">12$</td>
                    <td>
                        <span class="high-profit">7$ (58%)</span>
                        <div class="profit-bar-container"><div class="profit-bar-fill" style="width: 58%; background: #9b59b6;"></div></div>
                    </td>
                    <td class="high-profit">980$</td>
                </tr>
                <tr>
                    <td>
                        <strong>كابل شحن سريع 2 متر</strong><br>
                        <small style="color:#999;">إكسسوارات</small>
                    </td>
                    <td>80 قطعة</td>
                    <td class="cost-tag">2$</td>
                    <td class="price-tag">3.5$</td>
                    <td>
                        <span>1.5$ (42%)</span>
                        <div class="profit-bar-container"><div class="profit-bar-fill" style="width: 42%; background: #f1c40f;"></div></div>
                    </td>
                    <td>120$</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>