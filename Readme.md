## プロジェクト概要

- 【クライアント名】
- 【サイトの種類（コーポレートサイト、採用サイトなど）】
- 【制作年】
- ディレクター：【】、デザイン：【】、コーディング：【】、テキスト：【】、撮影：【】

## ディレクトリ構成

- /assets　cssやimage、js、sassなど
- /lib　サイトデータ
- /parts　ctaセクション、パンくず、ページネーションなどの部品
- ページ用phpファイル

## 開発環境について

- 開発ツール　vsCode
- sass　Dart Sass
- JavaScriptは実装前に標準JavaScriptとライブラリの候補を比較し、選定理由・利点と欠点・読み込み負荷・保守性への影響を説明して、コーダーの承認を得ます。選定・確認の詳細は `CODING_RULES.md` に従います。jQueryはプラグイン等との連携で必要な場合のみ、WordPress同梱版を使用します。GSAP・Swiper等は承認された用途に応じて有効化します。

## 実行方法

- Node.js 24系を使用します。エディターは問いません。
- テーマ直下で初回に `npm ci` を実行します。
- 作業開始時に `npm run dev` を実行すると、SCSS保存時に表示用の `assets/css/main.min.css` を自動更新します。終了は `Ctrl+C` です。
- 公開・配布前に `npm run build` を実行し、通常版 `main.css` と圧縮版 `main.min.css` を揃えます。
- Live Sass Compilerとnpmの監視は同時に起動しないでください。
- 外部ライブラリを使う場合は `functions.php` で読み込みを登録し、`assets/js/` に対象要素の存在確認を含む初期化処理を追加します。初期状態では `script.js` のメニュー操作だけが動作し、`init.js` は読み込みません。

## レスポンシブ対応

- 主な表示切り替えは1080px以下／1081px以上です。共通ヘッダーは1080px以下で右上のハンバーガーメニューに切り替えます。
- 下層ページは1080px以下で左ナビ用の余白を解除し、768px以下でフォームの縦並び・文字サイズ・余白を調整します。詳細は `CODING_RULES.md` を参照してください。
- メニュー操作は `assets/js/header-menu.js` の標準JavaScriptで処理します。閉じるボタン・背景クリック・Escキー・リンク選択で閉じ、開いている間は背景のスクロールとフォーカス移動を制御します。

## 公開時にアップロードしないファイル・フォルダ

以下は制作・保守用のため、公開サーバーへアップロードしません。パスはテーマ直下を基準とします。

- `.git/`
- `.vscode/`
- `node_modules/`
- `assets/sass/`
- `.gitignore`
- `package.json`
- `package-lock.json`
- `Readme.md`
- `CODING_RULES.md`
- `AGENTS.md`
- `contctform.html`
- `contactform-comfirm.html`

## コーディング規約

共通幅・ブレークポイント、SCSS構成、BEM・画像・ブランチの命名規則、表示確認の基準は [CODING_RULES.md](CODING_RULES.md) を参照してください。

## アニメーションの共通クラス・設定方法

この案件の共通クラス・設定方法は次のとおりです。

| クラス・属性 | 用途 |
| --- | --- |
| `js-reveal` | 基本の出現アニメーション |
| `js-reveal--image` | 写真用。`js-reveal` と併記 |
| `js-reveal-group` | 時間差で表示するまとまり |
| `js-reveal-group--intro` | 初回描画のちらつきを防ぐ対象。グループの基本クラスと併記 |
| `js-reveal-group--reading-order` | 画面上の読む順に表示。グループの基本クラスと併記 |
| `js-parallax` | スクロール連動の背景移動 |
| `data-motion-delay` | 再生開始の追加遅延。単位は秒 |
| `data-motion-stagger` | グループ内の再生開始間隔。単位は秒 |
| `--parallax-distance` | パララックスの片側の移動量 |

## フォームのクラス名を反映する場合

- 入力用は `contctform.html`、確認用は `contactform-comfirm.html` を参照してください。今回の整理では旧クラスのCSS互換を残していません。
- 管理画面に保存済みのContact Form 7フォームは自動更新されません。既存のフォームID・送信設定・入力項目を保持し、クラス名の変更だけを手動で反映してください。
- 主な変更は `any-text` → `contact-form__optional`、`acc-wrapper` → `contact-form__consent`、`acc` → `contact-form__checkbox`、`contact-privacy-link` → `contact-privacy__link` です。
- 確認画面のボタン用ラッパーは `btn-contact` → `contact-btn` に揃えています。
- 反映後は、入力・確認・戻る・送信・完了を確認してください。

## WordPressプラグイン（基本的なもの）

- BackWPup バックアップ
- Breadcrumb NavXT パンくず設定
- Contact Form 7　お問い合わせ
- Contact Form 7 Multi-Step Forms お問い合わせ確認・完了画面用
- Duplicate Pages　ページ複製用
- WP Multibyte Patch 日本語化
- Yoast SEO SEO設定
- Secure Custom Fields カスタム投稿

## 外部システム連携

- 外部とのシステム連携を行った場合の仕様はここに記載すること

## github　設定方法

- vscodeのターミナルに下記を入力
  - git config --global user.name {自分の名前}
  - git config --global user.email {メールアドレス}
- 最初にコミットしたいファイルやフォルダを用意し、コミットしておく
- vscodeのターミナルに下記を入力
  - git remote add origin https://github.com/{ユーザー名}/{リポジトリ名}.git
  - git branch -M main
  - git push -u origin main
  - ※fatal: remote origin already exists.が表示された場合には、
  - 「git remote rm origin」でoriginを削除し、再度originを登録する
- どのリポジトリに繋がっているか確認したい時は下記を実行
  - git remote -v
- 参考サイト（https://qiita.com/yuto_h9m8/items/1d5867981c81a18bc1db）
