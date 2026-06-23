 <?php
 //تحقق مما اذا كان الملف موجود يحتوي علي البيانات
 $file='student.txt';
 if(file_exists($file) && filesize($file) > 0){
//قراءة الملف سطرا بسطر
$lines =file($file,file_ignore_new_lines | file skip_empty_lines);
foreach ($lines as $line) { 
// فك وتشفير المصفوفة وتحويله مجددا
$student=json_decode($line,true);
if($student) 
{
    echo "<tr>";
        echo "<td>".htmlspecialchars($tudent['name']) ."</td>";
        echo "<td>".htmlspecialchars($tudent['student_id']) ."</td>";
         echo "<td>".htmlspecialchars($tudent['year']) ."</td>";
          echo "<td>".htmlspecialchars($tudent['batch']) ."</td>";
          echo "</tr>";
}
}
 }
else{
    echo "<tr><td colspan='4' class='empty-msg'>لايوجد طلاب مسجلون حاليا.</td></tr>";
} 
?>    