<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Exercise 10</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<?php
$apiUrl = "http://localhost:8081/Lap-02/Exercies10.php/api.php";

$json = file_get_contents($apiUrl);
if ($json === false) die("Không gọi được API!");

$cameras = json_decode($json, true);
if (!is_array($cameras)) die("JSON không hợp lệ!");

function vnd($n) {
  return number_format($n, 0, ",", ".") . " đ";
}
function off($new, $old) {
  if ($old <= 0) return 0;
  return round((($old - $new) / $old) * 100);
}
?>

<h2>Danh sách máy ảnh</h2>

<div class="container">
<?php foreach ($cameras as $cam): ?>
  <div class="item">
    <img src="images/<?php echo $cam['img']; ?>">
    <div class="name"><?php echo $cam['name']; ?></div>
    <div class="new"><?php echo vnd($cam['new']); ?></div>
    <div class="old"><?php echo vnd($cam['old']); ?></div>
    <div class="off">-<?php echo off($cam['new'], $cam['old']); ?>%</div>
  </div>
<?php endforeach; ?>
</div>

</body>
</html>
