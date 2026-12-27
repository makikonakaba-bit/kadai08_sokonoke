// ここは check.js です（矛盾さがし：check.php に頼んで、結果を原稿用紙の下に出す）
// （form・paper・desk は、先に読みこむ draft.js で作ったものを使う）

// ① ボタンと、結果を出す場所を作る（原稿用紙の下に置く）
const review = document.createElement('div');
review.className = 'review';
review.innerHTML = `
  <p class="sub">つながらないところが、面白いところかもしれません。直すか残すかは、自分で決めます。</p>
  <div class="ask">
    <button type="button" id="check">AIに矛盾を3つ挙げてもらう</button>
    <span class="sub" id="checkStatus" role="status"></span>
  </div>
  <div id="points"></div>`;
desk.after(review);

const checkButton = document.getElementById('check');
const checkStatus = document.getElementById('checkStatus');
const points = document.getElementById('points');

// ② 部品を1つ作る（どの部品か、クラスの名前、中の文字）
function part(tag, className, text) {
  const el = document.createElement(tag);
  el.className = className;
  el.textContent = text;
  return el;
}

// ③ 矛盾を1つ、画面に出す
function addPoint(p) {
  const box = part('div', 'pt', '');
  const fix = part('button', '', '直す');
  const keep = part('button', '', 'あえて残す');
  fix.type = 'button';
  keep.type = 'button';

  // 「直す」：原稿用紙の、その一節を選んだ状態にする
  fix.addEventListener('click', () => {
    go(3);  // 三の画面へもどる
    const start = paper.value.indexOf(p.quote);
    paper.scrollIntoView({ block: 'start' });
    paper.focus();
    if (start >= 0) paper.setSelectionRange(start, start + p.quote.length);
  });

  // 「残す」：もう一度押すと、選び直せる
  keep.addEventListener('click', () => {
    const kept = box.classList.toggle('kept');
    keep.textContent = kept ? '選び直す' : 'あえて残す';
  });

  const row = part('div', 'row', '');
  row.append(fix, keep);
  box.append(part('p', 'quote', '「' + p.quote + '」'), part('p', 'note', p.point), row);
  points.append(box);
}

// ④ ボタンを押したら、本文を check.php に送って、矛盾を受け取る
checkButton.addEventListener('click', async () => {
  const data = new FormData(form);
  checkButton.disabled = true;
  checkStatus.textContent = '読んでいます…（1分ほどかかることがあります）';
  try {
    const res = await fetch('check.php', { method: 'POST', body: data });
    const answer = await res.json();
    if (answer.error) {
      showError(checkStatus, answer.error);
    } else {
      points.replaceChildren();          // 前の結果を消す
      answer.points.forEach(addPoint);   // 1つずつ出す
      checkStatus.textContent = answer.points.length
        ? answer.points.length + 'つ見つかりました。'
        : 'つながらないところは、見つからなかったそうです。';
    }
  } catch {
    checkStatus.textContent = 'うまくいきませんでした。少し時間をおいて、もう一度押してください。';
  }
  checkButton.disabled = false;
});
