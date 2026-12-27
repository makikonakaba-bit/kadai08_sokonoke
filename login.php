<?php
// ここは login.php です（受付の画面。「ログイン」を押すと、login_act.php に送る）
require_once 'functions.php';

// ① 画面に出すお知らせ（login_act.php から、?msg=○○ でもどってくる）
$messages = [
  'ng' => '名前かパスワードが、ちがっています。',
  'out' => 'ログアウトしました。',
];
$message = $messages[$_GET['msg'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>そこのけ文章帖（PHP版）｜ログイン</title>
  <link rel="stylesheet" href="style.css?v=19">
</head>
<body>
<div class="wrap">
  <header>
    <h1 class="daisen">そこのけ文章帖</h1>
    <div class="head-in">
      <h2>ログイン</h2>
      <p class="sub">名前とパスワードを入れると、自分の棚が開きます。</p>
    </div>
  </header>

  <?php if ($message !== ''): ?>
    <p class="msg"><?= h($message) ?></p>
  <?php endif; ?>

  <!-- ② 入力する欄 -->
  <form class="member" method="POST" action="login_act.php">
    <input type="hidden" name="back" value="<?= h($_GET['back'] ?? '') ?>">
    <label for="name">名前</label>
    <input id="name" name="name" maxlength="50" required autocomplete="username">

    <label for="password">パスワード</label>
    <input id="password" name="password" type="password" required autocomplete="current-password">

    <button class="main" type="submit">ログイン</button>
  </form>

  <p><a href="signup.php">はじめての方は、こちらで会員になる</a></p>

  <p class="sub"><a href="privacy.php">プライバシーポリシー</a>　<a href="contact.php">お問い合わせ</a></p>
</div>
</body>
</html>