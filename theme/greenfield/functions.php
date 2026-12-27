<?php


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function gf_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'gf-hero', 1600, 720, true );
	add_image_size( 'gf-news-thumb', 640, 420, true );

	register_nav_menus(
		array(
			'primary' => 'Primary Menu',
			'footer'  => 'Footer Menu',
		)
	);
}
add_action( 'after_setup_theme', 'gf_theme_setup' );

function gf_enqueue_assets() {
	wp_enqueue_style(
		'gf-main-style',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		'2.0.3'
	);

	wp_enqueue_script(
		'gf-main-script',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		'2.0.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'gf_enqueue_assets' );

function gf_get_homepage_defaults() {
	return array(
		'hero_image_id'    => 0,
		'hero_heading'     => 'Welcome to Greenfield International School',
		'hero_description' => 'A supportive international school serving students from Nursery through Grade 12 with strong academics and modern campus facilities.',
		'hero_cta_label'   => 'Admissions Information',
		'hero_cta_url'     => home_url( '/admissions/' ),
	);
}

function gf_get_homepage_settings() {
	$saved = get_option( 'gf_homepage_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, gf_get_homepage_defaults() );
}

function gf_homepage_settings_menu() {
	add_menu_page(
		'Homepage Settings',
		'Homepage Settings',
		'manage_options',
		'greenfield-homepage-settings',
		'gf_render_homepage_settings',
		'dashicons-admin-home',
		24
	);
}
add_action( 'admin_menu', 'gf_homepage_settings_menu' );

function gf_admin_enqueue_media( $hook ) {
	if ( 'toplevel_page_greenfield-homepage-settings' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'gf-admin-media',
		get_template_directory_uri() . '/assets/js/admin-media.js',
		array( 'jquery' ),
		'2.0.0',
		true
	);
}
add_action( 'admin_enqueue_scripts', 'gf_admin_enqueue_media' );

function gf_register_homepage_settings() {
	register_setting(
		'gf_homepage_settings_group',
		'gf_homepage_settings',
		'gf_sanitize_homepage_settings'
	);
}
add_action( 'admin_init', 'gf_register_homepage_settings' );

function gf_sanitize_homepage_settings( $input ) {
	$defaults = gf_get_homepage_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	$clean = array(
		'hero_image_id'    => isset( $input['hero_image_id'] ) ? absint( $input['hero_image_id'] ) : 0,
		'hero_heading'     => isset( $input['hero_heading'] ) ? sanitize_text_field( $input['hero_heading'] ) : $defaults['hero_heading'],
		'hero_description' => isset( $input['hero_description'] ) ? sanitize_textarea_field( $input['hero_description'] ) : $defaults['hero_description'],
		'hero_cta_label'   => isset( $input['hero_cta_label'] ) ? sanitize_text_field( $input['hero_cta_label'] ) : $defaults['hero_cta_label'],
		'hero_cta_url'     => isset( $input['hero_cta_url'] ) ? esc_url_raw( $input['hero_cta_url'] ) : $defaults['hero_cta_url'],
	);

	if ( '' === trim( $clean['hero_heading'] ) ) {
		$clean['hero_heading'] = $defaults['hero_heading'];
	}
	if ( '' === trim( $clean['hero_cta_label'] ) ) {
		$clean['hero_cta_label'] = $defaults['hero_cta_label'];
	}
	if ( '' === trim( $clean['hero_cta_url'] ) ) {
		$clean['hero_cta_url'] = $defaults['hero_cta_url'];
	}

	return $clean;
}

function gf_render_homepage_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'You do not have permission to access this page.', 403 );
	}

	$settings  = gf_get_homepage_settings();
	$image_id  = absint( $settings['hero_image_id'] );
	$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'large' ) : get_template_directory_uri() . '/assets/images/hero-campus.jpg';
	?>
	<div class="wrap">
		<h1>Homepage Settings</h1>
		<p>Edit the hero banner image, heading, description, and button shown on the homepage.</p>

		<?php settings_errors(); ?>

		<form method="post" action="options.php" style="max-width:740px;background:#fff;border:1px solid #c3c4c7;padding:20px;margin-top:16px;">
			<?php settings_fields( 'gf_homepage_settings_group' ); ?>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="gf-hero-image-id">Hero Banner Image</label></th>
					<td>
						<input type="hidden" id="gf-hero-image-id" name="gf_homepage_settings[hero_image_id]" value="<?php echo esc_attr( (string) $image_id ); ?>">
						<img id="gf-hero-image-preview" src="<?php echo esc_url( $image_url ); ?>" alt="Hero banner preview" style="max-width:380px;height:auto;border:1px solid #dcdcde;display:block;margin-bottom:10px;">
						<button type="button" class="button" id="gf-upload-hero-image">Select Image</button>
						<button type="button" class="button-link" id="gf-remove-hero-image" style="margin-left:10px;color:#b32d2e;">Reset to Default</button>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="gf-hero-heading">Hero Heading</label></th>
					<td><input type="text" id="gf-hero-heading" name="gf_homepage_settings[hero_heading]" value="<?php echo esc_attr( $settings['hero_heading'] ); ?>" class="large-text" required></td>
				</tr>
				<tr>
					<th scope="row"><label for="gf-hero-description">Hero Description</label></th>
					<td><textarea id="gf-hero-description" name="gf_homepage_settings[hero_description]" rows="3" class="large-text"><?php echo esc_textarea( $settings['hero_description'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="gf-hero-cta-label">Button Label</label></th>
					<td><input type="text" id="gf-hero-cta-label" name="gf_homepage_settings[hero_cta_label]" value="<?php echo esc_attr( $settings['hero_cta_label'] ); ?>" class="regular-text" required></td>
				</tr>
				<tr>
					<th scope="row"><label for="gf-hero-cta-url">Button URL</label></th>
					<td><input type="url" id="gf-hero-cta-url" name="gf_homepage_settings[hero_cta_url]" value="<?php echo esc_url( $settings['hero_cta_url'] ); ?>" class="large-text" required></td>
				</tr>
			</table>

			<?php submit_button( 'Save Settings' ); ?>
		</form>
	</div>
	<?php
}

function gf_fallback_menu( $args = array() ) {
	$menu_class = 'nav-list';
	if ( is_array( $args ) && isset( $args['theme_location'] ) && 'footer' === $args['theme_location'] ) {
		$menu_class = 'footer-links';
	}
	$items = array(
		'Home'       => home_url( '/' ),
		'About'      => home_url( '/about/' ),
		'Admissions' => home_url( '/admissions/' ),
		'Contact'    => home_url( '/contact/' ),
	);
	echo '<ul class="' . esc_attr( $menu_class ) . '">';
	foreach ( $items as $label => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}
