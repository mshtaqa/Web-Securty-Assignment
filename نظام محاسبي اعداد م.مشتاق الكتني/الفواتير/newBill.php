<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NewBill</title>
    <link rel="stylesheet" href="newBill.css">
    <!-- <meta http-equiv="refresh" content="3"> -->
</head>
<body>

    <div class="divbody">
        <header class="header" style="width: 93%;">
            <table style="width: 100%; text-align: center;">
                <tr>
                    <td style="text-align: right;"><button class="btn-search" id="searchBtn">🔍 بحث</button></td>
                    <td style="text-align: center;"><span class="tital_pag">اضافة فاتورة</span></td>
                    <td style="text-align: left;"><button class="btn-print" onclick="window.print()">🖨️ طباعة</button></td>
                    <td style="text-align: left;"><button class="btn-back" onclick="window.location.href='main.php'">← العودة</button></td>
                </tr>
            </table>
        </header>

        <form action="" method="post">
                <div class="divnumBill">
                    <input type="number" name="" id="" placeholder="رقم الفاتورة" class="numBill">
                    <label for="" class="labelNuBi">فاتورة بيع نقدا</label>
                </div>
                <div class="select_sanadsarf"  style="margin-bottom:  15px;">
                    <label for="">حساب الصندوق</label>
                    <select name="" id="" class="inputosfbox">
                        <option value="">الصندوق</option>
                        <option value="">البنك</option>
                    </select><br>
                </div>
        
                    <table class="table_chose">
                        <tr class="">
                            <td>
                                <input type="radio" name="العمليه" id="بيع" >
                                <label for="بيع" class="green">بيع</label>
                            </td>
                            <td>
                                <inpuSt type="radio" name="العمليه" id="شراء">
                                <label for="شراء" class="red">شراء</label > 
                            </td>
                            <td></td>
                            <td>
                                <input type="radio" name="الدفع" id="نقد">
                                <label for="نقد" class="green">نقد</label>
                            </td>
                            <td>
                                <input type="radio" name="الدفع" id="اجل">
                                <label for="اجل" class="red">اجل</label>
                            </td>
                            <td>
                                <input type="checkbox" name="" id="مرتجع">
                                <label for="مرتجع" class="red">مرتجع</label>
                            </td>
                        </tr>
                    </table>
                    <div class="select_sanadsarf"  style="margin-bottom:  15px;">
                        <input type="text" name="" id="" placeholder="بحث عن حساب"  class="inputosf "style="width: 40%; border-bottom:solid #4bf906 2px;">
                    </div>
                <div>
                    <img src="img/emp.png" alt=""class="img">
                    <input type="text" name="" id="" placeholder="ملاحظات" class="inputosf" style="width: 30%;">
                    <select name="" id="" class="selectmon">
                        <option value="">ر.ي</option>
                        <option value="">ر.س</option>
                        <option value="">$</option>
                    </select>
                </div>
                <div class="">
                    <img src="img/emp.png" alt="" class="img">
                    <input type="text" name="" id="" placeholder="بحث عن صنف" class="inputosf" style="width: 25%;">
                    <input type="number" name="" id="" placeholder="العدد" class="inputosf" style="width: 10%;">
                    <input type="number" name="" id="" placeholder="السعر" class="inputosf" style="width: 15%;">
                    <img src="img/emp.png" alt="" class="img">
                </div>
                <div class="border_submit">
                    <input type="submit" value="اضافة صنف جديد" class="butlh " style="  color: rgb(29, 9, 247);" >
                </div>
                <table class="table_geed">
                    <tr class="head_table">
                        <td>اسم </td>
                        <td>الوحدة</td>
                        <td>العدد</td>
                        <td>السعر</td>
                    </tr>
                </table>
        </form>
        <br><br><br><br><br><br><br><br><br>
        <form action="" method="get">
            <table class="table_end">
                <tr class="head_table">
                    <td>
                        <label style="  color: rgb(255, 7, 7);" >عدد الصنف</label>
                        <input type="number" name="" id="" placeholder="0.00" class="resu">
                    </td>
                    <td class="val">
                        <label style="  color:  rgb(3, 3, 5);" >الاجمالي</label>
                        <input type="number" name="" id="" placeholder="0.00" class="resu val">
                    </td>
                </tr>

                <tr class="head_table">
                    <td></td>
                    <td class="val">
                        <label style="  color:  rgb(3, 3, 5);" >الخصم</label>
                        <input type="number" name="" id="" placeholder="0.00" class="resu val">
                    </td>
                </tr>

                <tr class="head_table">
                    <td>
                        <label style="  color: rgb(4, 170, 13);" >المبلغ المستلم</label>
                        <input type="number" name="" id="" placeholder="0.00" class="resu">
                    </td>
                    <td class="val">
                        <label style="  color:  rgb(3, 3, 5);" >الضريبه</label>
                        <input type="number" name="" id="" placeholder="0.00" class="resu val">
                    </td>
                </tr>
                <tr class="head_table">
                    <td></td>
                    <td class="val">
                        <label style="  color: rgb(3, 3, 5);" >اجور النقل</label>
                        <input type="number" name="" id="" placeholder="0.00" class="resu val">
                    </td>
                </tr>
                <tr class="head_table">
                    <td>
                        <label for="" style="  color: rgb(29, 9, 247);" >نسبة الضريبة</label>
                        <input type="number" name="" id="" placeholder="0.00" class="resu">
                    </td>
                    <td class="val">
                        <label for="" style="  color:  rgb(3, 3, 5);" >صافي الفاتورة</label>
                        <input type="number" name="" id="" placeholder="0.00" class="resu val">
                    </td>
                </tr>
            </table>
        </form>
    </div>
    <style>
        /* الرأس */
    .header {
        display: flex;
        gap: 15px;
        padding: 20px;
        background: #2c3e50;
        color: white;
        border-radius: 10px;
    }
    /* عنوان الصفحة */
    .tital_pag{
        /* padding: 13px; */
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