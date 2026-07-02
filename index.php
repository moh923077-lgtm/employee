<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نظام إدارة الموظفين</title>
    <style>
        /* تنسيقات عامة */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f2f5; margin: 0; padding: 20px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        
        /* العنوان والزر العلوي */
        h2 { color: #1a73e8; text-align: center; margin-bottom: 25px; border-bottom: 2px solid #e8f0fe; padding-bottom: 10px; }
        .btn-add { background-color: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; margin-bottom: 20px; transition: 0.3s; }
        .btn-add:hover { background-color: #218838; }

        /* تنسيق الجدول */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; overflow: hidden; border-radius: 8px; }
        th { background-color: #1a73e8; color: white; padding: 15px; text-align: center; }
        td { padding: 12px; border-bottom: 1px solid #eee; text-align: center; color: #444; }
        tr:hover { background-color: #f8f9fa; }

        /* أزرار العمليات */
        .btn-action { padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 14px; margin: 0 2px; color: white; }
        .edit { background-color: #ffc107; color: #000; }
        .delete { background-color: #dc3545; }
        .edit:hover { opacity: 0.8; }
        .delete:hover { opacity: 0.8; }
    </style>
</head>
<body>
    <div class="container">
        <h2>نظام إدارة الموظفين (Employee Management)</h2>
        <a href="add.php" class="btn-add">إضافة موظف جديد +</a>
        <table>
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>البريد</th>
                    <th>الهاتف</th>
                    <th>الوظيفة</th>
                    <th>الراتب</th>
                    <th>العمليات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM employees");
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['job_title']}</td>
                        <td style='font-weight:bold; color:#28a745;'>{$row['salary']}</td>
                        <td>
                            <a href='edit.php?id={$row['id']}' class='btn-action edit'>تعديل</a>
                            <a href='delete.php?id={$row['id']}' class='btn-action delete' onclick='return confirm(\"هل أنت متأكد؟\")'>حذف</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>