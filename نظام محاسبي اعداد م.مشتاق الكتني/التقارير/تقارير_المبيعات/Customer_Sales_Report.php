<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مبيعات العملاء - نظام توفير</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #1e3a8a; --secondary: #3b82f6; --success: #10b981; --danger: #ef4444; --bg: #f8fafc; }
        body { font-family: 'Cairo', sans-serif; background-color: var(--bg); margin: 0; }

        .top-nav {
            background: white; padding: 15px 30px; display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
        }
        .back-link { text-decoration: none; color: var(--primary); font-weight: bold; }

        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .summary-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); display: flex; align-items: center; gap: 15px; }
        .icon-box { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; }

        .report-table-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f1f5f9; padding: 18px; text-align: right; color: #475569; font-size: 14px; }
        td { padding: 15px 18px; border-bottom: 1px solid #f1f5f9; }

        .customer-info { display: flex; align-items: center; gap: 10px; }
        .avatar { width: 35px; height: 35px; background: #ddd; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; }
        
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-vip { background: #fef3c7; color: #92400e; }
        .badge-regular { background: #e0f2fe; color: #075985; }
        
        .debt-text { color: var(--danger); font-weight: bold; }
        .profit-text { color: var(--success); font-weight: bold; }

        .btn-view { padding: 6px 12px; background: #f1f5f9; border: none; border-radius: 6px; cursor: pointer; color: var(--primary); font-family: 'Cairo'; font-size: 13px; }
        .btn-view:hover { background: var(--primary); color: white; }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="Reports.php" class="back-link">🔙 العودة لمركز التقارير</a>
    <h2 style="margin:0; font-size: 18px; color: var(--primary);">👥 تحليل نشاط العملاء</h2>
    <button class="btn-view" onclick="window.print()">🖨️ طباعة</button>
</nav>

<div class="container">
    <div class="summary-grid">
        <div class="summary-card">
            <div class="icon-box" style="background: #dcfce7; color: #166534;">🏆</div>
            <div><small>أكثر عميل شراءً</small><div><strong>شركة المجد المحدودة</strong></div></div>
        </div>
        <div class="summary-card">
            <div class="icon-box" style="background: #fee2e2; color: #991b1b;">📉</div>
            <div><small>إجمالي الديون المعلقة</small><div><strong>850,000 ريال</strong></div></div>
        </div>
    </div>

    

    <div class="report-table-card">
        <table>
            <thead>
                <tr>
                    <th>العميل</th>
                    <th>عدد الفواتير</th>
                    <th>إجمالي المشتريات</th>
                    <th>إجمالي المدفوع</th>
                    <th>المتبقي (دين)</th>
                    <th>صافي الربح منه</th>
                    <th>الإجراء</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="customer-info">
                            <div class="avatar" style="background: #3b82f6;">م</div>
                            <div>
                                <strong>مؤسسة الثقة</strong><br>
                                <span class="badge badge-vip">عميل ذهبي VIP</span>
                            </div>
                        </div>
                    </td>
                    <td>12</td>
                    <td>1,200,000</td>
                    <td>1,000,000</td>
                    <td class="debt-text">200,000</td>
                    <td class="profit-text">180,000</td>
                    <td><button class="btn-view" onclick="location.href='Customer_Statement.php'">كشف حساب</button></td>
                </tr>
                <tr>
                    <td>
                        <div class="customer-info">
                            <div class="avatar" style="background: #10b981;">ع</div>
                            <div>
                                <strong>علي عبدالله حسن</strong><br>
                                <span class="badge badge-regular">عميل منتظم</span>
                            </div>
                        </div>
                    </td>
                    <td>5</td>
                    <td>45,000</td>
                    <td>45,000</td>
                    <td>0</td>
                    <td class="profit-text">12,000</td>
                    <td><button class="btn-view">كشف حساب</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>