<?php
// 記事の棚（Read：一覧）：自分の記事だけを、新しく直した順に並べる
require_once 'functions.php';

// ⓪ 番号札を確かめる（$user_id に、会員番号が入る）
$user_id = require_login();

// ① DB接続（db_conn() を使う）
$pdo = db_conn();

// ② SQL文の準備と実行（自分の番号札の記事だけ）
$stmt = $pdo->prepare('SELECT * FROM notes WHERE user_id = :user_id ORDER BY updated_at DESC');
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$status = $stmt->execute();

// ③ エラー処理（$status が false なら errorInfo() でエラーを出す）
if ($status === false) {
  exit('SQLError:' . print_r($stmt->errorInfo(), true));
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>そこのけ文章帖（PHP版）｜記事の棚</title>
  <link rel="stylesheet" href="style.css?v=23">
</head>
<body>
<div class="wrap">
  <header>
    <h1 class="daisen">そこのけ文章帖</h1>
    <div class="head-in">
      <nav aria-label="おもな画面">
        <a href="select.php" aria-current="page">記事の棚</a>
        <a href="index.php">新しく書く</a>
        <span class="who"><?= h($_SESSION['name']) ?>さん <a href="logout.php">ログアウト</a></span>
      </nav>
    </div>
  </header>

  <div class="shelf-head">
    <h2>記事の棚</h2>
    <a class="btn main" href="index.php">新しく書く</a>
  </div>

  <!-- ④ フラッシュメッセージ（スライド38・39）
       $_GET['msg'] が added なら「棚に入れました」、updated なら「書き直しを保存しました」、deleted なら「棚から消しました」
       出すときは <p class="msg">…</p> の形にする -->

  <?php if (isset($_GET['msg'])): ?>
    <?php if ($_GET['msg'] === 'added'): ?>
      <p class="msg" role="status">棚に入れました</p>
    <?php elseif ($_GET['msg'] === 'updated'): ?>
      <p class="msg" role="status">書き直しを保存しました</p>
    <?php elseif ($_GET['msg'] === 'deleted'): ?>
      <p class="msg" role="status">棚から消しました</p>
    <?php elseif ($_GET['msg'] === 'login'): ?>
      <p class="msg" role="status">ログインしました</p>
    <?php endif; ?>
  <?php endif; ?>

  <ul class="shelf">
    <!-- ⑤ ここで、1行ずつ取り出して並べる（while と fetch、または fetchAll と foreach）
         1本の記事は、下の見本の形。（ ）のところを、h($result['…']) に置きかえる

         <li>
           <div class="info">
             <strong>（タイトル）</strong>
             <span class="sub">（型の名前）・（直した日時：when() を使う）・本文（字数：count_chars_ja() を使う）字</span>
           </div>
           <div class="row">
             <a class="btn" href="detail.php?id=（id）">開く</a>
             ⑥ 消すボタン：delete.php に POST で送る form。id は hidden で送る
           </div>
         </li>
    -->

    <?php while ($result = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
      <li>
        <div class="info">
          <strong><?= h($result['title']) ?></strong>
          <span class="sub"><?= h(KATA[kata_key($result['kata'])]['label']) ?> <span>本文<?= count_chars_ja($result['body']) ?>字</span> <span><?= h(when($result['updated_at'])) ?></span></span>
        </div>
        <div class="row">
          <a class="btn" href="detail.php?id=<?= h($result['id']) ?>" aria-label="「<?= h($result['title']) ?>」を開く">開く</a>
          <form method="POST" action="delete.php" onsubmit="return confirm('この記事を消しますか？ 消すと、元にもどせません。')">
            <input type="hidden" name="id" value="<?= h($result['id']) ?>">
            <button class="quiet" type="submit" aria-label="「<?= h($result['title']) ?>」を消す">消す</button>
          </form>
        </div>
      </li>
    <?php endwhile; ?>



  </ul>

  <p class="empty">まだ、記事はありません。「新しく書く」から始められます。</p>

  <footer>
    <a href="privacy.php">プライバシーポリシー</a>
    <a href="contact.php">お問い合わせ</a>
  </footer>
</div>

<?php if (in_array($_GET['msg'] ?? '', ['added', 'updated'], true)): ?>
<script>
  // 棚に入ったので、一時保存の書きかけを消す
  localStorage.removeItem(localStorage.getItem('sokonoke-sent'));
  localStorage.removeItem('sokonoke-sent');
</script>
<?php endif; ?>

<script src="kakikake.js?v=2"></script>
</body>
</html>
