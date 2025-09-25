<?php
include "config.php";
if ($_POST) {
    $name = $_POST['name'];
    $mysqli->query("INSERT INTO categories (name) VALUES ('$name')");
    echo "<div class='alert alert-success'>تمت إضافة الفئة <a href='view_categories.php'>عرض الفئات</a></div>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>إضافة فئة</title>
<?php include "head_links.php"; ?>
</head>
<body class="container mt-5">
<h3>➕ إضافة فئة</h3>
<form method="post" class="w-50">
  <div class="mb-3">
    <label class="form-label">اسم الفئة</label>
    <input type="text" name="name" class="form-control">
  </div>
  <button type="submit" class="btn btn-primary">حفظ</button>
</form>
</body>
</html>


