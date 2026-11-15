<?
/**
 * Lab 1 - lab1_Dev
 * الكود الابتدائي لتشغيل المختبر الأول
 * الطالب: عبدالله عبدالوهاب صالح العميسي
 * المجموعة: A4
 */
$student_name = "عبدالله عبدالوهاب صالح العميسي";
$group = "A4";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Lab 1 - Development</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; text-align: center; padding: 50px; }
        .container { background: #fff; padding: 30px; border-radius: 8px; max-width: 600px; margin: auto; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; }
    </style>
</head>
<body>
    <div class="container">
        <h1>مرحباً بكم في مجلد lab1_Dev</h1>
        <p>هذا هو الكود الابتدائي لمختبر البرمجة بلغة PHP.</p>
        <p>إعداد الطالب: <?php echo $student_name; ?> | المجموعة: <?php echo $group; ?></p>
    </div>
</body>
</html>
