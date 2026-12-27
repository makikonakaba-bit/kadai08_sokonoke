<?php
// ここは contact_act.php です（お問い合わせを、contacts の表に1行ふやす）
require_once 'functions.php';

// お知らせを付けて、contact.php にもどる
function back($msg) {
  header('Location: contact.php?msg=' . $msg);
  exit();
}

// ① POSTデータを受け取る
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

// ② 見えない欄に何か入っていたら、機械からの送信なので、保存しない
if (($_POST['website'] ?? '') !== '') back('done');

// ③ 正しく入っているか確かめる
if ($message === '') back('empty');
if (mb_strlen($name) > 50 || mb_strlen($email) > 200 || mb_strlen($message) > 2100) back('long');

// ④ DB接続
$pdo = db_conn();

// ⑤ SQL文の準備と、値のバインド
$stmt = $pdo->prepare(
  'INSERT INTO contacts (name, email, message, created_at)
   VALUES (:name, :email, :message, now())'
);
$stmt->bindValue(':name',    $name,    PDO::PARAM_STR);
$stmt->bindValue(':email',   $email,   PDO::PARAM_STR);
$stmt->bindValue(':message', $message, PDO::PARAM_STR);

// ⑥ SQL実行
$status = $stmt->execute();
if ($status === false) {
  exit('送れませんでした。少し時間をおいて、もう一度お願いします。');
}

// ⑦ 送れたお知らせを出す
back('done');
