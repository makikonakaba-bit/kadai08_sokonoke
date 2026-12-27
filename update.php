<?php
// 書き直しを保存（Update）：detail.php から送られてきた内容で、notes の1行を上書きする
require_once 'functions.php';

// ⓪ 番号札を確かめる（$user_id に、会員番号が入る）
$user_id = require_login();

// ① POSTデータを受け取る（hidden の id もふくめる）
$id    = $_POST['id'];
$kata  = kata_key($_POST['kata']);
$b1    = $_POST['b1'];
$b2    = $_POST['b2'];
$b3    = $_POST['b3'];
$title = $_POST['title'];
$body  = $_POST['body'];
$kabe  = $_POST['kabe'] ?? '';   // 壁打ちのやりとり
$sozai = $_POST['sozai'] ?? '';  // 素材

// ② DB接続（db_conn() を使う）
$pdo = db_conn();

// ③ SQL文の準備（その番号で、しかも自分の記事だけ）と、値のバインド
//   ・updated_at = now() にする（created_at は変えない）
//   ・WHERE を忘れると、全部の記事が書きかわるので注意！
$stmt = $pdo->prepare(
  'UPDATE notes
   SET kata = :kata, b1 = :b1, b2 = :b2, b3 = :b3,
       title = :title, body = :body, kabe = :kabe, sozai = :sozai, updated_at = now()
   WHERE id = :id AND user_id = :user_id'
);
$stmt->bindValue(':id',      $id,      PDO::PARAM_INT);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->bindValue(':kata',  $kata,  PDO::PARAM_STR);
$stmt->bindValue(':b1',    $b1,    PDO::PARAM_STR);
$stmt->bindValue(':b2',    $b2,    PDO::PARAM_STR);
$stmt->bindValue(':b3',    $b3,    PDO::PARAM_STR);
$stmt->bindValue(':title', $title, PDO::PARAM_STR);
$stmt->bindValue(':body',  $body,  PDO::PARAM_STR);
$stmt->bindValue(':kabe',  $kabe,  PDO::PARAM_STR);
$stmt->bindValue(':sozai', $sozai, PDO::PARAM_STR);

// ④ SQL実行（失敗したら errorInfo() でエラーを出す）
$status = $stmt->execute();
if ($status === false) {
  exit('SQLError:' . print_r($stmt->errorInfo(), true));
}

// ⑤ リダイレクト（棚へ。?msg=updated を付ける）
header('Location: select.php?msg=updated');
exit();