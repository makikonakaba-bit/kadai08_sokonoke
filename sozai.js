// ここは sozai.js です（素材：壁打ちのまとめを、三つの箱の画面で見られるようにする）
// （form は draft.js、part は check.js、kabe は kabe.js で作ったものを使う）

// ① 素材を出す場所を作る
const sozai = part('div', 'sozai', '');
sozai.innerHTML = `
  <h2>素材</h2>
  <p class="sub">壁打ちで話した、そのままの言葉です。見ながら、下の三つの箱に書き足せます。</p>
  <div class="groups"></div>`;
kabe.after(sozai);
const sozaiLog = form.elements.sozai;  // 素材を入れておく、見えない欄（index.php と detail.php にある）

// ② 素材を、まとまりごとに出す（まだ素材がなければ、場所ごと隠す）
function drawSozai() {
  const groups = sozaiLog.value ? JSON.parse(sozaiLog.value) : [];
  sozai.hidden = groups.length === 0;
  sozai.querySelector('.groups').replaceChildren(...groups.map(({ head, items }) => {
    const group = part('div', '', '');
    const list = part('ul', '', '');
    list.append(...items.map((item) => part('li', '', item)));
    group.append(part('h3', '', head), list);
    return group;
  }));
}
drawSozai();

// ③ 書きかけをもどしたとき、捨てたときにも、出し直す
form.elements.kata.addEventListener('change', drawSozai);