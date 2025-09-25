<?php
include "config.php";
if ($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $mysqli->query("INSERT INTO users (name,email,password) VALUES ('$name','$email','$hash')");
    echo "<div class='alert alert-success'>تم التسجيل <a href='login.php'>تسجيل دخول</a></div>";
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>تسجيل</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h2>تسجيل مستخدم جديد</h2>
<form method="post" class="w-50">
  <div class="mb-3">
    <label class="form-label">الاسم</label>
    <input type="text" name="name" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">الإيميل</label>
    <input type="email" name="email" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">كلمة المرور</label>
    <input type="password" name="password" class="form-control">
  </div>
  <button type="submit" class="btn btn-primary">تسجيل</button>
</form>
</body>
</html>


