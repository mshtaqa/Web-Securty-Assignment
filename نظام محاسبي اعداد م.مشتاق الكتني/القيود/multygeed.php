<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>multygeed</title>
    <link rel="stylesheet" href="multygeed.css">
    <script src="AddAccound.js"></script>
</head>
<body>

   
        <form action="" method="post" class="form_sanadsarf" style="margin-top: 10px;padding: 7px;">
        <header class="header" style="width: 95%;">
            <table style="width: 100%; text-align: center;background:rgb(127, 191, 243); padding: 10px ; border-radius: 5px;">
                <tr>
                    <!-- <td style="text-align: right;"><button class="btn-menu" id="sideMenuBtn">☰ القائمة</button></td> -->
                    <!-- <td style="text-align: right;"><button class="btn-search" id="searchBtn">🔍 بحث</button></td> -->
                    <td style="text-align: left;"><button class="btn-print" onclick="window.print()">🖨️ طباعة</button></td>
                    <td style="text-align: center;"><span class="tital_pag">اضافة قيد</span></td>
                    <td style="text-align: left;"><button class="btn-back" onclick="window.location.href='main.php'">← العودة</button></td>
                </tr>
            </table>
        </header>
           
           <div class="divbod">
                <input type="text" name="" id="" placeholder="الوصف العام" class="inputosf" style="width: 30%;">
                <select name="" id="" class="selectmon">
                    <option value="">ر.ي</option>
                    <option value="">ر.س</option>
                    <option value="">$</option>
                </select><br>
                <div class="select_sanadsarf"  style="margin-bottom:  15px;">
                    <label for="">حساب الصندوق</label>
                    <select name="" id="" class="inputosfbox">
                        <option value="">الصندوق</option>
                        <option value="">البنك</option>
                    </select><br>
                </div>
                <input type="text" name="" id="" placeholder="التفاصيل"  class="inputosf mar" style="width: 97%;border-bottom:solid #9c9f9c 1px;margin-bottom:  15px;">
                <input type="text" name="" id="" placeholder="بحث عن حساب"  class="inputosf "style="width: 40%; border-bottom:solid #4bf906 2px;">
                <input type="number" name="" id="" placeholder="المبلغ" class="inputosf" style="width: 15%;margin-right: 30px;"><br>
                <input type="submit" value="علية" class="butlh ">
                <input type="submit" value="له" class="butal">

                <table class="table_geed">
                    <tr class="head_table">
                        <td>اسم الحساب</td>
                        <td>عليه</td>
                        <td>له</td>
                    </tr>
                </table>
           </div>
        </form> 
        <style>
                .header {
        background-color: #2196F3;
        color: white;
        padding: 1rem;
        text-align: center;
        /* position: fixed; */
        width: 95%;
    }
    /* عنوان الصفحة */
    .tital_pag{
    width:15px;
    font-size: 25px;
    font-weight: bolder;
    }
    .btn-back, .btn-print,  .btn-menu {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
    }

    .btn-back { background: #e74c3c; }
    .btn-print { background: #27ae60; }
    .btn-menu { background: #9b59b6; }



        </style>
</body>
</html>