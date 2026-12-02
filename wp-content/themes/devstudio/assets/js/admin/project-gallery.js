/**
 * Project edit screen: screenshot gallery picker.
 *
 * Uses the native WordPress media frame (wp.media). The selected
 * attachment IDs are stored as a comma-separated list in a hidden
 * input; the server validates every ID again on save.
 */
(function ($, wp, i18n) {
	'use strict';

	$(function () {
		$('[data-devstudio-gallery]').each(function () {
			const $root = $(this);
			const $input = $root.find('[data-gallery-input]');
			const $list = $root.find('[data-gallery-list]');
			const $clear = $root.find('[data-gallery-clear]');
			let frame = null;

			const ids = () => $input.val().split(',').map(Number).filter(Boolean);

			const render = (attachments) => {
				$list.empty();
				attachments.forEach((attachment) => {
					const size = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail : attachment;
					$('<li>').append($('<img>', { src: size.url, alt: attachment.alt || '' })).appendTo($list);
				});
				$input.val(attachments.map((attachment) => attachment.id).join(','));
				$clear.prop('hidden', attachments.length === 0);
			};

			$root.on('click', '[data-gallery-select]', function (event) {
				event.preventDefault();

				if (!frame) {
					frame = wp.media({
						title: i18n.title,
						button: { text: i18n.button },
						library: { type: 'image' },
						multiple: 'add',
					});

					// Pre-select the current screenshots every time the frame opens.
					frame.on('open', function () {
						const selection = frame.state().get('selection');
						selection.reset(ids().map((id) => {
							const attachment = wp.media.attachment(id);
							attachment.fetch();
							return attachment;
						}));
					});

					frame.on('select', function () {
						render(frame.state().get('selection').toJSON());
					});
				}

				frame.open();
			});

			$clear.on('click', function (event) {
				event.preventDefault();
				render([]);
			});
		});
	});
})(jQuery, window.wp, window.devstudioGallery);
