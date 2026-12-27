// ここは kakikake.js です（書きかけの記事を、棚の画面にも出す ／ 「新しく書く」の動き）

// ① 一時保存してある書きかけを読む（なければ null）
function readDraft() {
  const saved = localStorage.getItem('sokonoke-new');
  if (!saved) return null;
  const [title, kata, b1, b2, b3, body, kabe = '', sozai = ''] = JSON.parse(saved);
  // 壁打ちで、自分が話した言葉だけを取り出す
  const talk = kabe ? JSON.parse(kabe).filter((c) => c.who === '書き手').map((c) => c.text).join('\n') : '';
  // 名前：タイトル。まだなければ、書き出しの20字
  const start = (body || b1 || b2 || b3 || talk).replaceAll('・', '').trim().replaceAll('\n', ' ');
  const name = title.trim() || start.slice(0, 20) || '名前のない記事';
  return { title: name, kata, b1: b1 || (b2 || b3 || body ? '' : talk), b2, b3, body, kabe, sozai };
}

// ② 書きかけを、DBの棚に入れる（うまくいったときだけ、一時保存を消す）
async function shelveDraft(draftData) {
  const data = new FormData();
  for (const [name, value] of Object.entries(draftData)) data.append(name, value);
  try {
    const res = await fetch('insert.php', { method: 'POST', body: data });
    if (!res.url.includes('msg=added')) throw new Error();
    localStorage.removeItem('sokonoke-new');
    return true;
  } catch {
    alert('棚に入れられませんでした。書きかけは、そのまま残っています。');
    return false;
  }
}

// ③ 「＋ 新しく書く」：書きかけがあれば、棚に入れてから、新しい紙を出す
document.querySelectorAll('a[href="index.php"]').forEach((link) => {
  link.addEventListener('click', async (e) => {
    if (typeof autosave === 'function') autosave();  // 書く画面なら、いまの文も取っておく
    const now = readDraft();
    if (!now) return;  // 書きかけがなければ、そのまま新しい紙へ
    e.preventDefault();
    if (!confirm('書きかけの「' + now.title + '」を棚に入れて、新しく書き始めます。')) return;
    if (await shelveDraft(now)) location.href = 'index.php';
  });
});

// ④ 棚の画面：いちばん上に、書きかけの記事を出す
const shelf = document.querySelector('.shelf');
const waiting = readDraft();
if (shelf && waiting) {
  const li = document.createElement('li');
  li.innerHTML = `
    <div class="info"><strong></strong><span class="sub">書きかけ・まだ棚に入っていません</span></div>
    <div class="row"><a class="btn main" href="index.php">続きを書く</a><button type="button">棚に入れる</button></div>`;
  li.querySelector('strong').textContent = waiting.title;
  li.querySelector('button').addEventListener('click', async () => {
    if (await shelveDraft(waiting)) location.href = 'select.php?msg=added';
  });
  shelf.prepend(li);
}

// ⑤ 棚の記事に、保存していない続きがあれば、知らせる
document.querySelectorAll('.shelf input[name=id]').forEach((input) => {
  if (!localStorage.getItem('sokonoke-' + input.value)) return;
  const note = document.createElement('span');
  note.className = 'sub';
  note.textContent = '保存していない続きがあります（「開く」と出てきます）';
  input.closest('li').querySelector('.info').append(note);
});
