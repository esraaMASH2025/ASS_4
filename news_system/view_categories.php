<?php
include "config.php";
$res = $mysqli->query("SELECT * FROM categories");
?>
<!DOCTYPE html>
<html>
<head>
<title>عرض الفئات</title>
<?php include "head_links.php"; ?>
</head>
<body class="container mt-5">
<h3>📂 الفئات</h3>
<table class="table table-bordered">
<tr><th>#</th><th>اسم الفئة</th></tr>
<?php while ($row = $res->fetch_assoc()) { ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['name'] ?></td>
</tr>
<?php } ?>
</table>
</body>
</html>



