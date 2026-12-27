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

// ② どの部品を、どの画面に入れるかを決める（1番は、壁打ちのためにあけてある）
const pages = [
  { n: 1, name: '壁打ち', items: [document.querySelector('.kabe')] },
  { n: 2, name: '三つの箱', items: [topRow, document.querySelector('form > .sub'), document.querySelector('.sozai'), document.querySelector('.boxes'), ask] },
  { n: 3, name: '自分で書く', items: [desk] },
  { n: 4, name: '見直す', items: [review, document.querySelector('form > button.main')] },
].filter((page) => page.items.some(Boolean));  // 部品のない画面は、なしにする

// ③ n番の画面だけを見せる
function go(n) {
  for (const page of pages) {
    page.box.hidden = page.n !== n;
    page.tab.toggleAttribute('aria-current', page.n === n);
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
  page.box.append(...page.items.filter(Boolean));  // ない部品は、とばす
  const row = part('div', 'row turn', '');
  if (pages[i - 1]) row.append(goButton('← もどる', pages[i - 1].n));
  if (pages[i + 1]) row.append(goButton('次へ →', pages[i + 1].n));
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
go(form.querySelector('[name=id]') ? 3 : 2);