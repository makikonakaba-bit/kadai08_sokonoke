<?php
// DBの接続情報の見本です。
// このファイルを「config.php」という名前でコピーして使います（config.php は GitHub に上げない）
// さくらに上げるときは、さくら用の情報を書きます
if ($_SERVER['HTTP_HOST'] === 'localhost') {
  // パソコン（XAMPP）のとき
  $db_host = 'localhost';
  $db_name = 'gs_db_class';
  $db_user = 'root';
  $db_pass = '';
} else {
  // さくらのとき（ここに、さくらの情報を書く）
  $db_host = '';
  $db_name = '';
  $db_user = '';
  $db_pass = '';
}
