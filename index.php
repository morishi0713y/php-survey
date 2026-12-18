<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>日本に来たら行きたい場所アンケート</title>
</head>
<body>
  <h1>日本に来たら行きたい場所アンケート</h1>

  <form action="create.php" method="POST">
    <div>名前（ニックネーム可）：<input type="text" name="name"></div>
    <div>
      出身：
      <select name="country">
        <option value="バングラデシュ">バングラデシュ</option>
        <option value="日本">日本</option>
        <option value="その他">その他</option>
      </select>
    </div>
    <div>
      行きたい場所：
      <select name="spot">
        <option value="東京タワー">東京タワー</option>
        <option value="本栖湖（富士山）">本栖湖（富士山）</option>
        <option value="青島">青島</option>
        <option value="湯島天満宮">湯島天満宮</option>
        <option value="太宰府天満宮">太宰府天満宮</option>
      </select>
    </div>
    <div>理由：<input type="text" name="reason"></div>
    <div><button type="submit">送信する</button></div>
  </form>

  <p><a href="read.php">みんなの回答を見る</a></p>
</body>
</html>