<?php
/**
 * Japanese Contact Form 7 template for the "DevStudio Contact" form.
 *
 * Field names are unchanged from the first (English) version so stored
 * submissions (Flamingo) stay consistent. "ds-website" is the honeypot
 * checked in the theme (inc/contact-form.php): real visitors never see it.
 *
 * @package DevStudio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Form template, mail subject/body and the validation messages.
 *
 * @return array
 */
function ds_seed_contact_form_data() {
	$form = <<<'FORM'
<div class="contact-form">
	<div class="contact-form__row">
		<p class="contact-form__field"><label for="cf-name">お名前 <span class="contact-form__required">必須</span></label>
		[text* your-name id:cf-name autocomplete:name maxlength:100 placeholder "山田 太郎"]</p>
		<p class="contact-form__field"><label for="cf-email">メールアドレス <span class="contact-form__required">必須</span></label>
		[email* your-email id:cf-email autocomplete:email maxlength:150 placeholder "you@example.com"]</p>
	</div>
	<p class="contact-form__field"><label for="cf-company">会社名・団体名 <span class="contact-form__optional">任意</span></label>
	[text your-company id:cf-company autocomplete:organization maxlength:120]</p>
	<div class="contact-form__row">
		<p class="contact-form__field"><label for="cf-service">ご相談の種類 <span class="contact-form__required">必須</span></label>
		[select* your-service id:cf-service first_as_label "選択してください" "Webサイト制作" "WordPress開発" "Webアプリケーション開発" "AI・業務効率化" "採用・お仕事のご相談" "その他"]</p>
		<p class="contact-form__field"><label for="cf-budget">ご予算 <span class="contact-form__optional">任意</span></label>
		[select your-budget id:cf-budget first_as_label "選択してください" "未定" "50万円未満" "50万〜100万円" "100万〜300万円" "300万円以上"]</p>
	</div>
	<p class="contact-form__field"><label for="cf-message">お問い合わせ内容 <span class="contact-form__required">必須</span></label>
	[textarea* your-message id:cf-message minlength:20 maxlength:3000 placeholder "目的、時期、現在の課題などをご記入ください（20文字以上）"]</p>
	<p class="contact-form__honeypot" aria-hidden="true"><label for="cf-website">このフィールドは空欄のままにしてください</label>
	[text ds-website id:cf-website autocomplete:off tabindex:-1]</p>
	<div class="contact-form__consent">[acceptance privacy-consent] 入力内容を、このお問い合わせへの返信のためにのみ利用することに同意します。 [/acceptance]</div>
	<p class="contact-form__submit">[submit class:button class:button--primary class:button--large "送信する"]</p>
</div>
FORM;

	$body = <<<'BODY'
お名前: [your-name]
メールアドレス: [your-email]
会社名・団体名: [your-company]
ご相談の種類: [your-service]
ご予算: [your-budget]

お問い合わせ内容:
[your-message]

--
このメールは [_site_title]（[_site_url]）のお問い合わせフォームから送信されました。
BODY;

	return array(
		'form'         => $form,
		'mail_subject' => '[_site_title] お問い合わせ: [your-service]',
		'mail_body'    => $body,
	);
}
