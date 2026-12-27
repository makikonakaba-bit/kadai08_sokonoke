// ここは shiage.js です（仕上げ：原稿用紙の「話す」・字数と判子・全文コピー）
// （paper・charsInput は draft.js、review・part は check.js、addMic は voice.js で作ったものを使う）

// ① 原稿用紙にも「話す」を付ける
addMic(paper);

// ② いまの字数と、判子（目標は、下書きで選んだ字数と同じ）
const countRow = part('div', 'count-row', '');
const countText = part('span', 'sub', '');
const hanko = part('div', 'hanko', '');
hanko.setAttribute('role', 'img');
hanko.setAttribute('aria-label', '目標の字数に届きました');
hanko.innerHTML = '<span>そこ<br>のけ</span>';
hanko.hidden = true;
countRow.append(countText, hanko);
paper.after(countRow);

function drawCount(first) {
  const count = [...paper.value.replace(/\s/g, '')].length;  // 空白と改行は、数えない
  const goal = charsInput.value >= 300 && charsInput.value <= 4000 ? Number(charsInput.value) : 400;
  const text = 'いま ' + count + '字（めやす ' + goal + '字）';
  if (countText.textContent !== text) countText.textContent = text;
  const reached = count >= goal;
  if (reached && hanko.hidden && !first) hanko.classList.add('pon');  // 届いた瞬間だけ、ぽんと押す
  if (!reached) hanko.classList.remove('pon');
  hanko.hidden = !reached;
}
window.addEventListener('load', () => {
  drawCount(true);
  setInterval(() => drawCount(false), 500);  // 声で入れたときも数えられるように、0.5秒ごとに見る
});

// ③ 「全文をコピー」：タイトルと本文を写す（見直す画面に出す）
const copyRow = part('div', 'ask', '');
const copyButton = part('button', '', '全文をコピー');
const copyStatus = part('span', 'sub', '');
copyButton.type = 'button';
copyStatus.setAttribute('role', 'status');
copyRow.append(copyButton, copyStatus);
review.append(copyRow);

copyButton.addEventListener('click', async () => {
  if (!paper.value.trim()) { copyStatus.textContent = 'まだ、本文がありません。'; return; }
  const title = document.getElementById('title').value.trim();
  try {
    await navigator.clipboard.writeText([title, paper.value].filter(Boolean).join('\n\n'));
    copyStatus.textContent = 'コピーしました。note などに貼りつけられます。';
  } catch {
    copyStatus.textContent = 'コピーできませんでした。「自分で書く」の画面で本文を選んで、コピーしてください。';
  }
});
