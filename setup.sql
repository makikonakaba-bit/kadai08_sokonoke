-- そこのけ文章帖（PHP版）の表
-- phpMyAdmin で左で使う DB を選び（パソコンでは gs_db_class）、「SQL」タブに貼って1回だけ実行します

CREATE TABLE notes (
  id         INT AUTO_INCREMENT PRIMARY KEY,       -- 記事の番号（自動で増える）
  kata       VARCHAR(20)  NOT NULL DEFAULT 'essay',-- 記事の型（essay・review・work・opinion）
  b1         TEXT NOT NULL,                        -- 一の箱のメモ
  b2         TEXT NOT NULL,                        -- 二の箱のメモ
  b3         TEXT NOT NULL,                        -- 三の箱のメモ
  title      VARCHAR(200) NOT NULL,                -- タイトル
  body       TEXT NOT NULL,                        -- 本文（自分で書いた文章）
  created_at DATETIME NOT NULL,                    -- 書きはじめた日時
  updated_at DATETIME NOT NULL,                    -- さいごに直した日時
  kabe       MEDIUMTEXT,                           -- 壁打ちのやりとり
  sozai      MEDIUMTEXT,                           -- 素材（壁打ちのまとめ）
  user_id    INT                                   -- 持ち主（users の id）
) DEFAULT CHARSET=utf8mb4;

-- 使う人の名簿
CREATE TABLE users (
  id         INT AUTO_INCREMENT PRIMARY KEY,       -- 会員番号（自動で増える）
  name       VARCHAR(50)  NOT NULL UNIQUE,         -- ログインの名前（同じ名前は使えない）
  password   VARCHAR(255) NOT NULL,                -- パスワード（読めない形に変えて入れる）
  created_at DATETIME     NOT NULL                 -- 登録した日時
) DEFAULT CHARSET=utf8mb4;

-- AIを使った回数（1人、1日ごとに1行）
CREATE TABLE ai_counts (
  user_id INT  NOT NULL,                           -- 使った人（users の id）
  ai_day  DATE NOT NULL,                           -- 使った日
  times   INT  NOT NULL,                           -- その日の回数
  PRIMARY KEY (user_id, ai_day)                    -- 同じ人の同じ日は、1行だけ
) DEFAULT CHARSET=utf8mb4;

-- お問い合わせ
CREATE TABLE contacts (
  id         INT AUTO_INCREMENT PRIMARY KEY,       -- お問い合わせの番号
  name       VARCHAR(50)  NOT NULL,                -- お名前（空でもよい）
  email      VARCHAR(200) NOT NULL,                -- お返事の宛先（空でもよい）
  message    TEXT         NOT NULL,                -- 内容
  created_at DATETIME     NOT NULL                 -- 届いた日時
) DEFAULT CHARSET=utf8mb4;
