<?php
// 棚に入れる（Create）：index.php から送られてきた記事を、notes の表に1行ふやす
require_once 'functions.php';

// ⓪ 番号札を確かめる（$user_id に、会員番号が入る）
$user_id = require_login();

// ① POSTデータを受け取る
//   kata は kata_key() に通しておくと、決めた型以外が来てもエッセイになる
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

// ③ SQL文の準備（INSERT INTO notes ...）
//   ・created_at と updated_at は、どちらも now()
$stmt = $pdo->prepare(
  'INSERT INTO notes (user_id, kata, b1, b2, b3, title, body, kabe, sozai, created_at, updated_at)
   VALUES (:user_id, :kata, :b1, :b2, :b3, :title, :body, :kabe, :sozai, now(), now())'
);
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

// ⑤ リダイレクト（棚へ。フラッシュメッセージ用に ?msg=added を付ける）
header('Location: select.php?msg=added');
exit();