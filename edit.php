<?php 
include 'db.php'; 

// 1. جلب البيانات الحالية للموظف لعرضها في النموذج
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $res = mysqli_query($conn, "SELECT * FROM employees WHERE id=$id");
    $row = mysqli_fetch_assoc($res);
}

// 2. معالجة عملية التحديث عند الضغط على الزر
if(isset($_POST['update'])) {
    $id = $_POST['id']; // معرف الموظف
    $name = $_POST['name']; 
    $email = $_POST['email'];
    $phone = $_POST['phone']; 
    $job = $_POST['job']; 
    $salary = $_POST['salary'];
    
    // تحديث كافة الحقول في قاعدة البيانات
    $sql = "UPDATE employees SET 
            name='$name', 
            email='$email', 
            phone='$phone', 
            job_title='$job', 
            salary='$salary' 
            WHERE id=$id";
            
    if(mysqli_query($conn, $sql)) { 
        header("Location: index.php"); // العودة للرئيسية بعد النجاح
        exit();
    } else {
        echo "خطأ في التحديث: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل كافة بيانات الموظف</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .form-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 450px; }
        h3 { color: #ffc107; text-align: center; margin-bottom: 20px; border-bottom: 2px solid #fff3cd; padding-bottom: 10px; }
        label { font-size: 14px; color: #555; font-weight: bold; display: block; margin-top: 10px; }
        input { width: 100%; padding: 12px; margin: 5px 0 15px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; outline: none; transition: 0.3s; }
        input:focus { border-color: #ffc107; box-shadow: 0 0 5px rgba(255, 193, 7, 0.2); }
        button { width: 100%; padding: 12px; background: #ffc107; color: #000; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; margin-top: 10px; transition: 0.3s; }
        button:hover { background: #e0a800; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #666; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="form-card">
        <h3>تعديل الملف الشخصي</h3>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <label>الاسم الكامل</label>
            <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
            
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" value="<?php echo $row['email']; ?>" required>
            
            <label>رقم الهاتف</label>
            <input type="text" name="phone" value="<?php echo $row['phone']; ?>">
            
            <label>المسمى الوظيفي</label>
            <input type="text" name="job" value="<?php echo $row['job_title']; ?>">
            
            <label>الراتب (شيكل/دولار)</label>
            <input type="number" step="0.01" name="salary" value="<?php echo $row['salary']; ?>">
            
            <button type="submit" name="update">حفظ كافة التعديلات</button>
            <a href="index.php" class="back-link">← إلغاء والعودة للقائمة</a>
        </form>
    </div>
</body>
</html>