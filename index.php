<?php
$message = "";
//التاكد من ان البيانات ارسلت عبرطريقة post
if ($_server["request_method"]=="post"){
//استلام البيانات وتطهيرهالحماية التطبيق 
$name = strip_tags(trim($_post['name']));
$email=filter_var(trim($_post['email']) , filtar_sanitize_email);
$student_id = strip_tags(trim($_post['student_id']));
$year = strip_tags(trim($_post['year']));
$batch = strip_tags(trim($_post['batch']));
//تجميع البيانات في المصفوفة واحدة 
$student_data = ['name' => $name,
'email' => $email,
 'student_id' => $student_id,
 'year' => $year,
 'batch' => $batch];
 //لحفظها كسطر واحد دون تداخل البيانات jsonتحويل المصفوفة الي صيغة
 $json_data = json_encode($student_data,json_unescaped_unicode) . "\n";
 //تحديد اسم الملف النص
 $file = 'student.txt';
 //لضمان اضافة البيانات الجديدة دون مسح السجلات القديمة file_appendاستخدام الرمز 
 file_put_contents($file, $json_data,file_append | lock_ex);
 //اعادة توجيه المستخدم تلقائياالي الصفحة الرئيسيةلرؤية الجدول المحدث
 header("location: index.php");
 exit();
}
else{
    echo "الرجاءادخال جميع الحقول المطلوبة.";  
    }
 {
   //حماية الملف من الدخول المباشر بدون ارسال النموزج
   header("location:index.php");
   exit();
 }
 ?>
<!DOCTYPE html>
<html lang="ar">
  <head>
    <meta charset="UTF-8">
    <title>نموزج تسجيل الطالب</title>
    <link rel="stylesheet" href="style.css">
</head>
    <body>
        <div class="contaner">
            <h1>نموذج تسجيل الطلاب</h1>
            <?php echo $message;?>
            <!--نموذج ادخال البيانات بطريقة post-->
            <form action="students.php" method="post">
                <div class="form-group">
                    <label for="name">اسم الطالب:></label>
        <input type="text" id="name" name="email" required> 
        </div>
        <div class="form-group">
    <label for="email">عنوان البريد الالكتروني:</label>
    <input type="email" id="email"name="email"required>
</div>
<div class="form-group">
    <label for="student-id">رقم الطالب:</label>
<input type="text" id="student_id" name="student_id" required>
</div>
<div class="from-group">
    <label for="year">سنة الدراسية:</label>
    <select id="year" name="year"required>
        <option value="">اخترالسنة...</option>
        <option value="السنة الاولي">السنة الاولي</option>
       <option value="السنة الثانية">السنة الثانية</option> 
        <option value="السنة الثالثة">السنة الثالثة</option>
        <option value="السنة الرابعة">السنة الرابعة</option> 
    </select>
</div>
<div class="from-group">
    <label for="batch">اسم الدفعة:</label>
<input type="text" id="batch" name="batch" required>
</div>
<button type="submit">تسجيل الطالب </button>
</form>
<a href="index.html.php.html" class="nav-link">الطلاب المسجلون</a>
<!--جدول عرض الطلاب المسجلين-->
<table>
    <a href="style.css" class="nav-link">الطلاب المسجلون</a>
    <thead>
        <tr>
            <th>اسم الطالب</th>
            <th>رقم الطالب</th>
            <th>سنة الدراسة</th>
            <th>اسم الدفعة</th>
            </tr>
    </thead>
    <tbody> 
