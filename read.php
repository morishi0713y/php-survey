<?php
// ① 表示用の変数を用意する
$rows = '';

// ② CSV ファイルを開く（r = 読み込みだけ）
$file = fopen('data/data.csv', 'r');
flock($file, LOCK_EX);

// ③ 1行ずつ読み込んで、表の行（<tr>）にする
if ($file) {
  while ($line = fgetcsv($file)) {
    $rows .= '<tr>';
    foreach ($line as $value) {
      $rows .= '<td>' . htmlspecialchars($value, ENT_QUOTES) . '</td>';
    }
    $rows .= '</tr>';
  }
}

// ④ ロックを外して閉じる
flock($file, LOCK_UN);
fclose($file);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>みんなの回答</title>
</head>
<body>
  <h1>みんなの回答</h1>
  <table border="1">
    <tr>
      <th>日時</th><th>名前</th><th>出身</th><th>行きたい場所</th><th>理由</th>
    </tr>
    <?= $rows ?>
  </table>
  <p><a href="index.php">アンケートに戻る</a></p>
</body>
</html>