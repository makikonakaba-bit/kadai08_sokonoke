<?php
// ここは logout.php です（番号札を返して、受付にもどる）

// ① セッションを始める（だれの番号札かを思い出す）
require_once 'functions.php';
open_session();

// ② 番号札を捨てる
$_SESSION = [];
session_destroy();

// ③ 受付にもどる
header('Location: login.php?msg=out');
exit();