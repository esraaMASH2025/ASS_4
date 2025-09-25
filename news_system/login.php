<?php
include "config.php";
if ($_POST) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $res = $mysqli->query("SELECT * FROM users WHERE email='$email'");
    $row = $res->fetch_assoc();
    if ($row && password_verify($pass, $row['password'])) {
        $_SESSION['user_id'] = $row['id'];
        header("Location: dashboard.php");
    } else {
        $msg = "❌ بيانات خاطئة!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>تسجيل دخول</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h2>تسجيل دخول</h2>
<?php if(isset($msg)) echo "<div class='alert alert-danger'>$msg</div>"; ?>
<form method="post" class="w-50">
  <div class="mb-3">
    <label class="form-label">الإيميل</label>
    <input type="email" name="email" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">كلمة المرور</label>
    <input type="password" name="password" class="form-control">
  </div>
  <button type="submit" class="btn btn-success">دخول</button>
</form>
</body>
</html>
