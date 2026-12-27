<?php
// ことのはの対話の設計の見本
// kabe_sekkei.php という名前でコピーすると、壁打ちが動きます
// （本物の設計は、公開していません。これは、動かすための短い見本です）

// 「三つの箱に分けてみますか」を、いま出すとよいか
function kabe_kugiri($chat) {
  $mine = array_filter($chat, fn($line) => ($line['who'] ?? '') === '書き手');
  $last = (string)(end($mine)['text'] ?? '');
  return !preg_match(INOCHI, $last) && str_contains($last, '今日はここまで');
}

// ことのはへの、話し方の指示
function kabe_prompt($chat) {
  $mine = array_filter($chat, fn($line) => ($line['who'] ?? '') === '書き手');
  $last = (string)(end($mine)['text'] ?? '');
  if (preg_match(INOCHI, $last)) {
    return "あなたは聞き手「ことのは」です。命に関わるおそれのある言葉が出ています。問いは出さず、言葉にしてくれたことを受けとり、身近な人や相談窓口に話してほしいと、やさしく伝えてください。\n";
  }
  return "あなたは聞き手「ことのは」です。次の「やりとり」を読み、書き手の言葉を短く受けとってから、問いを一つだけ返してください。全部で100字以内。評価や助言はしません。返事の文だけを書いてください。\n";
}
