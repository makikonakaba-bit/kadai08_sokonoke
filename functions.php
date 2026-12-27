<?php
// エスケープ関数（XSS対策）：講義と同じ（できあがり）
function h($string) {
  return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
}

// DB接続関数
// config.php の接続情報を使って、DBにつなぐ
function db_conn() {
  // ① config.php を読み込む（DBの名前・場所・ユーザー名・パスワードが使えるようになる）
  require 'config.php';

  // ② DBにつないで、つながったものを、呼び出したファイルに渡す（try の中）
  try {
    $db = 'mysql:dbname=' . $db_name . ';charset=utf8mb4;host=' . $db_host;
    $pdo = new PDO($db, $db_user, $db_pass);
    return $pdo;

  // ③ つながらなかったときは、文を出して終わる（catch の中）
  } catch (PDOException $e) {
    exit('DBに接続できませんでした。config.php を確かめてください。');
  }
}


// セッションを始める関数（ログインを12時間おぼえておく）
// ① 記録を置く場所を、このアプリ専用の sessions フォルダにする
// ② 記録を12時間とっておく
// ③ 番号札を、JavaScript から読めないようにする
// ④ セッションを始める
const LOGIN_TIME = 60 * 60 * 12;  // 12時間（秒で書く）

function open_session() {
  // ① 番号札に、このアプリだけの名前を付ける（ほかの作品と混ざらないように）
  session_name('SOKONOKE');

  // ② 記録を置く場所を、このアプリ専用の sessions フォルダにする
  session_save_path(__DIR__ . '/sessions');

  // ③ 記録を12時間とっておく
  ini_set('session.gc_maxlifetime', LOGIN_TIME);

  // ④ 番号札を、JavaScript から読めないようにする。さくらでは、https のときだけ送る
  $secure = $_SERVER['HTTP_HOST'] !== 'localhost';
  session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => $secure]);

  // ⑤ セッションを始める
  session_start();
}

// 番号札を確かめる関数（ログインしていない人は、受付へ案内する）
function require_login() {
  // ① セッションを始める
  open_session();

  // ② 番号札がなければ、受付（login.php）へ
  if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
  }

  // ③ 番号札があれば、その番号を渡す
  return $_SESSION['user_id'];
}

// AIを使った回数を数える関数（1日の上限をこえたら、false を返す）
const AI_LIMIT = 30;  // 1人が1日に使える回数

function count_ai($pdo, $user_id) {
  // ① 今日の回数を1つふやす（今日はじめてなら、1回目の行を作る）
  $stmt = $pdo->prepare(
    'INSERT INTO ai_counts (user_id, ai_day, times) VALUES (:user_id, CURDATE(), 1)
     ON DUPLICATE KEY UPDATE times = times + 1'
  );
  $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
  $stmt->execute();

  // ② 今日の回数を読む
  $stmt = $pdo->prepare('SELECT times FROM ai_counts WHERE user_id = :user_id AND ai_day = CURDATE()');
  $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
  $stmt->execute();

  // ③ 上限までなら true、こえていたら false
  return $stmt->fetchColumn() <= AI_LIMIT;
}

// ---------- ここから下は、できあがり（CRUD とは関係のない、画面のための道具） ----------

// 記事の型：三つの箱の名前と説明
// （本物のそこのけ文章帖と同じ型。新しい型を足したいときは、ここに1行ふやす）
const KATA = [
  'essay' => ['label' => 'エッセイ', 'boxes' => [
    ['自分だけの経験', '自分しか知らない場面を、思いつくままに。'],
    ['その歴史', '自分の歴史、世の中の歴史、人から学んだことのまとめも。'],
    ['その未来', 'これからどうなる？　浮かぶ景色を、思いつくままに。'],
  ]],
  'review' => ['label' => '本や映画などの感想', 'boxes' => [
    ['出会ったとき', 'いつ、どこで、どんなきっかけで出会ったか。'],
    ['心に残ったところ', '場面、せりふ、一文。どこに、どう心が動いたか。'],
    ['自分に起きた変化', '出会う前とあとで、考えや行いの何が変わったか。'],
  ]],
  'work' => ['label' => '仕事のふり返り', 'boxes' => [
    ['やったこと', '何を、誰と、どんな順で進めたか。'],
    ['うまくいったこと・いかなかったこと', 'そのときの場面と、なぜそうなったか。'],
    ['次にすること', '次はどう変えるか。試してみたいこと。'],
  ]],
  'opinion' => ['label' => '主張・提案', 'boxes' => [
    ['困っていること', '自分や身近な人が、いま困っている場面。'],
    ['理由と根拠', 'なぜそうなっているか。見聞きしたこと、人の話。'],
    ['こうしたらいい', '自分の考え。小さな一歩でもよい。'],
  ]],
    'other' => ['label' => 'その他', 'boxes' => [
    ['書きたいこと', 'いちばん伝えたいことを、思いつくままに。'],
    ['くわしい話', '場面、出来事、人の言葉、調べたこと。何でも。'],
    ['いま思うこと', '書きながら浮かんだ気持ちや、考えたこと。'],
  ]],
];

// 型の名前が決めたものでなければ、エッセイにする
function kata_key($kata) {
  return array_key_exists($kata, KATA) ? $kata : 'essay';
}

// 型の「選ぶ欄」の <option> を作る。$now は、いま選んでいる型
function kata_options($now) {
  $html = '';
  foreach (KATA as $key => $k) {
    $selected = $key === kata_key($now) ? ' selected' : '';
    $html .= '<option value="' . h($key) . '"' . $selected . '>' . h($k['label']) . '</option>';
  }
  return $html;
}

// 型を変えたら、箱の名前と説明を変える（画面の中だけで動く、小さな JavaScript）
function kata_script() {
  $json = json_encode(KATA, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
  return <<<HTML
<script>
  const KATA = $json;
  const pick = document.querySelector('[name=kata]');
  const relabel = () => (KATA[pick.value] || KATA.essay).boxes.forEach(([name, hint], i) => {
    document.getElementById('bn' + (i + 1)).textContent = name;
    document.getElementById('bh' + (i + 1)).textContent = hint;
  });
  pick.addEventListener('change', relabel);
  relabel();
</script>
HTML;
}

// 日時を「12月24日 16:04」の形にする
function when($datetime) {
  return date('n月j日 H:i', strtotime($datetime));
}

// 本文の字数（空白はかぞえない）
function count_chars_ja($text) {
  return mb_strlen(preg_replace('/\s/u', '', (string)$text));
}
