// ここは kabe.js です（壁打ち：ことのはと話して、三つの箱の材料を集める）
// （form は draft.js、part は check.js、addMic は voice.js で作ったものを使う）

// ① 壁打ちの画面を作る
const kabe = part('div', 'kabe', '');
kabe.innerHTML = `
  <p class="sub">アイデアが浮かばないときの入口です。飛ばして、三つの箱から始めてもかまいません。</p>
  <div class="chat" id="chat" aria-live="polite"></div>
  <div class="madoguchi" id="kabeSafe" role="note" hidden>
    <strong>ひとりで抱えないでください</strong>
    <p>身近な人や、相談窓口に話してみてください。</p>
    <ul>
      <li>いのちの電話（無料）<a href="tel:0120783556">0120-783-556</a><br>毎日16時〜21時／毎月10日は8時〜翌朝8時</li>
      <li>いのちの電話（ナビダイヤル）<a href="tel:0570783556">0570-783-556</a><br>毎日10時〜22時</li>
      <li>今すぐ危ないときは <a href="tel:119">119番</a></li>
    </ul>
  </div>
  <textarea id="kabeText" placeholder="話す、または打ち込む" aria-label="ことのはに話すこと"></textarea>
  <div class="ask">
    <button type="button" class="send" id="kabeSend">送る</button>
    <button type="button" id="kabeSort">話したことを、三つの箱に分ける</button>
    <span class="sub" id="kabeStatus" role="status"></span>
  </div>`;
form.prepend(kabe);

const chatArea = document.getElementById('chat');
const kabeText = document.getElementById('kabeText');
const kabeSend = document.getElementById('kabeSend');
const kabeSort = document.getElementById('kabeSort');
const kabeStatus = document.getElementById('kabeStatus');
const kabeSafe = document.getElementById('kabeSafe');  // 相談窓口（命に関わる言葉が出たときだけ見せる）
const kabeLog = form.elements.kabe;  // やりとりを入れておく、見えない欄（index.php と detail.php にある）
addMic(kabeText);  // 音声入力のボタンを付ける

// ② やりとりを、吹き出しで出す（左がことのは、右が自分）
const HELLO = 'こんにちは、ことのはです。思いつくままに、パーッと話してください。順番はでたらめで大丈夫。話し終えるまで、わたしは葉っぱをゆらして、静かに聞いています。';

function readChat() {
  const chat = kabeLog.value ? JSON.parse(kabeLog.value) : [];
  for (const line of chat) {  // 前に残った <br> の記号を取る
    if (line.who === 'ことのは') line.text = line.text.replace(/<br\s*\/?>/gi, '').trim();
  }
  return chat;
}
function addBubble(who, text) {
  const bubble = part('div', who === '書き手' ? 'bub me' : 'bub', '');
  if (who !== '書き手') {
    const leaf = part('img', 'leaf', '');
    leaf.src = 'kotonoha.png';
    leaf.alt = '';
    bubble.append(leaf);
  }
  bubble.append(part('p', '', text));
  chatArea.append(bubble);
  return bubble;
}

// 届いた言葉を、一文ずつ、間をあけて、ふわっと浮かび上がらせる（読書メモのことのはと同じ）。出終わるまでの秒数を返す
function floatIn(bubble, text) {
  const sentences = text.match(/[^。？！?!\n]+[。？！?!」]*\n*|\n+/g) || [text];
  bubble.querySelector('p').replaceChildren(...sentences.map((sentence, i) => {
    const span = part('span', 'fuwa', sentence);
    span.style.animationDelay = 0.2 + i * 1.3 + 's';
    return span;
  }));
  return 0.2 + sentences.length * 1.3;
}

// 返事を待つあいだ：葉っぱが、吸って4秒・吐いて6秒で、ゆっくり呼吸する
function addWaiting() {
  const bubble = addBubble('ことのは', '');
  bubble.classList.add('matsu');
  bubble.querySelector('p').append(part('span', '', '・'), part('span', '', '・'), part('span', '', '・'));
  bubble.setAttribute('aria-label', 'ことのはが、聞いています');
  chatArea.scrollTop = chatArea.scrollHeight;
}

// 話が区切れたとき（kabe.php が決める）だけ、いちばん下に小さく出す。話を続けると消える
function addInvite(delay) {
  const invite = part('button', 'kugiri fuwa', 'ここまでを、三つの箱に分けてみますか');
  invite.type = 'button';
  invite.style.animationDelay = delay + 's';
  invite.addEventListener('click', () => kabeSort.click());
  chatArea.append(invite);
}

// やりとりを、はじめから出し直す（fresh が true なら、いちばん新しい返事を、ふわっと出す）
function drawChat({ fresh = false } = {}) {
  const chat = readChat();
  chatArea.replaceChildren();
  let bubble = addBubble('ことのは', HELLO);
  for (const { who, text } of chat) bubble = addBubble(who, text);
  const newest = chat.at(-1);
  const seconds = fresh ? floatIn(bubble, newest.text) : 0;
  if (newest?.kugiri) addInvite(seconds);
  kabeSafe.hidden = !chat.some((line) => line.safe);
  chatArea.scrollTop = chatArea.scrollHeight;  // いちばん新しいところを見せる
}
drawChat();
form.elements.kata.addEventListener('change', () => drawChat());  // 書きかけをもどしたとき、捨てたときにも出し直す

// ③ kabe.php に頼む（mode：ask なら問い、sort なら箱に分ける）
async function askKabe(mode, chat) {
  const data = new FormData();
  data.append('mode', mode);
  data.append('kabe', JSON.stringify(chat));
  data.append('kata', form.elements.kata.value);
  kabeSend.disabled = kabeSort.disabled = true;
  kabeStatus.textContent = mode === 'ask' ? '' : '分けています…（1分ほどかかることがあります）';
  let answer;
  try {
    const res = await fetch('kabe.php', { method: 'POST', body: data });
    answer = await res.json();
  } catch {
    answer = { error: 'うまくいきませんでした。少し時間をおいて、もう一度押してください。' };
  }
  kabeSend.disabled = kabeSort.disabled = false;
  showError(kabeStatus, answer.error || '');
  if (answer.safe) kabeSafe.hidden = false;  // うまくいかなかったときも、相談窓口は見せる
  return answer;
}

// ④ 「送る」：話したことを送って、返事をもらう
const MA = 4000;     // 返事が早くても、葉っぱが息を吸い終わるまで（4秒）は待つ
let sending = '';    // いま送っている言葉（待っているあいだに画面を離れても、なくさないため）

kabeSend.addEventListener('click', async () => {
  const text = kabeText.value.trim();
  if (rec) { kabeStatus.textContent = '先に「■ 止める」を押してください。'; return; }
  if (!text) { kabeStatus.textContent = '先に、思いつくままに話してください。'; return; }
  const before = kabeLog.value;
  const chat = [...readChat(), { who: '書き手', text }];
  sending = text;
  kabeText.value = '';
  chatArea.querySelector('.kugiri')?.remove();
  addBubble('書き手', text).classList.add('fuwa');
  addWaiting();
  const [answer] = await Promise.all([askKabe('ask', chat), new Promise((done) => setTimeout(done, MA))]);
  sending = '';
  const unchanged = kabeLog.value === before;  // 待つあいだに「書きかけを捨てる」を押していないか
  if (answer.error || !unchanged) {            // うまくいかなかったら、話した言葉を欄にもどす
    if (unchanged) kabeText.value = [text, kabeText.value].filter(Boolean).join('\n');
    const safe = answer.safe;
    drawChat();
    if (safe) kabeSafe.hidden = false;
    return;
  }
  chat.push({ who: 'ことのは', text: answer.ask, safe: answer.safe, kugiri: answer.kugiri });
  kabeLog.value = JSON.stringify(chat);
  drawChat({ fresh: true });
  kabeText.focus({ preventScroll: true });
});
// ⑤ 「三つの箱に分ける」：書き手の言葉を、箱に書き足して、三つの箱の画面へ
kabeSort.addEventListener('click', async () => {
  const chat = readChat();
  if (!chat.length) { kabeStatus.textContent = '先に、ことのはに話して「送る」を押してください。'; return; }
  if (kabeText.value.trim()) { kabeStatus.textContent = 'まだ送っていない文があります。先に「送る」を押してください。'; return; }
  const answer = await askKabe('sort', chat);
  if (answer.error) return;
  answer.boxes.forEach((text, i) => {
    const box = form.elements['b' + (i + 1)];
    const lines = text.split('\n').filter((line) => line && !box.value.includes(line));  // もう箱にある行は、足さない
    if (lines.length) box.value = (box.value ? box.value + '\n' : '') + lines.join('\n');
  });
  sozaiLog.value = JSON.stringify(answer.groups);  // 素材を取っておいて、三つの箱の画面に出す
  drawSozai();
  go(2);
});

// ⑥ まだ送っていない言葉も、画面を離れるときに取っておいて、もどってきたら出す
const talkKey = 'sokonoke-hanashi-' + (form.querySelector('[name=id]')?.value || 'new');
window.addEventListener('pagehide', () => {
  const talk = [sending, kabeText.value.trim()].filter(Boolean).join('\n');
  if (talk) sessionStorage.setItem(talkKey, talk);
  else sessionStorage.removeItem(talkKey);
});
window.addEventListener('load', () => {
  const talk = sessionStorage.getItem(talkKey);
  if (!talk) return;
  kabeText.value = talk;
  go(1);
  chatArea.scrollTop = chatArea.scrollHeight;
});
