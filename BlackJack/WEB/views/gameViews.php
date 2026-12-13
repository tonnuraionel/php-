<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <title>BlackJack</title>
</head>
<body>
  <form action="../public/index.php" method="post">
    <button type="submit" name="views" value="start">start</button>
    <button type="submit" name="views" value="hit">hit</button>
    <button type="submit" name="views" value="stand">stand</button>
    <button type="submit" name="views" value="reset">reset</button>
  </form>

  <?php foreach ($viewData['players'] as $player) : ?>
    <?php foreach ($player['cards'] as $index => $card) : ?>
      <?php if ($player['hidden'] && $viewData['gameStatus'] === GameStatus::STATUS['player_turn'] && $index === 1) : ?>
        <p>
          <?php echo 'すーと：？？？'?>
          <?php echo 'らんく：？？？'?>
        </p>
      <?php else : ?>
        <p>
          <?php echo 'すーと：'. $card->getSuit()?>
          <?php echo 'らんく：'. $card->getRank()?>
        </p>
      <?php endif; ?>
    <?php endforeach; ?>

    <?php if ($player['hidden'] && $viewData['gameStatus'] === GameStatus::STATUS['player_turn']) : ?>
      <p><?php echo '点数：？？？'?></p>
    <?php else : ?>
      <p><?php echo '点数：'. $player['score'] ?></p>
    <?php endif; ?>
  <?php endforeach; ?>

  <?php if (!empty($viewData['winner'] )) : ?>
    <?php if (count($viewData['winner']) > 1) : ?>
      <p><?php echo '引き分け'; ?></p>
    <?php else : ?>
      <P><?php echo $viewData['winner'][0] . 'の勝ち'; ?></P>
    <?php endif; ?>
  <?php endif ?>
</body>
