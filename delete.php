<?php
// 棚から消す（Delete）：select.php の「消す」から送られてきた id の記事を、notes から消す
require_once 'functions.php';

// ⓪ 番号札を確かめる（$user_id に、会員番号が入る）
$user_id = require_login();

// ① 何番の記事を消すかを受け取る
$id = $_POST['id'];

// ② DBにつなぐ
$pdo = db_conn();

// ③ 「その番号の記事」で、しかも「自分の番号札の記事」だけを消すお願い文を作る
$stmt = $pdo->prepare('DELETE FROM notes WHERE id = :id AND user_id = :user_id');
$stmt->bindValue(':id',      $id,      PDO::PARAM_INT);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);

// ④ 実行して、棚へもどる
$status = $stmt->execute();
if ($status === false) {
  exit('SQLError:' . print_r($stmt->errorInfo(), true));
}
header('Location: select.php?msg=deleted');
exit();