
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BlackJack</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <div class="page">
    <header class="site-header">
      <p class="eyebrow">CASINO GAME</p>
      <h1>BLACKJACK</h1>
      <p class="subtitle">運と戦略のカードゲーム</p>
    </header>
    <main>
      <form class="game-controls" action="../public/index.php" method="post">
        <button class="button button--start" type="submit" name="views" value="start">START</button>
        <button class="button button--hit" type="submit" name="views" value="hit">HIT</button>
        <button class="button button--stand" type="submit" name="views" value="stand">STAND</button>
        <button class="button button--reset" type="submit" name="views" value="reset">RESET</button>
      </form>

      <div class="game-table">
        <?php foreach ($viewData['players'] as $playerIndex => $player) : ?>
          <section class="player-panel">
            <h2><?php echo $playerIndex === 0 ? 'あなた' : 'ディーラー'; ?></h2>

            <div class="cards">
              <?php foreach ($player['cards'] as $index => $card) : ?>

                <?php if ($player['hidden'] && $viewData['gameStatus'] === GameStatus::STATUS['player_turn'] && $index === 1) : ?>
                  <div class="playing-card playing-card--back">
                    <span>BLACKJACK</span>
                  </div>
                <?php else : ?>
                  <div class="playing-card">
                    <span class="card-suit"><?php echo $card->getSuit(); ?></span>
                    <span class="card-rank"><?php echo $card->getRank(); ?></span>
                  </div>
                <?php endif; ?>

              <?php endforeach; ?>
            </div>

            <?php if ($player['hidden'] && $viewData['gameStatus'] === GameStatus::STATUS['player_turn']) : ?>
              <p class="score">SCORE：？？？</p>
            <?php else : ?>
              <p class="score">SCORE：<?php echo $player['score']; ?></p>
            <?php endif; ?>
          </section>
        <?php endforeach; ?>
      </div>

      <?php if (!empty($viewData['winner'])) : ?>
        <div class="result">
          <?php if (count($viewData['winner']) > 1) : ?>
            <p>DRAW</p>
            <span>引き分け</span>
          <?php else : ?>
            <p>WINNER</p>
            <span><?php echo $viewData['winner'][0]; ?>の勝ち</span>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </main>

    <footer class="site-footer">
      <p>BLACKJACK</p>
    </footer>
  </div>
</body>
</html>
