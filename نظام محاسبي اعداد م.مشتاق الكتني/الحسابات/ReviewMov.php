<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReviewMov</title>
    <link rel="stylesheet" href="ReviewMov.css">
</head>
<body>
    <div class="divbody">
        <header class="header" style="width: 96%;">
            <table style="width: 100%; text-align: center;">
                <tr>
                    <td style="text-align: right;" class=""><button class="btn-menu" id="toggle-button">☰ القائمة</button></td>
                    <td style="text-align: right;"><button class="btn-search" id="searchBtn">🔍 بحث</button></td>
                    <td style="text-align: center;"><span class="tital_pag">جميع العمليات والحركات</span></td>
                    <td style="text-align: left;"><button class="btn-print" onclick="window.print()">🖨️ طباعة</button></td>
                    <td style="text-align: left;"><button class="btn-back" onclick="window.location.href='../../main/index.php'">← العودة</button></td>
                </tr>
            </table>
        </header>

   <form action="" method="post">
    <table class="table_chose">
        <tr class="">
            <td>
                <input type="radio" name="يومي" id="يومي">
                <label for="يومي" class="red">يومي</label > 
            </td>
            <td>
                <input type="radio" name="شهري" id="شهري">
                <label for="شهري" class="red">شهري</label > 
            </td>
            <td>
                <input type="radio" name="سنوي" id="سنوي">
                <label for="سنوي" class="red">سنوي</label > 
            </td>
            <td>
                <input type="radio" name="الجميع" id="الجميع">
                <label for="الجميع" class="red">الجميع</label > 
            </td>
        </tr>
    </table>
    <div class="select_sanadsarf" >
        <select name="" id="" class="inputosfbox">
            <option value="">عمله محليه</option>
            <option value="">ريال سعودي</option>
            <option value="">دولار</option>
            <option value="">....</option>
            
        </select>
    </div>
    <div class="select_sanadsarf"  >
        <select name="" id="" class="inputosfbox">
            <option value="">جميع العمليات والفواتير</option>
            <option value="">عليه</option>
            <option value="">له</option>
            <option value="">سند صرف</option>
            <option value="">سند قبض</option>
            <option value="">قيد عام</option>
            <option value=""> حواله صادرة</option>
            <option value="">حواله وارده</option>
            <option value="">مبيعات فقط</option>
            <option value=""> مشتريات فقط</option>
            <option value="">مرتجع</option>
        </select>
    </div>

    <div class="select_sanadsarf"  >
        <select name="" id="" class="inputosfbox2">
            <option value="">ترتيب بالتاريخ</option>
            <option value="">ترتيب بالمبلغ</option>
            <option value="">ترتيب بالنوع</option>
            <option value="">سندات فقط</option>
            <option value="">مبيعات فقط</option>
            <option value="">مشتريات فقط</option>
        </select>
        <div class="susubmit">
            <input type="radio" name="تصاعدي" id="تصاعدي">
            <label for="تصاعدي" class="green">تصاعدي</label>
            <input type="radio" name="تنازلي" id=" بيع">
            <label for="تنازلي" class="green">تنازلي </label>
        </div>
        <table class="date">
            <tr class="">
                <td>
                    <label for="befo">من تاريخ</label>
                    <input type="date" name="" id="befo" value="10/02/255">
                </td>
                <td>
                    <label for="aft">الى تاريخ</label>
                    <input type="date" name="" id="aft"value="10/02/255" >
                </td>
            </tr>
        </table>
    </div>

    <!-- <table class="table_geed">
        <tr class="">
            <td>له</td>
            <td>علية</td>
            <td>الرصيد</td>
        </tr>
        <tr class="head_table">
            <td>0</td>
            <td>0</td>
            <td>0</td>
        </tr>
    </table> -->
   </form>
    </div>
    <style>
        
  .header {
    background-color: #2196F3; 
    color: white;
    padding: 1rem;
    text-align: center;
    position: fixed;
    width: 100%;
    
    top: 0;
    z-index: 100;
}
.tital_pag{
width:150px;
font-size: 25px;
font-weight: bolder;
}
.btn-back, .btn-search, .btn-print, .btn-menu {
padding: 10px 20px;
border: none;
border-radius: 5px;
cursor: pointer;
transition: 0.3s;
}

.btn-back { background: #e74c3c; }
.btn-search { background: #3498db; }
.btn-print { background: #27ae60; }
.btn-menu { background: #9b59b6; }

    </style>
</body>
</html>