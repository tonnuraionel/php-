<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ADD_ACCOUNT</title>
</head>

<body>
  <?php foreach ($viewsErrors as $error) : ?>
    <p><?php echo $error; ?></p>
  <?php endforeach; ?>

  <form action="../public/index.php" method="post">
    <div>
      <label for="user_id">ユーザID</label>
      <input type="text" id="user_id" name="user_id">
    </div>
    <div>
      <label for="password1">パスワード</label>
      <input type="password" id="password1" name="password1">
    </div>
    <div>
      <label for="password2">パスワード再入力</label>
      <input type="password" id="password2" name="password2">
    </div>
    <button type="submit">新規追加</button>
  </form>
  <a href="/lib/CookingPapa/public/index2.php">ログイン</a>
</body>
</html>
