<?php
// ここは login_act.php です（受付の仕事：名前とパスワードを確かめて、番号札を渡す）

// ① セッションを始める（「この人は受付をすませた」と覚えておくしくみ）
require_once 'functions.php';
open_session();

// ② POSTデータを受け取る
$name     = trim($_POST['name'] ?? '');
$password = $_POST['password'] ?? '';
$back     = $_POST['back'] ?? '';  // どこから来たか（write なら書く画面、数字ならその番号の記事）

// ③ DB接続
$pdo = db_conn();

// ④ その名前の人を、会員名簿からさがす
$stmt = $pdo->prepare('SELECT * FROM users WHERE name = :name');
$stmt->bindValue(':name', $name, PDO::PARAM_STR);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// ⑤ 人がいない、またはパスワードがちがうなら、お知らせを付けてもどる
if (!$user || !password_verify($password, $user['password'])) {
  header('Location: login.php?msg=ng&back=' . urlencode($back));
  exit();
}

// ⑥ 番号札を渡す（セッションに、会員番号と名前を入れる）
session_regenerate_id(true);
$_SESSION['user_id'] = $user['id'];
$_SESSION['name']    = $user['name'];

// ⑦ 書いていた画面から来たなら、そこへもどる。そうでなければ、記事の棚へ
if ($back === 'write') {
  header('Location: index.php');
} elseif (ctype_digit($back)) {
  header('Location: detail.php?id=' . $back);
} else {
  header('Location: select.php?msg=login');
}
exit();