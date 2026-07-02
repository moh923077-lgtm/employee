<?php include 'db.php'; 
if(isset($_POST['submit'])) {
    $name = $_POST['name']; $email = $_POST['email'];
    $phone = $_POST['phone']; $job = $_POST['job']; $salary = $_POST['salary'];
    $sql = "INSERT INTO employees (name, email, phone, job_title, salary) VALUES ('$name', '$email', '$phone', '$job', '$salary')";
    if(mysqli_query($conn, $sql)) { header("Location: index.php"); }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة موظف</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 400px; }
        h3 { color: #1a73e8; text-align: center; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; outline: none; }
        input:focus { border-color: #1a73e8; }
        button { width: 100%; padding: 12px; background: #1a73e8; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; transition: 0.3s; }
        button:hover { background: #1557b0; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="form-card">
        <h3>إضافة موظف جديد</h3>
        <form method="post">
            <input type="text" name="name" placeholder="اسم الموظف الكامل" required>
            <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            <input type="text" name="phone" placeholder="رقم الهاتف">
            <input type="text" name="job" placeholder="المسمى الوظيفي">
            <input type="number" name="salary" placeholder="الراتب">
            <button type="submit" name="submit">حفظ الموظف</button>
            <a href="index.php" class="back-link">← العودة للقائمة الرئيسية</a>
        </form>
    </div>
</body>
</html>