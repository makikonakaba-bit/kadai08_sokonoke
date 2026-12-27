// ここは autosave.js です（一時保存：書きかけの文章を、ブラウザの中に取っておく）
// （form は draft.js、part は check.js、bar・go は steps.js で作ったものを使う）

// ① 取っておく場所の名前と、取っておく欄を決める
const idInput = form.querySelector('[name=id]');
const saveKey = 'sokonoke-' + (idInput ? idInput.value : 'new');  // 記事ごとに分ける
const fields = ['title', 'kata', 'b1', 'b2', 'b3', 'body'];
if (form.elements.kabe) fields.push('kabe', 'sozai');  // 壁打ちのやりとりと素材も、取っておく

// ② いまの欄の中身を、1つの文字にまとめる
function readForm() {
  return JSON.stringify(fields.map((name) => form.elements[name].value));
}

// ③ 「一時保存しました」の文と、「書きかけを捨てる」ボタンを作る
const saveNote = part('div', 'row save-note', '');
const saveText = part('span', 'sub', '');
const throwAway = part('button', 'quiet', '書きかけを捨てる');
throwAway.type = 'button';
saveNote.append(saveText, throwAway);
saveNote.hidden = true;
bar.after(saveNote);

// ④ 1秒ごとに見て、変わっていたら取っておく
form.reset();              // 開いたときの、もとの中身にそろえる
const first = readForm();  // もとの中身
let last = first;          // さいごに取っておいた中身

function autosave() {
  const now = readForm();
  if (now === last) return;  // 変わっていなければ、何もしない
  last = now;
  if (now === first) {       // もとと同じなら、取っておかなくてよい
    localStorage.removeItem(saveKey);
    saveNote.hidden = true;
  } else {
    localStorage.setItem(saveKey, now);
    saveText.textContent = '一時保存しました。';
    saveNote.hidden = false;
  }
}
setInterval(autosave, 1000);
window.addEventListener('pagehide', autosave);  // 画面を離れるときにも

// ⑤ 書きかけがあれば、欄にもどす
const saved = localStorage.getItem(saveKey);
if (saved) {
  JSON.parse(saved).forEach((value, i) => { form.elements[fields[i]].value = value; });
  form.elements.kata.dispatchEvent(new Event('change'));  // 箱の名前も、型に合わせる
  last = saved;
  saveText.textContent = '書きかけをもどしました。';
  saveNote.hidden = false;
  go(form.elements.body.value ? 3 : 2);
}

// ⑥ 「書きかけを捨てる」：もとの中身にもどす
throwAway.addEventListener('click', () => {
  if (!confirm('書きかけを捨てますか？ 捨てると、元にもどせません。')) return;
  form.reset();
  form.elements.kata.dispatchEvent(new Event('change'));
  autosave();
});

// ⑦ 棚に入れるとき、どの書きかけを送ったかをメモする（棚に入ったら、select.php で消す）
form.addEventListener('submit', () => {
  autosave();
  localStorage.setItem('sokonoke-sent', saveKey);
});
