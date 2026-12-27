<?php
// 書く画面（Create の入口）：このファイルは、できあがり
// 「棚に入れる」を押すと、入力した内容を insert.php に送る
require_once 'functions.php';

// ログインしているか見る（していなくても書ける。上に出すボタンを変えるだけ）
open_session();
$login = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>そこのけ文章帖（PHP版）｜書く</title>
   <link rel="stylesheet" href="style.css?v=23">
</head>
<body>
<div class="wrap">
  <header>
    <h1 class="daisen">そこのけ文章帖</h1>
    <div class="head-in">
      <nav aria-label="おもな画面">
        <a href="select.php">記事の棚</a>
        <a href="index.php" aria-current="page">新しく書く</a>
        <?php if ($login): ?>
          <span class="who"><?= h($_SESSION['name']) ?>さん <a href="logout.php">ログアウト</a></span>
        <?php else: ?>
          <span class="who"><a href="login.php?back=write">ログイン</a></span>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <form method="POST" action="insert.php">
    <textarea name="kabe" hidden></textarea>
    <textarea name="sozai" hidden></textarea>
    <label for="title">タイトル<small>仮で大丈夫。あとで直せます</small></label>
    <input id="title" name="title" maxlength="200" required placeholder="例：雨の日の思い出">

    <label for="kata">記事の型</label>
    <select id="kata" name="kata"><?= kata_options('essay') ?></select>

    <div class="boxes">
      <?php foreach ([1, 2, 3] as $n): ?>
        <div class="box">
          <h2 id="bn<?= $n ?>"></h2>
          <p class="sub" id="bh<?= $n ?>"></p>
          <textarea name="b<?= $n ?>" aria-labelledby="bn<?= $n ?>"></textarea>
        </div>
      <?php endforeach; ?>
    </div>

    <label for="body">本文</label>
    <textarea id="body" name="body" class="paper"></textarea>

    <button class="main" type="submit">棚に入れる</button>
    <?php if (!$login): ?>
      <p class="sub" id="guest">棚に入れるときと、AIを使うときは、ログインが必要です。書いたものは、このブラウザに残ります。</p>
    <?php endif; ?>
  </form>

  <footer>
    <a href="privacy.php">プライバシーポリシー</a>
    <a href="contact.php">お問い合わせ</a>
  </footer>
</div>
<?= kata_script() ?>

<script src="voice.js?v=2"></script>
<script src="draft.js?v=6"></script>
<script src="check.js?v=3"></script>
<script src="shiage.js?v=3"></script>
<script src="kabe.js?v=7"></script>
<script src="sozai.js?v=2"></script>
<script src="steps.js?v=2"></script>
<script src="autosave.js?v=2"></script>
<script src="kakikake.js?v=2"></script>

</body>
</html>
