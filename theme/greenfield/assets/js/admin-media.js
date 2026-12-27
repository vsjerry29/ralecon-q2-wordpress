/**
 * WordPress Media Library picker for Homepage Settings.
 */
jQuery(function ($) {
	var frame;
	var $input = $('#gf-hero-image-id');
	var $preview = $('#gf-hero-image-preview');
	var defaultSrc = $preview.attr('src');

	$('#gf-upload-hero-image').on('click', function (e) {
		e.preventDefault();

		if (frame) {
			frame.open();
			return;
		}

		frame = wp.media({
			title: 'Select Hero Banner Image',
			button: { text: 'Use this image' },
			multiple: false,
			library: { type: 'image' }
		});

		frame.on('select', function () {
			var attachment = frame.state().get('selection').first().toJSON();
			$input.val(attachment.id);
			$preview.attr('src', attachment.sizes && attachment.sizes.large ? attachment.sizes.large.url : attachment.url);
		});

		frame.open();
	});

	$('#gf-remove-hero-image').on('click', function (e) {
		e.preventDefault();
		$input.val('0');
		$preview.attr('src', defaultSrc);
	});
});
