// AIの下書き：draft.php に頼んで、左に下書き、右に原稿用紙を並べる

const form = document.querySelector('form');

// うまくいかなかったときの文を出す。ログインが切れているときは、ログインへの行き方も付ける
function showError(place, text) {
  place.textContent = text;
  if (!text.includes('ログインし直して')) return;
  const id = form.querySelector('[name=id]');
  const link = document.createElement('a');
  link.href = 'login.php?back=' + (id ? id.value : 'write');
  link.textContent = 'ログインする';
  place.append(' ', link);
}
const paper = document.getElementById('body');               // 原稿用紙
const paperLabel = document.querySelector('label[for=body]');

// ① 頼むボタンを作る（三つの箱の下に置く）
const ask = document.createElement('div');
ask.className = 'ask ai';
ask.innerHTML = `
  <h3>AIの下書き</h3>
  <p class="sub">横目で見るための下書きです。使わずに、次へ進んでもかまいません。</p>
  <div class="totonoe">
    <label for="chars">長さ <input id="chars" type="number" min="300" max="4000" step="100" inputmode="numeric" form="totonoe"> 字くらい（300〜4000字）</label>
    <span role="radiogroup" aria-label="文の終わり方">
      <label><input type="radio" name="tai" value="desu" form="totonoe"> です・ます</label>
      <label><input type="radio" name="tai" value="da" form="totonoe"> だ・である</label>
    </span>
  </div>
  <button type="button" id="make">AIに下書きしてもらう</button>
  <span class="sub" id="status" role="status"></span>`;
document.querySelector('.boxes').after(ask);

// 下書きの字数と、文の終わり方。前に選んだものを、このブラウザにおぼえておく（はじめは400字、です・ます）
// （form="totonoe" は、記事を棚に入れるときに、この2つを一緒に送らないため）
const charsInput = document.getElementById('chars');
const taiInputs = [...ask.querySelectorAll('[name=tai]')];
const readTotonoe = () => ({ chars: charsInput.value, tai: taiInputs.find((radio) => radio.checked).value });
const totonoe = { chars: '400', tai: 'desu', ...JSON.parse(localStorage.getItem('sokonoke-totonoe') || '{}') };
charsInput.value = totonoe.chars;
for (const radio of taiInputs) radio.checked = radio.value === totonoe.tai;
ask.addEventListener('change', () => {
  const now = readTotonoe();
  if (now.chars >= 300 && now.chars <= 4000) localStorage.setItem('sokonoke-totonoe', JSON.stringify(now));
});

// ② 机を作って、左に下書き、右に原稿用紙を置く
const desk = document.createElement('div');
desk.className = 'desk';
desk.innerHTML = `
  <div class="draft" hidden>
    <div class="head"><h2>AIの下書き</h2><button type="button" id="away" aria-label="そこのけ（下書きをしまう）">そこのけ</button></div>
    <div class="aitext" tabindex="0" aria-label="AIの下書き"></div>
  </div>
  <div class="mine"><button type="button" id="back" hidden>AIの下書きを見る</button></div>`;
paperLabel.before(desk);
desk.querySelector('.mine').append(paperLabel, paper);

const draft = desk.querySelector('.draft');
const aitext = desk.querySelector('.aitext');
const make = document.getElementById('make');
const back = document.getElementById('back');
const status = document.getElementById('status');

// ③ 下書きを出す・よける
function show(open) {
  draft.hidden = !open;
  back.hidden = open;
  desk.classList.toggle('open', open);
}
document.getElementById('away').addEventListener('click', () => {
  if (draft.classList.contains('leaving')) return;  // もう動いているときは、何もしない
  draft.classList.add('leaving');                   // 紙が左へよける動きを始める
  setTimeout(() => {                                // 0.45秒たって、動きが終わったら
    draft.classList.remove('leaving');
    show(false);                                    // 紙をしまう
    paper.focus();                                  // 原稿用紙にカーソルを置く
  }, 450);
});
back.addEventListener('click', () => show(true));

// ④ 下書きは、コピー・切り取り・ドラッグ・右クリックをさせない
for (const type of ['copy', 'cut', 'dragstart', 'contextmenu']) {
  aitext.addEventListener(type, (e) => e.preventDefault());
}

// ⑤ ボタンを押したら、メモを draft.php に送って、下書きを受け取る
make.addEventListener('click', async () => {
  const { chars, tai } = readTotonoe();
  if (!(chars >= 300 && chars <= 4000)) {
    status.textContent = '字数は、300〜4000のあいだの数字で入れてください。';
    charsInput.focus();
    return;
  }
  const memo = new FormData(form);
  memo.append('chars', chars);
  memo.append('tai', tai);
  make.disabled = true;
  status.textContent = '下書きを作っています…（1分ほどかかることがあります）';
  try {
    const res = await fetch('draft.php', { method: 'POST', body: memo });
    const data = await res.json();
    if (data.error) {
      showError(status, data.error);
    } else {
      aitext.textContent = data.draft;
      show(true);
      go(3);  // 三の画面へ進む
      status.textContent = '下書きができました。横目で見ながら、自分の言葉で書いてください。';
    }
  } catch {
    status.textContent = 'うまくいきませんでした。少し時間をおいて、もう一度押してください。';
  }
  make.disabled = false;
});

