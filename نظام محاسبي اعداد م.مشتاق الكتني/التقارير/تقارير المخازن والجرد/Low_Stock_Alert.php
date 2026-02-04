<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تنبيهات الحد الأدنى - نظام توفير</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --danger: #dc2626; --warning: #f59e0b; --primary: #1e3a8a; --bg: #fff1f2; }
        body { font-family: 'Cairo', sans-serif; background-color: #f8fafc; margin: 0; }

        .top-nav {
            background: white; padding: 15px 30px; display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
        }
        .back-link { text-decoration: none; color: var(--primary); font-weight: bold; }

        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }        .alert-banner { 
            background: var(--danger); color: white; padding: 20px; border-radius: 15px; 
            margin-bottom: 30px; display: flex; align-items: center; gap: 20px;
            box-shadow: 0 10px 20px rgba(220, 38, 38, 0.2);
        }
        .alert-icon { font-size: 40px; }        .stock-grid { display: grid; grid-template-columns: 1fr; gap: 15px; }
        .stock-item { 
            background: white; padding: 20px; border-radius: 12px; display: flex; 
            justify-content: space-between; align-items: center; border-right: 6px solid var(--danger);
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        .info h3 { margin: 0; color: #1e293b; font-size: 18px; }
        .info p { margin: 5px 0 0; color: #64748b; font-size: 14px; }

        .stock-status { text-align: center; min-width: 150px; }
        .current-qty { font-size: 24px; font-weight: 800; color: var(--danger); }
        .min-limit { font-size: 14px; color: #94a3b8; }

        .action-btn { 
            background: var(--primary); color: white; border: none; padding: 10px 20px; 
            border-radius: 8px; cursor: pointer; font-family: 'Cairo'; font-weight: 600;
            transition: 0.3s;
        }
        .action-btn:hover { background: #152a61; transform: translateY(-2px); }

        .urgent-badge { 
            background: #fee2e2; color: #b91c1c; padding: 2px 8px; border-radius: 4px; 
            font-size: 11px; font-weight: bold; margin-right: 10px;
        }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="Inventory_Report.php" class="back-link">🔙 العودة للمخازن</a>
    <h2 style="margin:0; font-size: 18px; color: var(--danger);">⚠️ نواقص المخزون</h2>
    <div style="width: 100px;"></div>
</nav>

<div class="container">
    <div class="alert-banner">
        <div class="alert-icon">🔔</div>
        <div>
            <h2 style="margin:0;">تنبيه: هناك 8 أصناف وصلت لخطورة النفاد</h2>
            <p style="margin:5px 0 0; opacity: 0.9;">يُرجى مراجعة الموردين لتجنب توقف عمليات البيع.</p>
        </div>
    </div>

    <div class="stock-grid">
        <div class="stock-item">
            <div class="info">
                <h3>حليب مجفف نيدو 1.8 كجم <span class="urgent-badge">حرج جداً</span></h3>
                <p>المستودع: الرئيسي | المورد: شركة الأغذية المتحدة</p>
            </div>
            <div class="stock-status">
                <div class="current-qty">2 <small>علبة</small></div>
                <div class="min-limit">الحد الأدنى المسموح: 10</div>
            </div>
            <button class="action-btn">➕ إنشاء أمر شراء</button>
        </div>

        <div class="stock-item" style="border-right-color: var(--warning);">
            <div class="info">
                <h3>أرز بسمتي 10 كيلو</h3>
                <p>المستودع: فرع كريتر | المورد: مخازن السعيد</p>
            </div>
            <div class="stock-status">
                <div class="current-qty" style="color: var(--warning);">5 <small>كيس</small></div>
                <div class="min-limit">الحد الأدنى المسموح: 15</div>
            </div>
            <button class="action-btn">➕ إنشاء أمر شراء</button>
        </div>

        <div class="stock-item">
            <div class="info">
                <h3>زيت طبخ 5 لتر <span class="urgent-badge">نفد تماماً</span></h3>
                <p>المستودع: الرئيسي | المورد: مصنع الزيوت</p>
            </div>
            <div class="stock-status">
                <div class="current-qty">0 <small>قطعة</small></div>
                <div class="min-limit">الحد الأدنى المسموح: 20</div>
            </div>
            <button class="action-btn">➕ إنشاء أمر شراء</button>
        </div>
    </div>
</div>

</body>
</html>