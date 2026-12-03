# DevStudio — WordPress 制作会社サイト（ポートフォリオ）

> 架空の制作会社「DevStudio」のWebサイトを題材に、**WordPressのオリジナルテーマ**、**実績を管理するCMS**、**日本語対応**、**自動テスト**を一通り自作したポートフォリオサイトです。

![状態](https://img.shields.io/badge/状態-開発中・未公開-orange)
![WordPress](https://img.shields.io/badge/WordPress-6.9-21759B?logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Sass](https://img.shields.io/badge/Sass-Dart%20Sass-CC6699?logo=sass&logoColor=white)
![Tests](https://img.shields.io/badge/テスト-Playwright%20%2B%20PHP-2EAD33)

**Figmaデザイン:** [DevStudio — Website Design](https://www.figma.com/design/Jfo3isB5HXCuRh6jcOKzDg/DevStudio-%E2%80%94-Website-Design?node-id=0-1)

---

## 目次

1. [このプロジェクトについて](#1-このプロジェクトについて)
2. [画面](#2-画面)
3. [主な機能と実装状況](#3-主な機能と実装状況)
4. [技術スタック](#4-技術スタック)
5. [設計](#5-設計)
6. [ディレクトリ構成](#6-ディレクトリ構成)
7. [実績の登録方法（管理画面）](#7-実績の登録方法管理画面)
8. [セキュリティと入力検証](#8-セキュリティと入力検証)
9. [テスト結果](#9-テスト結果)
10. [ローカル環境の構築（Windows / XAMPP）](#10-ローカル環境の構築windows--xampp)
11. [開発コマンド](#11-開発コマンド)
12. [デプロイ](#12-デプロイ)
13. [ブランチ運用](#13-ブランチ運用)
14. [今後の予定](#14-今後の予定)
15. [作者](#15-作者)

---

## 1. このプロジェクトについて

### 目的

WordPressの**テーマを一から自作できること**と、**品質を自動テストで確かめる習慣**を示すことを目的にしています。ページビルダーや既製テーマは使っていません。

### 読んでほしい方へ

| 方 | 見てほしい箇所 |
|---|---|
| 採用担当者 | 「個人開発・実績」と、各プロジェクトのページ |
| エンジニア | テーマの構造（[ディレクトリ構成](#6-ディレクトリ構成)）、[テスト](#9-テスト結果)、[設計](#5-設計) |
| 制作会社の方 | デザインの実装（[画面](#2-画面)）、日本語の組版、アクセシビリティ |

### 注意事項

- **DevStudio** は、このサイトのために用意した**制作会社の名称**です。実在の会社ではありません。
- 「個人開発・実績」に掲載しているプロジェクトは、**GitHubで公開している実在のもの**です。
- 制作会社としての架空の案件（制作デモ）は、現在は掲載していません。

---

## 2. 画面

### トップページ（PC）

![トップページ（PC）](screenshots/01-home-desktop.jpg)

ファーストビューには、実在するプロジェクトの実際のゲーム画面を掲載しています。

### トップページ（スマートフォン）

<img src="screenshots/02-home-mobile.png" alt="トップページ（スマートフォン）" width="300">

### 実績一覧（PC）

![実績一覧（PC）](screenshots/03-portfolio-desktop.jpg)

個人開発のプロジェクトを、使用技術・担当範囲とあわせて紹介しています。

### 実績一覧（スマートフォン）

<img src="screenshots/04-portfolio-mobile.png" alt="実績一覧（スマートフォン）" width="300">

### お問い合わせフォーム（PC）

![お問い合わせフォーム（PC）](screenshots/05-contact-desktop.jpg)

### お問い合わせフォームの入力チェック

![入力チェックのエラー表示](screenshots/06-contact-validation.jpg)

未入力の項目はサーバー側で検査し、エラーの項目に `aria-invalid` を付けて、支援技術にも伝わるようにしています。

### 掲載プロジェクトの例：MediaPipe Fruit Ninja

![ゲームプレイ画面](screenshots/07-frut-ninja-gameplay.jpg)

左がWebカメラの手の検出画面、右がUnityのゲーム画面です。

![スタート画面](screenshots/08-frut-ninja-start.jpg)

---

## 3. 主な機能と実装状況

> 注記：この README は `develop` の内容を説明しています。日本語化・ヘッダー/フッター・ブログ・お問い合わせ・404 は PR #4（`feature/japanese-pages`）、掲載プロジェクトの例（MediaPipe Fruit Ninja）と実績の種別の初期値は `feature/frut-ninja-case-study` にあり、統合後に反映されます。

| 機能 | 状態 | 内容 |
|---|:---:|---|
| トップ・About・Services・実績・ブログ・お問い合わせ・404 | ✅ | 日本語で作成済み |
| ヘッダー・フッター | ✅ | 固定ヘッダー、全画面のモバイルメニュー（キーボード操作対応） |
| 実績の管理（カスタム投稿） | ✅ | 管理画面から登録、種別・担当・期間・GitHub URL・画像など |
| 実績の種別（個人開発 / 制作デモ） | ✅ | 新規の実績は「個人開発」が初期値 |
| 実績のカテゴリー絞り込み | ✅ | JavaScriptがなくてもリンクで動作。対応ブラウザでは画面内で切り替え |
| GitHub・デモサイトのリンク | ✅ | URLを入力したときだけ表示。`target="_blank"` と `rel="noopener noreferrer"` を付与 |
| ブログ（カテゴリー・関連記事・前後の記事） | ✅ | 記事3件を掲載（技術ノート） |
| お問い合わせフォーム | ✅ | Contact Form 7。スパム対策のハニーポット付き |
| お問い合わせのメール送信 | ⚠️ | フォームの動作は確認済み。**実際のメール送信は本番環境で未確認** |
| 日本語化 | ✅ | 全文字列を翻訳（`languages/ja.po`）。日本語の組版も調整済み |
| Figmaとの同期 | ❌ | Design Systemまで作成済み。ページのレイアウトは未作成（Figmaプランの上限で中断） |
| 本番公開（デプロイ） | ❌ | 未実施。[デプロイ](#12-デプロイ)を参照 |

✅ 完了 ／ ⚠️ 一部確認済み ／ ❌ 未完了

---

## 4. 技術スタック

| 分類 | 技術 | 選んだ理由 |
|---|---|---|
| CMS | WordPress 6.9 | 記事・実績を非エンジニアが更新できる。管理画面を自作する手間を省く |
| 言語（サーバー側） | PHP 8.3 | WordPressの標準言語。テーマ・カスタム投稿で使用 |
| データベース | MySQL / MariaDB | WordPressの標準。ローカルはXAMPPのMariaDB |
| スタイル | Sass（Dart Sass） | `@use` / `@forward` でファイルを分割。出力はCSS |
| 画面の動き | JavaScript（ES Modules） | ビルド不要。必要なページだけ読み込む |
| 絞り込み・フォーム | Contact Form 7 | 入力検証とメール送信を、既存の仕組みで安全に行う |
| 自動テスト | Playwright / PHP（独自の検証スクリプト） | 画面の動作・アクセシビリティ・管理画面の操作を確認 |
| API文書 | OpenAPI 3.0（swagger-php） | REST APIの仕様を、コードの注釈から生成 |
| フォント | Sora / Inter（セルフホスト） | 外部の配信サービスに頼らず、表示を速く安定させる |

---

## 5. 設計

### 全体の流れ

```mermaid
flowchart LR
  V[訪問者のブラウザ] -->|HTTP| W[Apache + PHP 8.3]
  A[管理者] -->|管理画面| W
  W --> T[DevStudio テーマ]
  T --> D[(MariaDB)]
  T --> C[Contact Form 7]
```

### 設計の判断

- **テンプレート階層どおりに作る。** ページごとのファイルを用意し、同じ部品（カード・見出し・空の状態）は `template-parts/` に分けて再利用します。
- **実績はカスタム投稿で管理する。** 項目（担当、期間、GitHub URL、スクリーンショットなど）は管理画面から入力します。テンプレートに個別の実績を直接書くことはしません。
- **入力値は保存前に検証する。** 不正な値（例：GitHub以外のURL、存在しない日付）は保存せず、以前の値を残して、入力画面にエラーを表示します。
- **絞り込みはリンクで作る。** JavaScriptが動かなくても、カテゴリーのページを開けます。JavaScriptは後から画面内の切り替えを重ねるだけです（プログレッシブエンハンスメント）。
- **JavaScriptはビルドしない。** ES Modulesとして読み込み、WordPressのインポートマップで管理します。
- **見出しと本文の日本語組版に配慮する。** 行間、禁則処理、文節での改行を調整しています。

---

## 6. ディレクトリ構成

このリポジトリは、**WordPressのテーマとドキュメントだけ**を含みます。WordPress本体、`wp-config.php`、アップロード画像、データベースは含みません（[`.gitignore`](.gitignore) で除外）。

```
devstudio-wordpress/
├── README.md
├── composer.json / composer.lock   # 開発用（OpenAPI文書の生成）
├── docs/
│   ├── api/                        # REST APIのOpenAPI文書とPHPの注釈
│   ├── architecture.md             # 全体の構成
│   └── design-system.md            # デザインの仕様（色・文字・間隔）
├── screenshots/                    # READMEで使う実際の画面
├── tools/
│   └── demo-content/               # 実績・記事・固定ページを投入するスクリプト
└── wp-content/themes/devstudio/    # ★ 自作テーマ本体
    ├── functions.php               # 読み込みの入口（処理は書かない）
    ├── inc/                        # PHPの処理（機能ごとに分割）
    │   ├── post-types/             #   実績・お客様の声のカスタム投稿
    │   ├── portfolio.php           #   実績の並び順・URL・データ取得
    │   ├── contact-form.php        #   お問い合わせフォームの設定
    │   └── helpers.php             #   表示用の補助関数
    ├── template-parts/             # 再利用する部品（セクション・カード）
    ├── page-templates/             # 固定ページ用のテンプレート
    ├── assets/
    │   ├── scss/                   # スタイル（@use / @forward で分割）
    │   ├── js/                     # 画面の動き（ES Modules）
    │   └── fonts/                  # Sora・Inter（セルフホスト）
    ├── languages/                  # 日本語の翻訳（ja.po / ja.mo）
    ├── scripts/                    # 翻訳・フォントのビルド
    └── tests/                      # 自動テスト（PHP・Playwright）
```

---

## 7. 実績の登録方法（管理画面）

1. WordPressの管理画面で **「実績」→「新規プロジェクトを追加」** を開きます。
2. **タイトル**を入力し、**本文**に詳しい内容（課題、構成、担当、工夫）を書きます。
3. **抜粋**（一覧に表示する概要文）、**アイキャッチ画像**（カバー）を設定します。
4. 右のサイドバーで、**カテゴリー**と**使用技術**を選びます。
5. 本文の下にある **「Project details」** 欄（ブロックエディタでは「Meta Boxes」パネル内）で、次の項目を入力します。

| 項目 | 入力内容 | 検査 |
|---|---|---|
| 種別 | 個人開発 / 制作デモ | 選択肢から選ぶ |
| 担当範囲 | 自分の役割 | 文字列 |
| ステータス | 完了・進行中・公開運用中・構想 | 選択肢から選ぶ |
| 開始日・完了日 | 期間の表示に使う | 実在する日付（YYYY-MM-DD） |
| GitHubリポジトリURL | リポジトリのURL | `github.com` のURLだけ受け付ける |
| デモサイトURL | 公開しているサイトのURL | `https://` で始まるURL |
| スクリーンショット | 追加の画像 | 画像のみ、最大24枚 |
| 注目プロジェクト | チェックすると一覧の先頭に出る | — |
| ケーススタディ（4項目） | 課題と目的、構成と実装、担当・貢献、課題と解決 | 文字列（HTMLは除去） |

入力に誤りがあると、その項目は保存されず、**以前の値が残ります**。エラーの内容は、次に編集画面を開いたときに表示されます。

---

## 8. セキュリティと入力検証

| 対策 | 内容 |
|---|---|
| 出力のエスケープ | 表示するすべての値を `esc_html` / `esc_attr` / `esc_url` などで処理 |
| 入力の検証 | 項目ごとに形式を検査（URLの形式とドメイン、日付、選択肢、画像ID） |
| nonce（改ざん防止） | 管理画面の保存処理で、フォームの正当性を確認 |
| 権限の確認 | 保存と項目の読み書きで、編集権限を確認（購読者は保存できない） |
| 外部リンク | 新しいタブで開き、`rel="noopener noreferrer"` を付与 |
| お問い合わせのスパム対策 | 人には見えない項目（ハニーポット）に入力があれば、スパムとして拒否 |
| テストファイル | 特定のテストは、Web経由では実行されない（404を返す） |

---

## 9. テスト結果

テストは次の3種類です。

- **構文チェック**：テーマのすべてのPHPファイルを `php -l` で検査
- **PHP結合テスト**：登録・検証・保存・移行・並び順・表示・削除を、実際のWordPressで確認
- **Playwright（E2E）**：ブラウザで実際の操作を確認。画面サイズは 390 / 768 / 1440 px

| 種類 | 対象 | 結果（直近の実行） |
|---|---|---|
| 構文チェック | テーマのPHP 47ファイル | ✅ 47 / 47 合格 |
| PHP結合テスト | 実績の登録・検証・移行・並び順・表示 | ✅ 76 件 合格 |
| 主要ページ × 3画面幅 | 状態コード、`lang="ja"`、h1は1つ、横スクロールなし、JSエラーなし | ✅ 32 件 合格 |
| アクセシビリティ（axe-core） | 全主要ページ、WCAG 2.x の A / AA | ✅ 重大な違反なし（1件修正：必須マークの色） |
| お問い合わせフォーム | 必須項目、メール形式、スパム対策 | ✅ 4 件 合格 |
| 実績・管理画面・ナビゲーション | 絞り込み、管理画面での作成・公開・削除 | ⚠️ 直近の変更後の全件実行は未実施 |

> 注記：実績の表示を変更した後、実績と管理画面のテストは再実行していません。最新の結果は `npm test` で確認できます。

確認作業で見つけて直した不具合の例：

- 管理画面で保存時のエラーが表示されない（ブロックエディタが裏で保存するため）
- ページ送りのリンクが縦に並んでしまう
- 日本語の記事の読了時間が、英語用の数え方で計算されていた
- ナビゲーションの「ブログ」が、実績ページでも選択状態になる

---

## 10. ローカル環境の構築（Windows / XAMPP）

### 必要なもの

- XAMPP（Apache、MariaDB、PHP 8.3）
- Node.js（LTS）と npm
- Git
- Chromium（テスト用。`npx playwright install chromium` で導入）

### 手順

**1. XAMPPを起動する**

コントロールパネルで **Apache** と **MySQL** を起動します。

**2. WordPress本体を配置する**

WordPress 6.9 を `C:\xampp\htdocs\devstudio` に展開します。（このリポジトリにはWordPress本体は含まれません。）

**3. テーマを配置する**

```powershell
git clone https://github.com/tanakaseidy3103/devstudio-wordpress.git C:\temp\devstudio-repo
xcopy /E /I C:\temp\devstudio-repo\wp-content\themes\devstudio C:\xampp\htdocs\devstudio\wp-content\themes\devstudio
```

**4. データベースを作る**

phpMyAdmin（`http://localhost/phpmyadmin`）で、データベース `devstudio_wp` を作成します（文字コードは `utf8mb4_unicode_ci`）。

**5. WordPressをインストールする**

`http://localhost/devstudio/` を開き、画面の指示に従ってインストールします。サイトの言語は **日本語** を選びます。

**6. テーマとプラグインを有効にする**

- 「外観 → テーマ」で **DevStudio** を有効化します。
- 「プラグイン」で **Contact Form 7** を有効化します（Flamingo は任意）。

**7. 固定ページとメニューを作る**

| ページ名 | テンプレート |
|---|---|
| ホーム（「設定 → 表示設定」で「固定ページ」に設定） | 既定 |
| 私たちについて | About |
| サービス | Services |
| 実績 | Portfolio |
| ブログ（「投稿ページ」に設定） | 既定 |
| お問い合わせ | Contact |

「設定 → パーマリンク」は **投稿名** にします。

**8. お問い合わせフォームを作る**

「お問い合わせ → フォーム」で、**タイトルを「DevStudio Contact」** として新規作成します。テンプレートは、シーダー（次の手順）で日本語版に差し替えられます。

**9. サンプルの実績と記事を投入する（任意）**

```powershell
cd C:\xampp\htdocs\devstudio
php tools\demo-content\seed.php
```

実行するたびに、同じ内容を更新します（重複は作りません）。`php tools\demo-content\seed.php --remove` で、投入したものだけを削除できます。

**10. 動作を確認する**

`http://localhost/devstudio/` を開きます。

---

## 11. 開発コマンド

テーマのフォルダ（`wp-content/themes/devstudio`）で実行します。

| コマンド | 内容 |
|---|---|
| `npm install` | 依存パッケージの導入（初回のみ） |
| `npm run build` | Sassを圧縮してCSSを生成 |
| `npm run watch` | 保存のたびにCSSを再生成 |
| `npm run i18n` | 翻訳ファイルを生成（`.pot` と `.mo`） |
| `npm run i18n:check` | 未翻訳の文字列があれば失敗にする |
| `npm run lint:php` | PHPの構文チェック |
| `npm run test:php` | PHP結合テスト |
| `npm run test:e2e` | Playwrightによる画面テスト（`WP_BASE_URL` でサイトのURLを指定可能） |
| `npm test` | 上の3つをまとめて実行 |

API文書は、リポジトリのルートで `composer docs:api` を実行すると生成されます。

---

## 12. デプロイ

**現在、本番公開はしていません。** 公開先（レンタルサーバーまたはVPS）と費用は、確認のうえ決める予定です。

公開時の計画：

1. 公開先でPHP 8.3・MariaDB・HTTPS（SSL）を用意する
2. 本番用の設定（`wp-config.php`）は、リポジトリに含めず、サーバー上に直接置く
3. テーマのファイルだけを転送し、本番のデータベースは別に用意する
4. 公開後に、主要ページ・お問い合わせのメール送信・管理画面の操作を確認する
5. 定期的なバックアップと、WordPress本体・プラグインの更新を行う

---

## 13. ブランチ運用

| ブランチ | 役割 |
|---|---|
| `main` | 安定した版（テストを通過したものだけを入れる） |
| `develop` | 作業の統合先。機能ごとのPull Requestをここへ入れる |
| `feature/*` | 機能ごとの作業 |
| `fix/*` | 不具合の修正 |
| `docs/*` | 文書の改善 |

作業は `feature/*` で行い、Pull Requestで `develop` に統合します。安定した版になったら、`develop` を `main` に統合します。

---

## 14. 今後の予定

- [ ] 本番環境への公開（費用の確認後）
- [ ] お問い合わせのメール送信の確認（SMTPの設定を含む）
- [ ] Figmaのページ（トップ・各ページ）の作成と、実装との同期
- [ ] SEO（メタ説明、OGP、構造化データ）の整備
- [ ] 残りの個人開発プロジェクトの掲載（実在するものだけ）
- [ ] 公開後のパフォーマンス計測と改善

---

## 15. 作者

- **作者：** Tanaka Seidy（GitHub: [@tanakaseidy3103](https://github.com/tanakaseidy3103)）
- **リポジトリ：** https://github.com/tanakaseidy3103/devstudio-wordpress
- **Figmaデザイン：** https://www.figma.com/design/Jfo3isB5HXCuRh6jcOKzDg/DevStudio-%E2%80%94-Website-Design?node-id=0-1

---

<details>
<summary>English summary</summary>

A portfolio site for a fictional studio ("DevStudio") built as a **custom WordPress theme** (PHP 8.3, Sass, vanilla ES-module JavaScript). It includes a project CMS (custom post type with validated fields), a category filter that works without JavaScript, Japanese translation, a Contact Form 7 form with a honeypot, and automated tests (PHP integration tests and Playwright with axe-core).

Status: development; not deployed yet. Personal projects shown on the site are real repositories on GitHub.

See the Japanese sections above for setup and details.

</details>
