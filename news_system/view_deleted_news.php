<?php
include "config.php";
$res = $mysqli->query("SELECT news.*, categories.name AS cname FROM news 
                       JOIN categories ON news.category_id=categories.id 
                       WHERE status='deleted'");
?>
<!DOCTYPE html>
<html>
<head>
<title>الأخبار المحذوفة</title>
<?php include "head_links.php"; ?>
</head>
<body class="container mt-5">
<h3>🗑 الأخبار المحذوفة</h3>
<table class="table table-dark">
<tr>
  <th>#</th><th>العنوان</th><th>الفئة</th><th>التفاصيل</th><th>صورة</th>
</tr>
<?php while ($row = $res->fetch_assoc()) { ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['title'] ?></td>
  <td><?= $row['cname'] ?></td>
  <td><?= $row['details'] ?></td>
  <td><?php if($row['image']) echo "<img src='uploads/".$row['image']."' width='100'>"; ?></td>
</tr>
<?php } ?>
</table>
</body>
</html>

