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
  <link rel="stylesheet" href="style.css?v=23">
</head>
<body>
<div class="wrap">
  <header>
    <h1 class="daisen">そこのけ文章帖</h1>
    <div class="head-in">
      <nav aria-label="おもな画面">
        <a href="login.php" aria-current="page">ログイン</a>
        <a href="signup.php">会員になる</a>
      </nav>
    </div>
  </header>

  <h2>ログイン</h2>
  <p class="lead">名前とパスワードを入れると、自分の記事の棚が開きます。</p>

  <?php if ($message !== ''): ?>
    <p class="msg<?= $_GET['msg'] === 'ng' ? ' ng' : '' ?>" role="status"><?= h($message) ?></p>
  <?php endif; ?>

  <!-- ② 入力する欄 -->
  <form class="member" method="POST" action="login_act.php">
    <input type="hidden" name="back" value="<?= h($_GET['back'] ?? '') ?>">
    <label for="name">名前</label>
    <input id="name" name="name" maxlength="50" required autocomplete="username">

    <label for="password">パスワード</label>
    <input id="password" name="password" type="password" required autocomplete="current-password">
    <label class="check"><input type="checkbox" onchange="document.querySelectorAll('#password').forEach((box) => box.type = this.checked ? 'text' : 'password')">打った文字を見せる</label>

    <button class="main" type="submit">ログイン</button>
  </form>

  <div class="next-door">
    <p>はじめての方は、先に会員になってください。</p>
    <a class="btn" href="signup.php">会員になる</a>
  </div>

  <footer>
    <a href="privacy.php">プライバシーポリシー</a>
    <a href="contact.php">お問い合わせ</a>
  </footer>
</div>
</body>
</html>