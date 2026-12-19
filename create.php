<?php
date_default_timezone_set('Asia/Tokyo');
// ① 送られたデータを受け取る
$name = $_POST['name'];
$country = $_POST['country'];
$spot = $_POST['spot'];
$reason = $_POST['reason'];
$date = date('Y-m-d H:i');

// ② 1件分を配列にまとめる
$row = [$date, $name, $country, $spot, $reason];

// ③ CSV ファイルを開く（a = 追加で書き込む。なければ作る）
$file = fopen('data/data.csv', 'a');
flock($file, LOCK_EX);

// ④ 配列を CSV の1行として書き込む
fputcsv($file, $row);

// ⑤ ロックを外して閉じる
flock($file, LOCK_UN);
fclose($file);

// ⑥ 一覧画面に移動する
header('Location: read.php');
exit();