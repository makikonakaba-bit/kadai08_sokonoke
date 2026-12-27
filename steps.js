// ここは steps.js です（書く画面を、いくつかに分けて、上に「いまどこ」を出す）
// （form・ask・desk は draft.js、review・part は check.js で作ったものを使う）

// ① タイトルと型を、横に並べる
const titleInput = document.getElementById('title');
const topRow = part('div', 'top-row', '');
const topLeft = part('div', '', '');
const topRight = part('div', '', '');
topLeft.append(document.querySelector('label[for=title]'), titleInput);
topRight.append(document.querySelector('label[for=kata]'), document.getElementById('kata'));
topRow.append(topLeft, topRight);

// 三つの箱のメモを、書きながら見られるようにする（押すと開く）
const memo = part('details', 'memo', '');
const memoBody = part('div', '', '');
memo.append(part('summary', '', '三つの箱のメモを見る'), memoBody);
function drawMemo() {
  memoBody.replaceChildren();
  for (const n of [1, 2, 3]) {
    const text = form.elements['b' + n].value.trim();
    if (text) memoBody.append(part('h3', '', document.getElementById('bn' + n).textContent), part('p', '', text));
  }
  memo.hidden = !memoBody.children.length;  // メモがなければ、出さない
}

// ② どの部品を、どの画面に入れるかを決める（1番は、壁打ちのためにあけてある）
const pages = [
  { n: 1, name: '壁打ち', lead: '書くことが決まっていないときに、聞き手の「ことのは」と話して、材料を見つけます。決まっているときは、とばして大丈夫です。', items: [document.querySelector('.kabe')] },
  { n: 2, name: '三つの箱', lead: '思いつくままに、ざっと入れてください。きれいに書かなくて大丈夫です。', items: [topRow, document.querySelector('.sozai'), document.querySelector('.boxes'), ask] },
  { n: 3, name: '自分で書く', lead: '原稿用紙に、自分の言葉で書きます。', items: [memo, desk] },
  { n: 4, name: '見直す', lead: 'つながらないところが、面白いところかもしれません。直すか残すかは、自分で決めます。終わったら、下の黒いボタンで棚に保存します。', items: [review, document.querySelector('form > button.main'), document.getElementById('guest')] },
].filter((page) => page.items.some(Boolean));  // 部品のない画面は、なしにする

// ③ n番の画面だけを見せる
function go(n, move = true) {
  drawMemo();
  for (const page of pages) {
    page.box.hidden = page.n !== n;
    if (page.n === n) page.tab.setAttribute('aria-current', 'step');
    else page.tab.removeAttribute('aria-current');
    if (page.n === n && move) page.head.focus({ preventScroll: true });  // 画面を読み上げる道具にも、変わったことが伝わる
  }
  window.scrollTo(0, 0);
}

// ④ 押すと、n番の画面へ動くボタンを作る
function goButton(text, n) {
  const button = part('button', '', text);
  button.type = 'button';
  button.addEventListener('click', () => go(n));
  return button;
}

// ⑤ 上の「いまどこ」と、それぞれの画面を作る
const bar = part('div', 'steps', '');
document.querySelector('.head-in').append(bar);
bar.classList.toggle('zero', pages[0].n === 1);  // 壁打ちがあれば、〇から数える
pages.forEach((page, i) => {
  page.tab = goButton(page.name, page.n);
  bar.append(page.tab);

  page.box = part('div', 'page', '');
  page.head = part('h2', '', page.name);
  page.head.tabIndex = -1;
  const intro = part('div', '', '');
  intro.append(page.head, part('p', 'lead', page.lead));
  page.box.append(intro);
  page.box.append(...page.items.filter(Boolean));  // ない部品は、とばす
  const row = part('div', 'row turn', '');
  if (pages[i - 1]) row.append(goButton('もどる：' + pages[i - 1].name, pages[i - 1].n));
  if (pages[i + 1]) {
    const next = goButton('次へ：' + pages[i + 1].name, pages[i + 1].n);
    if (page.n > 1) next.classList.add('main');  // 壁打ちの画面では、「送る」がいちばん大事なボタン
    row.append(next);
  }
  page.box.append(row);
  form.append(page.box);
});

// ⑥ タイトルで Enter を押したら、保存ではなく、一つ目の箱へ（変換の Enter では動かない）
titleInput.addEventListener('keydown', (e) => {
  if (e.key === 'Enter' && !e.isComposing) {
    e.preventDefault();
    form.elements.b1.focus();
  }
});

// ⑦ タイトルが空のまま保存しようとしたら、タイトルのある画面にもどす
titleInput.addEventListener('invalid', () => go(2));

// ⑧ はじめの画面：新しく書くときは「三つの箱」、棚から開いたときは「自分で書く」
go(form.querySelector('[name=id]') ? 3 : 2, false);