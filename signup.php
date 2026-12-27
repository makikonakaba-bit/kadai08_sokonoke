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
  <link rel="stylesheet" href="style.css?v=23">
</head>
<body>
<div class="wrap">
  <header>
    <h1 class="daisen">そこのけ文章帖</h1>
    <div class="head-in">
      <nav aria-label="おもな画面">
        <a href="login.php">ログイン</a>
        <a href="signup.php" aria-current="page">会員になる</a>
      </nav>
    </div>
  </header>

  <h2>会員になる</h2>
  <p class="lead">登録すると、自分だけの記事の棚ができます。</p>

  <?php if ($message !== ''): ?>
    <p class="msg<?= $_GET['msg'] === 'done' ? '' : ' ng' ?>" role="status"><?= h($message) ?></p>
  <?php endif; ?>

  <?php if (($_GET['msg'] ?? '') === 'done'): ?>
    <!-- ② 登録できたとき：ログインへのボタンを出す -->
    <p class="next-door"><a class="btn main" href="login.php">ログインへ進む</a></p>

  <?php else: ?>
    <!-- ③ まだのとき：入力する欄（type="password" にすると、打った文字が ● になる） -->
    <form class="member" method="POST" action="signup_act.php">
      <label for="name">名前<small>ログインのときに使います</small></label>
      <input id="name" name="name" maxlength="50" required autocomplete="username">

      <label for="password">パスワード<small>8文字以上</small></label>
      <input id="password" name="password" type="password" minlength="8" required autocomplete="new-password">

      <label for="password2">パスワードをもう一度</label>
      <input id="password2" name="password2" type="password" minlength="8" required autocomplete="new-password">

      <label for="aikotoba">合言葉<small>招待された方に、お伝えしている言葉です</small></label>
      <input id="aikotoba" name="aikotoba" type="password" required autocomplete="off">
      <label class="check"><input type="checkbox" onchange="document.querySelectorAll('#password, #password2, #aikotoba').forEach((box) => box.type = this.checked ? 'text' : 'password')">打った文字を見せる</label>

      <button class="main" type="submit">登録する</button>
    </form>

    <div class="next-door">
      <p>もう会員の方は、こちらです。</p>
      <a class="btn" href="login.php">ログイン</a>
    </div>
  <?php endif; ?>

  <footer>
    <a href="privacy.php">プライバシーポリシー</a>
    <a href="contact.php">お問い合わせ</a>
  </footer>
</div>
</body>
</html>