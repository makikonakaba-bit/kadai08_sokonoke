<?php
// 開く（Read：1本）：棚で「開く」を押した記事を1本だけ取り出して、書き直せる形で出す
require_once 'functions.php';

// ⓪ 番号札を確かめる（$user_id に、会員番号が入る）
$user_id = require_login();

// ① URLパラメータから id を受け取る（detail.php?id=3 の 3）
$id = $_GET['id'];

// ② DB接続（db_conn() を使う）
$pdo = db_conn();

// ③ SQL文の準備（その番号で、しかも自分の記事だけ）と、値のバインド
$stmt = $pdo->prepare('SELECT * FROM notes WHERE id = :id AND user_id = :user_id');
$stmt->bindValue(':id',      $id,      PDO::PARAM_INT);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);

// ④ SQL実行 → fetch で1件取り出して $result に入れる
$status = $stmt->execute();
if ($status === false) {
  exit('SQLError:' . print_r($stmt->errorInfo(), true));
}
$result = $stmt->fetch(PDO::FETCH_ASSOC);
if ($result === false) {
  exit('この記事は見つかりませんでした。');
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>そこのけ文章帖（PHP版）｜書き直す</title>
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
        <span class="who"><?= h($_SESSION['name']) ?>さん <a href="logout.php">ログアウト</a></span>
      </nav>
    </div>
  </header>

  <!-- ⑤ 取り出した値を、それぞれの欄の初期値にする（スライド13）
       ・input は value="" の "" の中に、h($result['…']) を出す（スライド13の書き方）
       ・textarea は、開くタグと閉じるタグのあいだに出す（value は使わない）
       ※ このコメントの中に PHP のタグを書くと、コメントの中でも動いてしまうので注意
       ・型の選ぶ欄は、kata_options('essay') の 'essay' を、$result['kata'] に置きかえる
       ・id は hidden で送る -->
    <form method="POST" action="update.php">
    <input type="hidden" name="id" value="<?= h($result['id']) ?>">
    <textarea name="kabe" hidden><?= h($result['kabe'] ?? '') ?></textarea>
    <textarea name="sozai" hidden><?= h($result['sozai'] ?? '') ?></textarea>

    <label for="title">タイトル</label>
    <input id="title" name="title" maxlength="200" required value="<?= h($result['title']) ?>">

    <label for="kata">記事の型</label>
    <select id="kata" name="kata"><?= kata_options($result['kata']) ?></select>

    <div class="boxes">
      <div class="box">
        <h2 id="bn1"></h2><p class="sub" id="bh1"></p>
        <textarea name="b1" aria-labelledby="bn1"><?= h($result['b1']) ?></textarea>
      </div>
      <div class="box">
        <h2 id="bn2"></h2><p class="sub" id="bh2"></p>
        <textarea name="b2" aria-labelledby="bn2"><?= h($result['b2']) ?></textarea>
      </div>
      <div class="box">
        <h2 id="bn3"></h2><p class="sub" id="bh3"></p>
        <textarea name="b3" aria-labelledby="bn3"><?= h($result['b3']) ?></textarea>
      </div>
    </div>

    <label for="body">本文</label>
    <textarea id="body" name="body" class="paper"><?= h($result['body']) ?></textarea>

    <button class="main" type="submit">書き直しを保存する</button>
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
