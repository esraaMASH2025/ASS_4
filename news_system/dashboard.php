<?php
include "config.php";
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>لوحة التحكم</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h2>لوحة التحكم</h2>
<div class="list-group">
  <a href="add_category.php" class="list-group-item list-group-item-action">➕ إضافة فئة</a>
  <a href="view_categories.php" class="list-group-item list-group-item-action">📂 عرض الفئات</a>
  <a href="add_news.php" class="list-group-item list-group-item-action">📰 إضافة خبر</a>
  <a href="view_news.php" class="list-group-item list-group-item-action">📋 عرض الأخبار</a>
  <a href="view_deleted_news.php" class="list-group-item list-group-item-action">🗑 عرض الأخبار المحذوفة</a>
  <a href="logout.php" class="list-group-item list-group-item-action text-danger">🚪 خروج</a>
</div>
</body>
</html>

