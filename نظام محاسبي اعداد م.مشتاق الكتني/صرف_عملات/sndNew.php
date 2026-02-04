<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" dir="rtl">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="sndNew.css">
</head>
<body>
     
  <!-- اضافة فاتوره -->
  <main style="margin: 0px; padding: 0px;">
    <div id="dialog" style="margin: 0px; padding: 0px; width: 100%;">
              <form action="" method="post" class="form_sanadsarf" style=" width: 98%; text-align: center; margin: auto;">
                <header >
                    <td style="text-align: right; "> <span class="span_sanadsarf" style="direction: rtl; width: 100%; margin: 0px;">اضافة حساب جديد</span></td>
                    <hr>
                    <!-- <table class="table">
                        <tr>
                            <td style="text-align: right; "> <span class="span_sanadsarf" style="direction: rtl; ">اضافة حساب جديد</span></td>
                            <td style="text-align: left; ">  <input type="button" value="x" id="closeDialog" style="color: red; direction: ltr;" onclick="closse();"></td>
                        </tr>
                    </table> -->
                </header>
              
                <p class="p_sanadsarf" >الصندوق الرئيسي</p>
                <select name="" id="" class="select_sanadsarf" style=" width: 80%; margin: auto; padding: 3px;">
                    <option value="" >العملاء</option>
                    <option value="">الموردين</option>
                    <option value="">المصاريف</option>
                    <option value="">الموضفين</option>
                    <option value="">الاصول</option>
                </select><br>
                <input type="text" placeholder="الاسم" class="inputte" style=" width: 80%; margin: 5px;margin-bottom: 5px; padding: 2px;">
                <input type="number" name="" id="" placeholder="رقم الهاتف" class="inputte">
                <input type="number" name="" id="" placeholder="سقف المديونيه" class="inputte" style="width: 20%;">
                <input type="text" name="" id="" placeholder="ملاحظات" class="inputte"style="display: block; width: 80%; margin : auto; margin-top: 9px; padding: 2px;"><br>
                <!-- <br> -->
                <label for="masseg" class="label_sanadsarf  table_sanad" style="margin-left: 25px;">طريقة ارسال الرسالة</label>
                <input type="radio" name="masseg" id="واتساب">
                    <label for="واتساب"style="color: blue;">واتساب</label>
                <input type="radio" name="masseg" id="SMS">
                    <label for="SMS" style="color: red; font: 50px;">SMS</label><br>
                <input type="text" name="" id="" placeholder="الرصيد الافتتاحي" class="inputte" style="margin: 10px 0px 10px 0px;">
                <input type="text" name="" id="" placeholder="الرقم الضريبي" class="inputte" style="margin: 10px 0px 10px 0px;"><br>
                <div class="div_chos_lh_or_aleh" style="margin: 7px 0px 7px 0px;">
                    <input type="radio" name="yo" id="له" cass="lh">
                        <label for="له" style="color: blue;" class="lhleb">له</label>
                    <input type="radio" name="yo" id="عليه" class="aleh">
                        <label for="عليه" style="color: red ; font: 50px;" class="alehleb">عليه</label>
                </div>
                <input type="submit" value="حفظ" class="but" style="background-color: blue; ">
                <input type="submit" value="اغلاق" class="but" style=" background-color: #ff14cc;">
              </form></div>
    </dialog>
  </main>

    <!-- الصفحة الرئيسية -->
    <!-- <script src="AddAccound.js"></script> -->
    
    <!-- اضافة فاتوره -->
    <!-- <script src="./index.js"></script>
    <script src="script.js"></script> -->

</body>
</html>