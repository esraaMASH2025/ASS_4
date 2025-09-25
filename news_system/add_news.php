<?php
include "config.php";
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

if ($_POST) {
    $title = $_POST['title'];
    $details = $_POST['details'];
    $cat = $_POST['category'];
    $uid = $_SESSION['user_id'];
    $image = "";

    if (!empty($_FILES['image']['name'])) {
        $image = time()."_".$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$image);
    }

    $mysqli->query("INSERT INTO news (title, details, image, category_id, user_id) 
                    VALUES ('$title','$details','$image','$cat','$uid')");
    echo "<div class='alert alert-success'>تمت إضافة الخبر <a href='view_news.php'>عرض الأخبار</a></div>";
}
$cats = $mysqli->query("SELECT * FROM categories");
?>
<!DOCTYPE html>
<html>
<head>
<title>إضافة خبر</title>
<?php include "head_links.php"; ?>
</head>
<body class="container mt-5">
<h3>📰 إضافة خبر</h3>
<form method="post" enctype="multipart/form-data" class="w-75">
  <div class="mb-3">
    <label class="form-label">العنوان</label>
    <input type="text" name="title" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">التفاصيل</label>
    <textarea name="details" class="form-control"></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">الفئة</label>
    <select name="category" class="form-select">
      <?php while($c = $cats->fetch_assoc()) { ?>
        <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
      <?php } ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">الصورة</label>
    <input type="file" name="image" class="form-control">
  </div>
  <button type="submit" class="btn btn-primary">حفظ</button>
</form>
</body>
</html>
