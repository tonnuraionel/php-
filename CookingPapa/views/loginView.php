<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LOGIN</title>
</head>

<body>
  <?php foreach ($viewsError as $error) : ?>
    <p><?php echo $error; ?></p>
  <?php endforeach; ?>

  <form action="../public/index2.php" method="post">
    <div>
      <label for="user_id">ユーザID</label>
      <input type="text" id="user_id" name="user_id">
    </div>
    <div>
      <label for="password">パスワード</label>
      <input type="password" id="password" name="password">
    </div>
    <button type="submit">ログイン</button>
  </form>
  <a href="/lib/CookingPapa/public/index.php">新規登録</a>
</body>
</html>
