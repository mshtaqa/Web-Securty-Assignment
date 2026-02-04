<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: Login.php");
    exit;
}
 echo "مرحباً، " . htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8');

?>
<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="indexss10.css">


<style>
  body { font-family: 'Cairo', sans-serif; }

  #sidebar {
      position: fixed;
      top: 0;
      right: -320px; 
      width: 320px;
      height: 100vh;
      z-index: 2000;
      transition: all 0.5s cubic-bezier(0.77, 0, 0.175, 1);
      box-shadow: -10px 0 25px rgba(0,0,0,0.2);
      background: #ffffff;
      overflow-y: auto;
  }

  #sidebar.active { right: 0; }

  .side-header {
      background: linear-gradient(135px, #1a2a6c, #b21f1f, #fdbb2d);
      padding: 30px 20px;
      text-align: center;
      color: white;
      margin-bottom: 10px;
  }

  .side-header img {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      border: 3px solid rgba(255,255,255,0.3);
      margin-bottom: 15px;
  }

  .sidebar-content ul { padding: 0; margin: 0; list-style: none; }
  
  .sidebar-content li a {
      display: flex;
      align-items: center;
      padding: 15px 25px;
      color: #444;
      text-decoration: none;
      font-weight: 600;
      border-bottom: 1px solid #f0f0f0;
      transition: 0.3s;
  }

  .sidebar-content li a:hover {
      background-color: #f8f9fa;
      color: #b21f1f;
      padding-right: 35px; 
  }

  .sidebar-content li a .icon {
      font-size: 20px;
      margin-left: 15px;
      width: 30px;
      text-align: center;
  }

  #overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.6);
      backdrop-filter: blur(3px);
      display: none;
      z-index: 1500;
  }

  #toggle-button {
      position: fixed;
      top: 20px;
      right: 20px; 
      z-index: 2100;
      background: #ffffff;
      color: #b21f1f;
      border: none;
      font-size: 24px;
      width: 50px;
      height: 50px;
      border-radius: 12px;
      cursor: pointer;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      justify-content: center;
  }
</style>
</head>

<body>

<button id="toggle-button">☰</button>
<div id="overlay"></div>

<div id="sidebar" style="background-image: url('images/bod.jpg');">
  <aside class="sidebar">
    <div class="side-inner align-items-end">
      <div class="avartar" style="text-align: center; padding-top: 20px;">
          <img src="img/shaar.png" alt="" class="img" style="width: 100px; height: 100px; border-radius: 50px;">
          <div class="avartar-picker">
            <span>نظام توفير الالكتروني</span>
            <h4 style="padding-bottom: 0px; margin-top: 4px;"> لادارة المراكز التجارية</h4>
            <hr>
          </div>
      </div>

      <div class="sidebar-content featured-users" style="padding: 10px;">
          <ul class="ddd">
            <li class="person"><a href="#" class="d-flex align-items-center" style="text-decoration: none;"><span>👨🏻‍💼</span> <span class="user-name">ادارة المستخدمين</span></a></li>
            <li class="person"><a href="#" class="d-flex align-items-center" style="text-decoration: none;"><span>📰</span> <span class="user-name">ملف الاصناف</span></a></li>
            <li class="person"><a href="#" class="d-flex align-items-center" style="text-decoration: none;"><span>💰</span> <span class="user-name">قائمة الدخل-الارباح</span></a></li>
            <li class="person"><a href="#" class="d-flex align-items-center" style="text-decoration: none;"><span>📁</span> <span class="user-name"> ملف المخازن</span></a></li>
            <li class="person"><a href="#" class="d-flex align-items-center" style="text-decoration: none;"><span>💵</span> <span class="user-name">ملف العملات الاجنبيه</span></a></li>
            <li class="person"><a href="#" class="d-flex align-items-center" style="text-decoration: none;" onclick="window.location.href='../الحركات/سجل_العمليات/ReviewMov.php'"><span>📝</span> <span class="user-name"> سجل العمليات </span></a></li>
            <li class="person"><a href="#" class="d-flex align-items-center" style="text-decoration: none;"><span>📝</span> <span class="user-name">الجرد</span></a></li>
            <li class="person"><a href="#" class="d-flex align-items-center" style="text-decoration: none;"><span>📝</span> <span class="user-name">تفاصيل كل المبالغ</span></a></li>
            <li class="person"><a href="#" class="d-flex align-items-center" style="text-decoration: none;" onclick="window.location.href='../الحركات/ReviewMov.php'"><span>📝</span> <span class="user-name">مراجعة الحركات</span></a></li>
            <li class="person"><a href="#" class="d-flex align-items-center" style="text-decoration: none;" onclick="window.location.href='../index.php'"><span>📝</span> <span class="user-name">تسجيل الخروج</span></a></li>
          </ul>
      </div>
    </div>
  </aside>
</div>

<div class="div_head">
    <p class="UP" style="width: 100%;">نظام محاسبي </p>
</div>

<div class="div_body">
    <form action="indexss10.php" method="post">
        <div>
            <table class="table1">
                <tr class="tr_TB ww">
                    <td class="tab1_td_green" onclick="window.location.href='سند_قبض/newBill.php'">سند صرف/قبض</td>
                    <td class="tab1_td_green" onclick="window.location.href='سند_جديد/newBill.php'">سند جديد</td>
                    <td class="tab1_td_green" onclick="window.location.href='../القيود/multygeed.php'">قيد متعدد</td>
                </tr>
                <tr class="tr_center ww">
                   <td class="tab1_td_reed" onclick="window.location.href='../الفواتير/newBill.php'">فاتورة جديدة </td>
                   <td class="tab1_td_reed" onclick="window.location.href='حوالة_جديدة/newBill.php'">حوالة جديدة</td>
                   <td class="tab1_td_reed" onclick="window.location.href='../الطلبات/index.php'">عروض/طلبيات</td>
                </tr>
                <tr class="tr_TB ww">
                    <td class="tab1_td_green" onclick="window.location.href='../الحركات/ReviewMov.php'">مراجعة الحركات</td>
                    <td class="tab1_td_green" onclick="window.location.href='../صرف_عملات/sndNew.php'">صرف عملات</td>
                    <td class="tab1_td_green" onclick="window.location.href='الحسابات/ReviewMov.php'">كشف الحسابات</td>
                </tr>
            </table>

            <table class="table2">
                <tr>
                    <td onclick="window.location.href='../العملاء/clients/index.php'"><div class="inner"><img src="images/us.png"><span>العملاء</span></div></td>
                    <td onclick="window.location.href='../الموردون/index.php'"><div class="inner"><img src="images/asoul.png"><span>الموردين</span></div></td>
                    <td onclick="window.location.href='../الطلبات/index.php'"><div class="inner"><img src="images/z.png"><span>طلبيات الزبائن</span></div></td>
                </tr>
                <tr>
                    <td onclick="window.location.href='../المصروفات/Expenses.php'"><div class="inner"><img src="images/Scr.png"><span>المصاريف</span></div></td>
                    <td onclick="window.location.href='../الموظفين/index.php'"><div class="inner"><img src="images/User.png"><span>الموضفين</span></div></td>
                    <td onclick="window.location.href='../الايرادات/ادارة_الايرادات/Ayradat.html'"><div class="inner"><img src="images/asoul.png"><span>الايرادات</span></div></td>
                </tr>
                <tr>
                    <td onclick="window.location.href='../المبيعات/index.php'"><div class="inner"><img src="images/programming.png"><span>المبيعات</span></div></td>
                    <td onclick="window.location.href='../المشتريات/index.php'"><div class="inner"><img src="images/research.png"><span>المشتريات</span></div></td>
                    <td onclick="window.location.href='../المخازن/Stores.php'"><div class="inner"><img src="images/teacher.png"><span>المخزون</span></div></td>
                </tr> 
                <tr>
                    <td onclick="window.location.href='../الاصول/Assets.php'"><div class="inner"><img src="images/teacher.png"><span>الاصول</span></div></td>
                    <td onclick="window.location.href='../الصناديق/Funds.php'"><div class="inner"><img src="img/asoul.png"><span>الصناديق والبنوك</span></div></td>
                    <td onclick="window.location.href='../التقارير/Reports.php'"><div class="inner"><img src="images/kas.png"><span>التقارير</span></div></td>
                </tr>
            </table>

            <div style="overflow-x: auto;" class="div_tablenew">
                <table class="tablenew">
                    <tr><th>الايرادات</th><th>المصروفات</th><th>الارباح</th><th>الخسائر</th></tr>
                    <tr><th>90</th><th>80</th><th>47</th><th>0</th></tr>
                </table>
            </div>
        </div>
    </form>
</div>

<main>
    <dialog id="dialog">
          <form action="" method="post" class="form_sanadsarf">
            <header>
                <table class="table" style="width: 100%;">
                    <tr>
                        <td style="text-align: right;"> <span class="span_sanadsarf">اضافة حساب جديد</span></td>
                        <td style="text-align: left;"> <input type="button" value="x" style="color: red;" onclick="document.getElementById('dialog').close();"></td>
                    </tr>
                </table>
            </header>
            <p class="p_sanadsarf">الصندوق الرئيسي</p>
            <select class="select_sanadsarf" style="display: block; width: 80%; margin: auto;">
                <option>العملاء</option>
                <option>الموردين</option>
                <option>المصاريف</option>
                <option>الموضفين</option>
            </select><br>
            <input type="text" placeholder="الاسم" class="inputte" style="display: block; width: 80%; margin: auto; margin-bottom: 5px;">
            <input type="number" placeholder="رقم الهاتف" class="inputte">
            <input type="number" placeholder="سقف المديونيه" class="inputte" style="width: 20%;">
            <input type="text" placeholder="ملاحظات" class="inputte" style="display: block; width: 80%; margin: auto; margin-top: 5px;"><br>
            <label class="label_sanadsarf">طريقة ارسال الرسالة</label>
            <input type="radio" name="masseg" id="واتساب"><label for="واتساب" style="color: blue;">واتساب</label>
            <input type="radio" name="masseg" id="SMS"><label for="SMS" style="color: red;">SMS</label><br>
            <input type="submit" value="حفظ" class="but" style="background-color: blue;">
          </form>
    </dialog>
</main>

<script>
    const btn = document.getElementById('toggle-button');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    btn.onclick = function() {
        sidebar.classList.toggle('active');
        overlay.style.display = sidebar.classList.contains('active') ? 'block' : 'none';
    };

    overlay.onclick = function() {
        sidebar.classList.remove('active');
        overlay.style.display = 'none';
    };
</script>



</body>
</html>