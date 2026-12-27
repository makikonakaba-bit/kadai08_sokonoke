<?php
// ここは signup_act.php です（会員になる：signup.php から送られてきた人を、users の表に1行ふやす）
require_once 'functions.php';

// お知らせを付けて、signup.php にもどる
function back($msg) {
  header('Location: signup.php?msg=' . $msg);
  exit();
}

// ① DB接続（この中で config.php も読みこむので、合言葉 AIKOTOBA も使えるようになる）
$pdo = db_conn();

// ② POSTデータを受け取る（trim は、前とうしろの空白を取る）
$name      = trim($_POST['name'] ?? '');
$password  = $_POST['password'] ?? '';
$password2 = $_POST['password2'] ?? '';
$aikotoba  = $_POST['aikotoba'] ?? '';

// ③ 正しく入っているか確かめる（だめなら、お知らせを付けてもどる）
if (AIKOTOBA === '' || !hash_equals(AIKOTOBA, $aikotoba)) back('aikotoba');
if ($name === '' || mb_strlen($name) > 50) back('name');
if (mb_strlen($password) < 8) back('short');
if (strlen($password) > 72) back('long');  // password_hash() が見るのは、72バイトまで
if ($password !== $password2) back('differ');

// ④ パスワードを、読めない形に変える
$hash = password_hash($password, PASSWORD_DEFAULT);

// ⑤ SQL文の準備と、値のバインド
$stmt = $pdo->prepare('INSERT INTO users (name, password, created_at) VALUES (:name, :password, now())');
$stmt->bindValue(':name',     $name, PDO::PARAM_STR);
$stmt->bindValue(':password', $hash, PDO::PARAM_STR);

// ⑥ SQL実行（同じ名前の人がいると、UNIQUE のおかげで 23000 というエラーになる）
try {
  $stmt->execute();
} catch (PDOException $e) {
  if ($e->getCode() === '23000') back('used');
  exit('登録できませんでした。少し時間をおいて、もう一度押してください。');
}

// ⑦ 登録できたお知らせを出す
back('done');