<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>RECIPE</title>
</head>
<body>
  <?php echo $_SESSION['user_id']; ?>

  <?php foreach ($viewsErrors as $viewError) : ?>
    <p><?php echo $viewError; ?></p>
  <?php endforeach; ?>

  <form action="../public/index3.php" method="post">
      <div>
        <label for="name">レシピ名</label>
        <input type="text" id="name" name="recipes[name]" value="<?php echo $viewData['recipe']['name'] ?>">
      </div>
      <div>
        <label for="calories">カロリー</label>
        <input type="number" id="calories" name="recipes[calories]" value="<?php echo $viewData['recipe']['calories'] ?>">
      </div>
      <div>
        <label for="protein">タンパク質</label>
        <input type="number" id="protein" name="recipes[protein]" value="<?php echo $viewData['recipe']['protein'] ?>">
      </div>
      <div>
        <label for="fat">脂質</label>
        <input type="number" id="fat" name="recipes[fat]" value="<?php echo $viewData['recipe']['fat'] ?>">
      </div>
      <div>
        <label for="cookingTime">調理時間</label>
        <input type="number" id="cookingTime" name="recipes[cookingTime]" value="<?php echo $viewData['recipe']['cookingTime'] ?>">
      </div>
      <div>
        <label for="memo">メモ</label><br>
        <textarea id="memo" name="recipes[memo]" rows="10" cols="100"><?php echo $viewData['recipe']['memo'] ?></textarea>
      </div>

<ol>
  <?php foreach ($viewData['material']['name'] as $index => $materials): ?>
    <li>
      <input type="text" name="material[]" value="<?php echo $materials ?>">
      <input type="text" name="quantity[]" value="<?php echo $viewData['material']['quantity']
      [$index] ?>">
      <input type="hidden" name="delete[]" value="<?php echo $viewData['material']['delete']
      [$index] ?>">

      <button type="submit" name="delete_material" value="<?php echo $index ?>">削除</button>
    </li>
  <?php endforeach; ?>
</ol>
  <button type="submit" name="add_material">材料を追加</button>

  <ul>
    <?php foreach ($viewData['procedure']['recipe'] as $index => $procedures): ?>
      <li>
        <input type="text" name="procedure[]" value="<?php echo $procedures ?>">
        <input type="hidden" name="procedureDelete[]" value="<?php echo $viewData['procedure']['delete']
      [$index] ?>">

        <button type="submit" name="delete_procedure" value="<?php echo $index ?>">削除</button>
      </li>
    <?php endforeach; ?>
  </ul>
  <button type="submit" name="add_procedure">手順を追加</button>
    </br>
        </br>
            </br>
  <button type="submit" name="register">登録</button>
    </form>
</body>
</html>
