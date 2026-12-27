<?php
// ここは signup.php です（会員になる画面。「登録する」を押すと、signup_act.php に送る）
require_once 'functions.php';

// ① 画面に出すお知らせ（signup_act.php から、?msg=○○ でもどってくる）
$messages = [
  'done'     => '登録できました。',
  'aikotoba' => '合言葉がちがいます。',
  'name'     => '名前は、1字から50字までで入れてください。',
  'short'    => 'パスワードは、8文字以上にしてください。',
  'long'     => 'パスワードが長すぎます。もう少し短くしてください。',
  'differ'   => '2回のパスワードが、ちがっています。',
  'used'     => 'その名前は、もう使われています。別の名前にしてください。',
];
$message = $messages[$_GET['msg'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>そこのけ文章帖（PHP版）｜会員になる</title>
  <link rel="stylesheet" href="style.css?v=19">
</head>
<body>
<div class="wrap">
  <header>
    <h1 class="daisen">そこのけ文章帖</h1>
    <div class="head-in">
      <h2>会員になる</h2>
      <p class="sub">登録すると、自分だけの棚ができます。</p>
    </div>
  </header>

  <?php if ($message !== ''): ?>
    <p class="msg"><?= h($message) ?></p>
  <?php endif; ?>

  <?php if (($_GET['msg'] ?? '') === 'done'): ?>
    <!-- ② 登録できたとき：ログインへのボタンを出す -->
    <p><a class="btn main" href="login.php">ログインへ進む</a></p>

  <?php else: ?>
    <!-- ③ まだのとき：入力する欄（type="password" にすると、打った文字が ● になる） -->
    <form class="member" method="POST" action="signup_act.php">
      <label for="name">名前（ログインのときに使います）</label>
      <input id="name" name="name" maxlength="50" required autocomplete="username">

      <label for="password">パスワード（8文字以上）</label>
      <input id="password" name="password" type="password" minlength="8" required autocomplete="new-password">

      <label for="password2">パスワードをもう一度</label>
      <input id="password2" name="password2" type="password" minlength="8" required autocomplete="new-password">

      <label for="aikotoba">合言葉（招待された人だけが登録できます）</label>
      <input id="aikotoba" name="aikotoba" type="password" required autocomplete="off">

      <button class="main" type="submit">登録する</button>
    </form>

    <p><a href="login.php">もう会員の方は、こちらでログイン</a></p>
  <?php endif; ?>

  <p class="sub"><a href="privacy.php">プライバシーポリシー</a>　<a href="contact.php">お問い合わせ</a></p>
</div>
</body>
</html>