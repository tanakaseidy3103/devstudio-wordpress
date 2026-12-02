<?php
/**
 * Project content for the seeder.
 *
 * Personal projects describe real repositories of github.com/tanakaseidy3103;
 * every statement is taken from the repository README. Status and period
 * are based on the repository dates and can be corrected in the admin.
 *
 * Demo projects are fictional (type "demo"): clients are invented and no
 * results or figures are claimed.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Wrap plain paragraphs in block markup.
 *
 * @param string ...$paragraphs Paragraph texts.
 * @return string
 */
function ds_seed_paragraphs( ...$paragraphs ) {
	return implode(
		"\n\n",
		array_map( static fn( $text ) => "<!-- wp:paragraph -->\n<p>{$text}</p>\n<!-- /wp:paragraph -->", $paragraphs )
	);
}

/**
 * Project definitions.
 *
 * @return array[]
 */
function ds_seed_project_data() {
	$role = '個人開発（企画・設計・実装・テスト）';

	return array(
		// -----------------------------------------------------------------
		// Personal projects (real)
		// -----------------------------------------------------------------
		array(
			'slug'         => 'ai-agent-builder',
			'title'        => 'AI Agent Builder',
			'excerpt'      => '自然言語の依頼から、AIコーディングツール向けの「Agent Skill」を生成し、Dockerサンドボックスで検証するプラットフォーム。',
			'content'      => ds_seed_paragraphs(
				'AI Agent Builderは、平易な言葉で書いた依頼を「Agent Skill」に変換するプラットフォームです。Skillは SKILL.md、Pythonスクリプト、ユニットテスト、評価ケースからなる小さなパッケージで、Claude Code・Codex・Cursor などのAIコーディングツールにインストールして使えます。',
				'Skillはローカルモデル（Ollama）が生成し、静的検証のあと隔離されたDockerコンテナで実行されます。実際の失敗内容をもとに修復を行い、最終的なステータスはモデルではなく検証結果によって決まります。Studio UIは英語と日本語に対応しています。'
			),
			'date'         => '2026-11-05 10:00:00',
			'category'     => array( 'AI・機械学習', 'ai' ),
			'technologies' => array( 'React', 'TypeScript', 'Vite', 'Python', 'FastAPI', 'PostgreSQL', 'Docker', 'Ollama', 'Playwright' ),
			'image'        => array( 'github/ai-agent-builder.jpg', 'AI Agent BuilderのStudio画面' ),
			'gallery'      => array( array( 'github/ai-agent-builder-skill-flow.jpg', 'Skillのファイル構成から生成したSkill Flow図' ) ),
			'meta'         => array(
				'_ds_project_type'      => 'personal',
				'_ds_project_role'      => $role,
				'_ds_status'            => 'in_progress',
				'_ds_period_start'      => '2026-11-05',
				'_ds_completion_date'   => '',
				'_ds_github_url'        => 'https://github.com/tanakaseidy3103/AI-Agent-Builder',
				'_ds_featured'          => 1,
				'_ds_case_problem'      => "言語モデルに「コードからXを探すツール」を頼むと、一見正しいコードが返ってきます。しかし、実際に動くか、空の入力を扱えるか、説明どおりに動作するかは、利用者の環境で初めて分かることが少なくありません。\n生成物に「何を検証し、何が通り、何が失敗し、何が未検証なのか」という根拠を持たせ、人が信頼してよいか判断できるようにすることを目的にしました。",
				'_ds_case_solution'     => "React + TypeScript のStudio UIと、FastAPI のバックエンドで構成しています。ローカルモデル（Ollama）が、仕様 → 評価ケース → コード → ユニットテストの順に段階的に生成します。\n各パッケージは静的検証（構造、マニフェスト、危険な命令、シークレット、Pythonのポリシー）を通したうえで、Dockerコンテナ内でテストと評価ケースを実行します。失敗した場合は実際のエラーをもとに上限付きの修復ループを回し、ステータス（validation_failed / validated / verified）は検証結果によって決まります。",
				'_ds_case_contribution' => '企画、アーキテクチャ設計、バックエンド（Python・FastAPI・SQLAlchemy・Alembic）、フロントエンド（React 19・TanStack Query・Tailwind CSS）、サンドボックス、テスト（pytest・Vitest・Playwright）まで一人で担当しました。',
				'_ds_case_challenges'   => "生成されたコードを安全に実行するため、静的検証は「速いフィードバック」と位置づけ、セキュリティの境界はDockerサンドボックスに置きました。コンテナはネットワーク無効・読み取り専用・メモリやプロセス数の制限付きで、実行ごとに新しく作成します。\nまた、評価ケースが3件以上ある場合は最後の1件をホールドアウトとしてコード生成側に見せず、テストへの過剰適合を防いでいます。",
			),
		),
		array(
			'slug'         => 'agentworld',
			'title'        => 'AgentWorld',
			'excerpt'      => 'ローカルで動くMeta Llama 3.2を使い、3体のAIエージェントが計画・会話・建築を行う様子を観察・評価できるUnity製の実験環境。',
			'content'      => ds_seed_paragraphs(
				'AgentWorldは、協調して動くAIエージェントを構築・テスト・評価するためのビジュアルな実験環境です。Unity 6で作ったピクセルアートの世界で、3体のエージェント（調整役・探索役・建築役）が計画を立て、会話し、村をつくります。',
				'Meta Llama 3.2（3B）をOllama経由でローカル実行し、判断はモデルが行います。Unityはすべての判断を実行前にワールドの状態と照合し、誰が何を決め、何が検証され、何が建てられたかを画面上で確認できます。Meta Global AI Developer Hackathon 2026向けに制作しました。'
			),
			'date'         => '2026-10-19 10:00:00',
			'category'     => array( 'AI・機械学習', 'ai' ),
			'technologies' => array( 'Unity 6', 'C#', 'Meta Llama 3.2', 'Ollama' ),
			'image'        => array( 'github/agentworld.jpg', 'AgentWorldのMission Control画面' ),
			'gallery'      => array( array( 'github/agentworld-evaluation.jpg', 'AgentWorldの評価レポート画面' ) ),
			'meta'         => array(
				'_ds_project_type'      => 'personal',
				'_ds_project_role'      => $role,
				'_ds_status'            => 'completed',
				'_ds_period_start'      => '2026-10-19',
				'_ds_completion_date'   => '2026-11-04',
				'_ds_github_url'        => 'https://github.com/tanakaseidy3103/AgentWorld',
				'_ds_featured'          => 1,
				'_ds_case_problem'      => "AIエージェントはチャット画面を離れ、ゲームやツールの中で行動するようになっています。しかし多くのデモは最終的な答えだけを示し、モデルが何をなぜ判断したのか、その行動が妥当で安全だったのか、チームとして再現性があるのかが分かりません。\nこの3つの問いを、一つの画面で観察・検証できる環境を目指しました。",
				'_ds_case_solution'     => "Llamaはスキル名を含むJSONで行動を提案し、Unityがスキルレジストリ・エージェントの権限・現在のワールドの状態と照合してから実行します。モデルの出力をコードとして実行することはありません。\n計測を伴うスキルはUnityが実測した値を返すため、エージェントが報告する数値はモデルの予測ではなく実測値です。用意したシナリオを実行すると、結果・建設数・無効な応答の数・リカバリー・所要時間がテキストとJSONのレポートとして出力されます。",
				'_ds_case_contribution' => 'コンセプト設計、Unity（C#）によるワールド・エージェント・スキルの実装、Ollamaとの連携、評価シナリオとレポート機能まで一人で担当しました。',
				'_ds_case_challenges'   => "小型モデルは存在しない場所や容量を超えた敷地を選ぶことがあります。Unityが探索済みでない敷地や空きのない敷地を却下し、エラーメッセージを添えて1回だけ再試行させる設計にしました。\n建物の配置（地図の範囲、道路との重なり、建物同士の間隔）は常にUnityが決め、モデルの判断に依存しないようにしています。",
			),
		),
		array(
			'slug'         => 'aws-cloud-designer',
			'title'        => 'AWS Cloud Designer',
			'excerpt'      => 'キャンバス上でAWS構成を設計し、設計・セキュリティ上の問題のチェック、月額コストの概算、Terraformの出力までを行えるWebアプリケーション。',
			'content'      => ds_seed_paragraphs(
				'AWS Cloud Designerは、EC2・S3・RDS・Lambda・ALB・CloudFrontをキャンバスに配置してつなぎ、構成の問題やセキュリティ上の不備を確認できるWebアプリケーションです。',
				'構成からTerraformを出力でき、出力したコードは terraform fmt と terraform validate を通ります。自分で書いたTerraformを解析する静的セキュリティ分析機能も備えています。Next.js 15、React 19、TypeScript（strict）、React Flow、Tailwind CSS v4 で構築しています。'
			),
			'date'         => '2026-06-17 10:00:00',
			'category'     => array( 'Webアプリケーション', 'web-application' ),
			'technologies' => array( 'Next.js', 'React', 'TypeScript', 'React Flow', 'Tailwind CSS', 'Terraform' ),
			'image'        => array( 'github/aws-cloud-designer.jpg', 'AWS Cloud Designerのキャンバス画面' ),
			'meta'         => array(
				'_ds_project_type'      => 'personal',
				'_ds_project_role'      => $role,
				'_ds_status'            => 'maintained',
				'_ds_period_start'      => '2026-06-17',
				'_ds_completion_date'   => '',
				'_ds_github_url'        => 'https://github.com/tanakaseidy3103/aws-cloud-designer',
				'_ds_project_url'       => 'https://aws-cloud-designer.vercel.app',
				'_ds_featured'          => 1,
				'_ds_case_problem'      => 'AWSの構成図を描いても、配線のミス、セキュリティ上の不備、コスト、IaC（Terraform）への落とし込みは別々に確認する必要があります。設計から検証、Terraformの生成までを一つの画面で行えるようにすることを目的にしました。',
				'_ds_case_solution'     => "キャンバス上の構成を「InfraModel」という正規化されたグラフに変換し、構成検証（23ルール）、設計時のセキュリティチェック（18ルール）、Terraformの生成をすべて同じモデルから行います。\n生成したTerraformや手書きの .tf ファイルは、式を評価しない独自のHCLパーサで解析し、24ルールのセキュリティ分析を実行します。指摘ごとにファイル・行・根拠・リスク・対処方法を表示します。",
				'_ds_case_contribution' => '設計、実装、テスト、Vercelでの公開まで一人で担当しました。',
				'_ds_case_challenges'   => '出力するTerraformは、専用VPCとパブリック／プライベートサブネット、RDSのパスワードはSecrets Manager、S3は非公開かつTLSのみ許可、CloudFrontはOAC経由など、安全な初期設定になるよう設計しました。',
			),
		),
		array(
			'slug'         => 'ec-design-portfolio',
			'title'        => 'EC Design Portfolio',
			'excerpt'      => 'ECサイトの運営・データ更新業務を想定し、架空のスキンケアブランドの販促バナー・商品画像・商品詳細ページ・メールマガジンを制作したデザインポートフォリオ。',
			'content'      => ds_seed_paragraphs(
				'架空のスキンケアブランド「MIZUHA（瑞葉）」の冬キャンペーンを題材に、モール型ECで実際に必要になる制作物を一式そろえ、React + TypeScript のWebサイトとしてまとめたポートフォリオです。',
				'ブランド・商品・価格・キャンペーンはすべて架空で、画像とイラストはすべてオリジナルのSVGで制作しています。'
			),
			'date'         => '2026-11-26 10:00:00',
			'category'     => array( 'Webサイト制作', 'website' ),
			'technologies' => array( 'React', 'TypeScript', 'Vite', 'SVG' ),
			'image'        => array( 'github/ec-design-portfolio.jpg', 'EC Design Portfolioのトップページ' ),
			'meta'         => array(
				'_ds_project_type'      => 'personal',
				'_ds_project_role'      => '個人制作（デザイン・実装）',
				'_ds_status'            => 'completed',
				'_ds_completion_date'   => '2026-11-26',
				'_ds_github_url'        => 'https://github.com/tanakaseidy3103/ec-design-portfolio',
				'_ds_case_problem'      => 'モール型ECの運営で実際に必要になる制作物（販促バナー、商品画像、商品詳細ページ、メールマガジン）を、一つのアートディレクションで一式そろえることを目的にしました。',
				'_ds_case_solution'     => "React + TypeScript + Vite のシングルページアプリケーションとして構成し、静的ホスティングで動作します。\nメールマガジンは幅600px・テーブルレイアウト・インラインCSSのHTMLメールとして実装し、スマートフォンでは1カラムになるようにしています。PC・タブレット・スマートフォン（320〜1440px）での表示を確認しています。",
			),
		),
		array(
			'slug'         => 'hal-cinema',
			'title'        => 'HAL CINEMA（映画館予約システム）',
			'excerpt'      => 'Laravelで構築した、映画館の上映スケジュール確認と座席予約のためのWebアプリケーション。',
			'content'      => ds_seed_paragraphs(
				'映画館のWebサイトを想定し、上映スケジュールの確認から座席を選んだチケット予約（シミュレーション）までを行えるアプリケーションです。黒と赤を基調にしたダークモードのUIを採用しています。'
			),
			'date'         => '2026-05-28 10:00:00',
			'category'     => array( 'Webアプリケーション', 'web-application' ),
			'technologies' => array( 'PHP', 'Laravel', 'MySQL', 'Tailwind CSS', 'Vite' ),
			'image'        => array( 'github/cinema-system.jpg', 'HAL CINEMAのトップページ' ),
			'meta'         => array(
				'_ds_project_type'      => 'personal',
				'_ds_project_role'      => $role,
				'_ds_status'            => 'completed',
				'_ds_period_start'      => '2026-05-28',
				'_ds_completion_date'   => '2026-08-08',
				'_ds_github_url'        => 'https://github.com/tanakaseidy3103/cinema-system',
				'_ds_case_problem'      => '利用者が当日の上映スケジュールを素早く確認し、そのまま座席を選んでチケットを予約できることを目的にしました。',
				'_ds_case_solution'     => 'バックエンドは PHP / Laravel とMySQL、フロントエンドは Tailwind CSS と Vite で構築しています。ユーザー登録・ログイン、マイページ、上映スケジュールから座席を選ぶ予約フローを実装しました。',
			),
		),
		array(
			'slug'         => 'devstudio-wordpress',
			'title'        => 'DevStudio（このWebサイト）',
			'excerpt'      => 'ページビルダーを使わずに開発したWordPressカスタムテーマ。実績のCMS管理、日本語対応、自動テストまでを実装したポートフォリオサイト。',
			'content'      => ds_seed_paragraphs(
				'このWebサイト自体です。架空の制作会社「DevStudio」を題材に、WordPressのテーマ開発、CMS設計、日本語対応、テストまでを一通り実装しています。'
			),
			'date'         => '2026-12-01 10:00:00',
			'category'     => array( 'WordPress開発', 'wordpress' ),
			'technologies' => array( 'WordPress', 'PHP', 'SCSS', 'JavaScript', 'MariaDB', 'Playwright' ),
			'image'        => array( 'github/devstudio-wordpress.jpg', 'DevStudioのトップページ' ),
			'meta'         => array(
				'_ds_project_type'      => 'personal',
				'_ds_project_role'      => '個人開発（設計・デザイン実装・開発・テスト）',
				'_ds_status'            => 'in_progress',
				'_ds_period_start'      => '2026-12-01',
				'_ds_completion_date'   => '',
				'_ds_github_url'        => 'https://github.com/tanakaseidy3103/devstudio-wordpress',
				'_ds_case_problem'      => 'WordPressのテーマ開発、CMS設計、日本語対応、テスト、デプロイまでを、実務に近い形で示せるポートフォリオサイトを目的にしました。',
				'_ds_case_solution'     => "ページビルダーを使わないカスタムテーマです。実績はカスタム投稿タイプ（ds_project）とカスタムフィールドで管理し、一覧・カテゴリー・詳細ページをテンプレート階層で実装しています。\nSCSSは @use / @forward でモジュール化し、JavaScriptはバンドラを使わずESモジュールをWordPressのインポートマップで読み込みます。",
				'_ds_case_contribution' => '設計、デザインの実装、開発、テスト、ドキュメントまで一人で担当しています。',
				'_ds_case_challenges'   => "カテゴリーの絞り込みは、JavaScriptなしでも動くリンクとして実装し、JavaScriptが使える場合だけページ内で切り替えるプログレッシブエンハンスメントにしました。\n日本語の組版（行間、禁則処理、文節単位の改行）や、ブロックエディタでメタボックスの入力エラーが表示されない問題など、WordPress特有の課題にも対応しています。",
			),
		),

		// -----------------------------------------------------------------
		// Demo projects (fictional)
		// -----------------------------------------------------------------
		array(
			'slug'         => 'yamazakura-corporate-site',
			'title'        => '工務店のコーポレートサイト刷新',
			'excerpt'      => '地域の工務店を想定した、施工事例を中心に更新しやすいWordPressサイトの制作デモ。',
			'content'      => ds_seed_paragraphs( '施工事例をスタッフ自身が追加できるよう、カスタム投稿タイプと分かりやすい入力画面を用意する、という想定の制作デモです。クライアント名・内容はすべて架空です。' ),
			'date'         => '2025-10-20 10:00:00',
			'category'     => array( 'Webサイト制作', 'website' ),
			'technologies' => array( 'WordPress', 'PHP', 'SCSS' ),
			'image'        => array( 'corporate-site.jpg', '工務店サイトのイメージ図（制作デモ）' ),
			'meta'         => array(
				'_ds_project_type'    => 'demo',
				'_ds_client'          => '山桜工務店（架空）',
				'_ds_project_role'    => '設計・開発',
				'_ds_status'          => 'completed',
				'_ds_completion_date' => '2025-10-20',
				'_ds_featured'        => 1,
			),
		),
		array(
			'slug'         => 'reservation-dashboard',
			'title'        => '予約管理ダッシュボード',
			'excerpt'      => '店舗の予約状況と空き枠を一画面で確認できる管理画面の制作デモ。',
			'content'      => ds_seed_paragraphs( '電話とメールで受けていた予約を一元管理する、という想定の管理画面です。クライアント・数値はすべて架空です。' ),
			'date'         => '2025-07-15 10:00:00',
			'category'     => array( '業務システム', 'business-system' ),
			'technologies' => array( 'PHP', 'MySQL', 'JavaScript' ),
			'image'        => array( 'reservation-dashboard.jpg', '予約管理画面のイメージ図（制作デモ）' ),
			'meta'         => array(
				'_ds_project_type'    => 'demo',
				'_ds_client'          => 'サロン運営会社（架空）',
				'_ds_project_role'    => 'UI設計・フロントエンド開発',
				'_ds_status'          => 'completed',
				'_ds_completion_date' => '2025-07-15',
			),
		),
		array(
			'slug'         => 'online-learning-site',
			'title'        => 'オンライン講座サイト',
			'excerpt'      => '講座と受講状況を管理できるWordPressベースの学習サイトの制作デモ。',
			'content'      => ds_seed_paragraphs( '講座ごとの進捗を表示し、講師が管理画面から講座を追加できる、という想定の制作デモです。内容はすべて架空です。' ),
			'date'         => '2025-03-10 10:00:00',
			'category'     => array( 'WordPress開発', 'wordpress' ),
			'technologies' => array( 'WordPress', 'PHP', 'REST API' ),
			'image'        => array( 'learning-platform.jpg', 'オンライン講座サイトのイメージ図（制作デモ）' ),
			'meta'         => array(
				'_ds_project_type'    => 'demo',
				'_ds_client'          => '教育事業者（架空）',
				'_ds_project_role'    => 'WordPress開発',
				'_ds_status'          => 'completed',
				'_ds_completion_date' => '2025-03-10',
			),
		),
		array(
			'slug'         => 'internal-faq-assistant',
			'title'        => '社内FAQアシスタント',
			'excerpt'      => '社内規程やFAQを検索して回答するチャット型アシスタントの制作デモ。',
			'content'      => ds_seed_paragraphs( '回答に参照元の文書を必ず添える、という想定のチャット型アシスタントです。クライアント・内容はすべて架空です。' ),
			'date'         => '2025-12-01 10:00:00',
			'category'     => array( 'AI・機械学習', 'ai' ),
			'technologies' => array( 'Python', 'JavaScript' ),
			'image'        => array( 'faq-assistant.jpg', '社内FAQアシスタントのイメージ図（制作デモ）' ),
			'meta'         => array(
				'_ds_project_type'    => 'demo',
				'_ds_client'          => '製造業の企業（架空）',
				'_ds_project_role'    => 'プロトタイプ開発',
				'_ds_status'          => 'concept',
				'_ds_completion_date' => '',
			),
		),
		array(
			'slug'         => 'restaurant-multi-store-site',
			'title'        => '飲食店チェーンの店舗サイト',
			'excerpt'      => '店舗ごとの情報をまとめて更新できる、スマートフォン中心の店舗サイトの制作デモ。',
			'content'      => ds_seed_paragraphs( '店舗情報を一か所で管理し、各店舗ページに反映する、という想定の制作デモです。クライアント・内容はすべて架空です。' ),
			'date'         => '2024-11-30 10:00:00',
			'category'     => array( 'Webサイト制作', 'website' ),
			'technologies' => array( 'WordPress', 'PHP', 'SCSS' ),
			'image'        => array( 'restaurant-sites.jpg', '店舗サイトのイメージ図（制作デモ）' ),
			'meta'         => array(
				'_ds_project_type'    => 'demo',
				'_ds_client'          => '飲食店チェーン（架空）',
				'_ds_project_role'    => '設計・開発',
				'_ds_status'          => 'completed',
				'_ds_completion_date' => '2024-11-30',
			),
		),
		array(
			'slug'         => 'recruitment-site-renewal',
			'title'        => '採用サイトのリニューアル',
			'excerpt'      => '職種ごとの募集要項を見つけやすく整理した採用サイトの制作デモ。',
			'content'      => ds_seed_paragraphs( '職種ごとの情報を整理し、応募までの導線を短くする、という想定の制作デモです。クライアント・内容はすべて架空です。' ),
			'date'         => '2024-08-20 10:00:00',
			'category'     => array( 'Webサイト制作', 'website' ),
			'technologies' => array( 'WordPress', 'JavaScript', 'SCSS' ),
			'image'        => array( 'recruitment-site.jpg', '採用サイトのイメージ図（制作デモ）' ),
			'meta'         => array(
				'_ds_project_type'    => 'demo',
				'_ds_client'          => 'IT企業（架空）',
				'_ds_project_role'    => 'UIデザイン・開発',
				'_ds_status'          => 'completed',
				'_ds_completion_date' => '2024-08-20',
			),
		),
	);
}
