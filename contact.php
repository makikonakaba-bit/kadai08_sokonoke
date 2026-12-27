<?php
// ここは contact.php です（お問い合わせの画面。「送る」を押すと、contact_act.php に送る）
require_once 'functions.php';

// ① 画面に出すお知らせ（contact_act.php から、?msg=○○ でもどってくる）
$messages = [
  'done'  => '送りました。ありがとうございます。',
  'empty' => 'お問い合わせの内容を書いてください。',
  'long'  => '長すぎます。内容は2000字までにしてください。',
];
$message = $messages[$_GET['msg'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>そこのけ文章帖（PHP版）｜お問い合わせ</title>
  <link rel="stylesheet" href="style.css?v=23">
</head>
<body>
<div class="wrap">
  <header>
    <h1 class="daisen">そこのけ文章帖</h1>
    <div class="head-in">
      <nav aria-label="おもな画面">
        <a href="select.php">記事の棚</a>
        <a href="index.php">新しく書く</a>
      </nav>
    </div>
  </header>

  <h2>お問い合わせ</h2>

  <?php if ($message !== ''): ?>
    <p class="msg<?= $_GET['msg'] === 'done' ? '' : ' ng' ?>" role="status"><?= h($message) ?></p>
  <?php endif; ?>

  <?php if (($_GET['msg'] ?? '') !== 'done'): ?>
    <p class="lead">困ったこと、感想、パスワードを忘れたときなど、お知らせください。パスワードそのものは書かないでください。</p>

    <!-- ② 入力する欄 -->
    <form class="member" method="POST" action="contact_act.php">
      <label for="name">お名前<small>書かなくてもかまいません</small></label>
      <input id="name" name="name" maxlength="50" autocomplete="name">

      <label for="email">メールアドレス<small>お返事がいらないときは、空のままで</small></label>
      <input id="email" name="email" type="email" maxlength="200" autocomplete="email">

      <label for="message">内容<small>2000字まで</small></label>
      <textarea id="message" name="message" rows="8" maxlength="2000" required></textarea>

      <!-- ③ 機械の迷惑な送信を見分ける欄（人には見えないので、空のまま届く） -->
      <input name="website" hidden tabindex="-1" autocomplete="off">

      <button class="main" type="submit">送る</button>
    </form>

    <p class="sub after">送られた内容の扱いは、<a href="privacy.php">プライバシーポリシー</a>をご覧ください。</p>
  <?php endif; ?>

  <footer>
    <a href="privacy.php">プライバシーポリシー</a>
    <a href="contact.php">お問い合わせ</a>
  </footer>
</div>
</body>
</html>