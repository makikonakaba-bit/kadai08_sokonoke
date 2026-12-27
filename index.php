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
   <link rel="stylesheet" href="style.css?v=19">
</head>
<body>
<div class="wrap">
  <header>
    <h1 class="daisen">そこのけ文章帖</h1>
        <div class="head-in">
      <div class="row">
        <a class="btn main" id="newTop" href="index.php">＋ 新しく書く</a>
        <a class="btn" href="select.php">記事の棚</a>
        <?php if ($login): ?>
          <span class="sub"><?= h($_SESSION['name']) ?>さん　<a href="logout.php">ログアウト</a></span>
        <?php else: ?>
          <a class="btn" href="login.php?back=write">ログイン</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <form method="POST" action="insert.php">
    <textarea name="kabe" hidden></textarea>
    <textarea name="sozai" hidden></textarea>
    <label for="title">タイトル（仮で大丈夫。あとで直せます）</label>
    <input id="title" name="title" maxlength="200" required placeholder="例：雨の日の思い出">

    <label for="kata">記事の型</label>
    <select id="kata" name="kata"><?= kata_options('essay') ?></select>

    <p class="sub">きれいに書かなくて大丈夫。思いつくままに、ざっと入れてください。</p>
    <div class="boxes">
      <?php foreach ([1, 2, 3] as $n): ?>
        <div class="box">
          <h2 id="bn<?= $n ?>"></h2>
          <p class="sub" id="bh<?= $n ?>"></p>
          <textarea name="b<?= $n ?>" aria-labelledby="bn<?= $n ?>"></textarea>
        </div>
      <?php endforeach; ?>
    </div>

    <label for="body">本文（三つの箱を横目で見ながら、自分の言葉で）</label>
    <textarea id="body" name="body" class="paper"></textarea>

    <button class="main" type="submit">棚に入れる</button>
  </form>

  <p class="sub"><a href="privacy.php">プライバシーポリシー</a>　<a href="contact.php">お問い合わせ</a></p>
</div>
<?= kata_script() ?>

<script src="voice.js"></script>
<script src="draft.js?v=5"></script>
<script src="check.js?v=2"></script>
<script src="shiage.js?v=2"></script>
<script src="kabe.js?v=6"></script>
<script src="sozai.js"></script>
<script src="steps.js"></script>
<script src="autosave.js"></script>
<script src="kakikake.js"></script>

</body>
</html>
