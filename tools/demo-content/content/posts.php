<?php
/**
 * Blog posts for the seeder: technical notes about how this theme is
 * built (real content, not fictional).
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Block markup helpers.
 *
 * @param string $text Paragraph text.
 * @return string
 */
function ds_seed_p( $text ) {
	return "<!-- wp:paragraph -->\n<p>{$text}</p>\n<!-- /wp:paragraph -->";
}

/**
 * Heading block.
 *
 * @param string $text Heading text.
 * @return string
 */
function ds_seed_h2( $text ) {
	return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">{$text}</h2>\n<!-- /wp:heading -->";
}

/**
 * Code block (content is escaped).
 *
 * @param string $code Code.
 * @return string
 */
function ds_seed_code( $code ) {
	return "<!-- wp:code -->\n<pre class=\"wp-block-code\"><code>" . esc_html( $code ) . "</code></pre>\n<!-- /wp:code -->";
}

/**
 * Post definitions.
 *
 * @return array[]
 */
function ds_seed_post_data() {
	return array(
		array(
			'slug'     => 'japanese-typography-in-wordpress-theme',
			'title'    => 'WordPressテーマで日本語の組版を整える',
			'excerpt'  => '行間、禁則処理、文節単位の改行、フォントの代替指定。日本語サイトとして読みやすくするためにテーマで行った設定をまとめます。',
			'date'     => '2026-12-02 18:00:00',
			'category' => array( 'フロントエンド', 'frontend' ),
			'image'    => array( 'article-typography.jpg', '日本語と英字のタイポグラフィのイメージ' ),
			'content'  => implode(
				"\n\n",
				array(
					ds_seed_p( '英語を前提にしたデザインをそのまま日本語にすると、行間が詰まって見えたり、見出しが単語の途中で改行されたりします。このサイトでは、テーマのCSSでいくつかの設定を加えています。' ),
					ds_seed_h2( 'フォント：英字だけWebフォント、日本語はOSのフォント' ),
					ds_seed_p( '英字には Sora と Inter（ラテン文字のサブセット、合計約80KB）をセルフホストし、日本語はOSに入っているフォントを使います。日本語のWebフォントは数MBになることがあるため、表示速度を優先しました。' ),
					ds_seed_code( '$font-japanese: "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Noto Sans JP", "Yu Gothic UI", "Meiryo", sans-serif;' ),
					ds_seed_p( 'Windowsでは "Yu Gothic" ではなく "Yu Gothic UI" を指定しています。前者は標準の太さが細く表示されるためです。' ),
					ds_seed_h2( '行間と禁則処理' ),
					ds_seed_p( '本文の行間は 1.8 にし、line-break: strict で小さい「ゃ」や閉じ括弧が行頭に来ないようにしています。長いURLがはみ出さないよう overflow-wrap: anywhere も指定しました。' ),
					ds_seed_h2( '見出しを文節で改行する' ),
					ds_seed_p( '見出しには word-break: auto-phrase を指定し、対応ブラウザでは文節の区切りで改行されるようにしています。強調したいフレーズは white-space: nowrap で途中改行を防いでいます。' ),
					ds_seed_code( "h1, h2, h3 {\n  font-feature-settings: \"palt\";\n  word-break: auto-phrase;\n  text-wrap: balance;\n}" ),
				)
			),
		),
		array(
			'slug'     => 'portfolio-cms-with-custom-post-types',
			'title'    => 'カスタム投稿タイプで実績をCMS管理する',
			'excerpt'  => '実績を管理画面から追加・編集できるようにするために、カスタム投稿タイプ、タクソノミー、メタボックスをどう設計したかを紹介します。',
			'date'     => '2026-12-02 10:00:00',
			'category' => array( 'WordPress開発', 'wordpress' ),
			'image'    => array( 'article-custom-post-type.jpg', 'カード一覧のイメージ' ),
			'content'  => implode(
				"\n\n",
				array(
					ds_seed_p( '実績をテンプレートに直接書くと、更新のたびにコードの修正が必要になります。このサイトでは、実績をカスタム投稿タイプ ds_project として管理画面から登録できるようにしています。' ),
					ds_seed_h2( '標準機能で足りるものは標準機能で' ),
					ds_seed_p( 'タイトル、本文、抜粋（概要）、アイキャッチ画像はWordPressの標準機能を使い、カテゴリーは公開ページを持つタクソノミー、使用技術は公開ページを持たないタクソノミーにしました。内容の薄いアーカイブページが検索エンジンに増えないようにするためです。' ),
					ds_seed_h2( 'カスタムフィールドは検証してから保存' ),
					ds_seed_p( 'GitHubのURLは github.com のみ、日付は YYYY-MM-DD の実在する日付のみを受け付けます。不正な値は保存せずに以前の値を残し、エラーを編集画面に表示します。保存処理では nonce とユーザー権限を必ず確認しています。' ),
					ds_seed_code( "if ( ! wp_verify_nonce( \$nonce, \$action ) ) {\n\treturn;\n}\nif ( ! current_user_can( 'edit_post', \$post_id ) ) {\n\treturn;\n}" ),
					ds_seed_h2( '実在のプロジェクトと制作デモを分ける' ),
					ds_seed_p( '各プロジェクトには「個人開発」か「制作デモ」の種別があり、初期値は制作デモです。実績ページでは個人開発を先に別のセクションで表示し、制作デモには架空の案件であることを明記しています。' ),
				)
			),
		),
		array(
			'slug'     => 'e2e-testing-wordpress-theme-with-playwright',
			'title'    => 'PlaywrightでWordPressテーマをE2Eテストする',
			'excerpt'  => 'テスト用データの作成と削除、管理画面の操作、JavaScriptなしの動作確認まで。WordPressテーマをPlaywrightでテストする方法です。',
			'date'     => '2026-12-01 10:00:00',
			'category' => array( '品質・テスト', 'testing' ),
			'image'    => array( 'article-e2e-testing.jpg', 'テスト結果のイメージ' ),
			'content'  => implode(
				"\n\n",
				array(
					ds_seed_p( 'テーマの機能が増えると、画面を目で確認するだけでは不具合を見逃します。このサイトでは、PHPの結合テストとPlaywrightによるE2Eテストを用意しています。' ),
					ds_seed_h2( 'テストデータは毎回作って毎回消す' ),
					ds_seed_p( 'テストの前にPHPのCLIスクリプトでプロジェクトやカテゴリー、一時的な管理者ユーザーを作成し、終了後にすべて削除します。作成したデータには目印のメタ情報を付け、手で作ったコンテンツを消さないようにしています。' ),
					ds_seed_code( "npm run test:php   # PHPの結合テスト\nnpm run test:e2e   # Playwright" ),
					ds_seed_h2( 'JavaScriptなしでも確認する' ),
					ds_seed_p( 'カテゴリーの絞り込みは、JavaScriptが無効な状態でもリンクとして動くことをテストしています。JavaScriptが有効な場合は、ページを再読み込みせずに結果が切り替わり、URLと戻るボタンが正しく動くことを確認します。' ),
					ds_seed_h2( '管理画面の操作もテストする' ),
					ds_seed_p( 'ブロックエディタでプロジェクトを作成・公開・編集し、不正なURLが保存されないこと、ゴミ箱への移動と完全削除までを自動で確認しています。テストで見つかった、エラーメッセージがエディタに表示されない不具合もこのテストで修正を確認しました。' ),
				)
			),
		),
	);
}
