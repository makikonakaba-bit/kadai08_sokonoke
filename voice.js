// 音声入力：「声で入れる」を押すと、「■ 止める」を押すまで聞きつづけて、箱に文字を入れる

// ① ブラウザの「声を文字にする道具」を用意する
const Voice = window.SpeechRecognition || window.webkitSpeechRecognition;
let rec = null;    // いま聞いている道具（聞いていないときは null ＝ からっぽ）
let keep = false;  // true のあいだは、聞きつづける

// ② 「てん」「まる」「改行」だけを言ったら、記号に変える
function marks(text) {
  text = text.replaceAll(' ', '');
  if (text === 'てん' || text === '点') return '、';
  if (text === 'まる' || text === '丸') return '。';
  if (text === '改行') return '\n';
  return text;
}

// ③ 聞いて、箱に入れる
function listen(box, button) {
  let shown = '';  // いま箱の終わりに出している、聞きとり途中の文

  rec = new Voice();
  rec.lang = 'ja-JP';
  rec.continuous = true;      // 話がとぎれても、止めない
  rec.interimResults = true;  // 話している途中の言葉も、すぐ見せる

  // 聞きとれたら（何回も来る）
  rec.onresult = (e) => {
    let done = '';  // 決まった文
    let now = '';   // まだ途中の文
    for (let i = e.resultIndex; i < e.results.length; i++) {
      const said = marks(e.results[i][0].transcript);
      if (e.results[i].isFinal) done += said; else now += said;
    }
    let text = box.value;
    if (shown && text.endsWith(shown)) text = text.slice(0, -shown.length);
    box.value = text + done + now;
    shown = now;
  };

  // マイクが使えないときは、聞きなおさない
  rec.onerror = (e) => {
    if (['not-allowed', 'service-not-allowed', 'audio-capture', 'network'].includes(e.error)) {
      keep = false;
      alert('音声入力が使えませんでした。マイクの許可と、Chrome で開いているかを確かめてください。');
    }
  };

  // 止まったら（ブラウザは、しばらく黙ると自分で止まる）
  rec.onend = () => {
    if (keep) {
      setTimeout(() => {
        if (keep) listen(box, button); else finish(button);
      }, 300);
      return;
    }
    finish(button);
  };

  rec.start();
}

// ④ 聞き終わったら、ボタンを元にもどす
function finish(button) {
  rec = null;
  button.classList.remove('on');
  button.textContent = '声で入れる';
}

// ⑤ 三つの箱に、1つずつボタンを付ける
function addMic(box) {
  const button = document.createElement('button');
  button.type = 'button';
  button.textContent = '声で入れる';
  box.after(button);

  button.addEventListener('click', () => {
    if (!Voice) {
      alert('このブラウザでは音声入力が使えません。Chrome で開いてください。');
      return;
    }
    if (rec) {        // もう聞いているときに押したら、止める
      keep = false;
      rec.stop();
      return;
    }
    keep = true;
    button.textContent = '■ 止める';
    button.classList.add('on');
    listen(box, button);
  });
}
document.querySelectorAll('.box textarea').forEach(addMic);