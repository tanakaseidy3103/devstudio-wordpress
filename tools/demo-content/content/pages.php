<?php
/**
 * Japanese introduction text for the existing pages.
 *
 * Pages are updated in place by slug and are NOT tagged with _ds_seed:
 * `seed.php --remove` must never delete site pages.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Page fields keyed by slug.
 *
 * @return array[]
 */
function ds_seed_page_data() {
	return array(
		'portfolio' => array(
			'post_excerpt' => '実在する個人開発のプロジェクトと、制作会社の実績紹介を想定した架空の制作デモを、分けて掲載しています。',
		),
		'about'     => array(
			'post_excerpt' => 'DevStudioは、Webサイト・WordPress・業務ツールの設計と開発を行うデジタルスタジオです。',
			'post_content' => ds_seed_paragraphs(
				'DevStudioは、Webサイト、WordPressプラットフォーム、業務ツールを、企画とデザインから開発・テスト・運用まで一貫して手がけるデジタルスタジオです。',
				'このサイトはポートフォリオとして制作したもので、制作会社としての設定と「制作デモ」の案件は架空です。「個人開発・実績」に掲載しているプロジェクトは、GitHubで公開している実在のものです。'
			),
		),
		'services'  => array(
			'post_excerpt' => 'Web開発、UI/UXデザイン、AIソリューション、DX推進。目的の整理から公開後の改善まで支援します。',
			'post_content' => '',
		),
		'blog'      => array(
			'post_excerpt' => 'このサイトの開発で得た、WordPress・フロントエンド・テストに関する技術ノートです。',
		),
		'contact'   => array(
			'post_excerpt' => 'プロジェクトのご相談やご質問は、以下のフォームからお送りください。',
		),
	);
}
