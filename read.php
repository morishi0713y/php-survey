<?php
// ① 表示用の変数と、集計用の箱を用意する
$rows = '';
$counts = [];

// ② CSV ファイルがあるときだけ読み込む（まだ回答がないときのエラーを防ぐ）
if (file_exists('data/data.csv')) {
  $file = fopen('data/data.csv', 'r');
  flock($file, LOCK_EX);

  while ($line = fgetcsv($file)) {
    // 表の行を作る
    $rows .= '<tr>';
    foreach ($line as $value) {
      $rows .= '<td>' . htmlspecialchars($value, ENT_QUOTES) . '</td>';
    }
    $rows .= '</tr>';

    // 行きたい場所（4列目＝番号3）を数える
    $spot = $line[3];
    if (isset($counts[$spot])) {
      $counts[$spot] = $counts[$spot] + 1;
    } else {
      $counts[$spot] = 1;
    }
  }

  flock($file, LOCK_UN);
  fclose($file);
}

// ③ 人数の多い順に並べかえる
arsort($counts);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>みんなの回答</title>
</head>
<body>
  <h1>みんなの回答</h1>

  <h2>行きたい場所ランキング</h2>
  <div style="max-width: 600px;">
    <canvas id="chart"></canvas>
  </div>

  <h2>回答一覧</h2>
  <table border="1">
    <tr>
      <th>日時</th><th>名前</th><th>出身</th><th>行きたい場所</th><th>理由</th>
    </tr>
    <?= $rows ?>
  </table>
  <p><a href="index.php">アンケートに戻る</a></p>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    // PHP で数えた結果を、JSON にして JavaScript に渡す
    const labels = <?= json_encode(array_keys($counts)) ?>;
    const values = <?= json_encode(array_values($counts)) ?>;

    new Chart(document.getElementById('chart'), {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{ label: '人数', data: values }]
      },
      options: {
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
      }
    });
  </script>
</body>
</html>