<?php
/**
 * Plugin Name: Greenfield Core
 * Description: Registers the School News custom post type and manages parent enquiry submissions for Greenfield International School.
 * Version: 1.1.0
 * Author: Greenfield International School
 * Text Domain: greenfield-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GFC_TABLE', 'greenfield_enquiries' );

function gfc_grade_options() {
	return array(
		'Nursery',
		'LKG',
		'UKG',
		'Grade 1',
		'Grade 2',
		'Grade 3',
		'Grade 4',
		'Grade 5',
		'Grade 6',
		'Grade 7',
		'Grade 8',
		'Grade 9',
		'Grade 10',
		'Grade 11',
		'Grade 12',
	);
}

function gfc_register_school_news() {
	register_post_type(
		'school_news',
		array(
			'labels'       => array(
				'name'          => 'School News',
				'singular_name' => 'School News',
				'add_new_item'  => 'Add News Article',
				'edit_item'     => 'Edit News Article',
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array( 'slug' => 'school-news' ),
			'menu_icon'    => 'dashicons-megaphone',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'gfc_register_school_news' );

function gfc_create_enquiries_table() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table   = $wpdb->prefix . GFC_TABLE;
	$charset = $wpdb->get_charset_collate();
	$sql     = "CREATE TABLE {$table} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		parent_name varchar(150) NOT NULL,
		email varchar(190) NOT NULL,
		phone varchar(40) NOT NULL,
		grade varchar(80) NOT NULL,
		message text NOT NULL,
		created_at datetime NOT NULL,
		PRIMARY KEY  (id)
	) {$charset};";
	dbDelta( $sql );
}

function gfc_activate() {
	gfc_create_enquiries_table();
	gfc_register_school_news();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'gfc_activate' );

function gfc_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'gfc_deactivate' );

function gfc_get_enquiry_feedback() {
	$status = isset( $_GET['enquiry'] ) ? sanitize_key( wp_unslash( $_GET['enquiry'] ) ) : '';
	$token  = isset( $_GET['enquiry_token'] ) ? sanitize_text_field( wp_unslash( $_GET['enquiry_token'] ) ) : '';

	$feedback = array(
		'status' => in_array( $status, array( 'success', 'error' ), true ) ? $status : '',
		'errors' => array(),
		'values' => array(),
	);

	if ( 'error' === $feedback['status'] && '' !== $token ) {
		$data = get_transient( 'gfc_enq_' . $token );
		if ( is_array( $data ) ) {
			$feedback['errors'] = isset( $data['errors'] ) ? $data['errors'] : array();
			$feedback['values'] = isset( $data['values'] ) ? $data['values'] : array();
			delete_transient( 'gfc_enq_' . $token );
		}
	}

	return $feedback;
}

function gfc_redirect_with_feedback( $back, $status, $errors = array(), $values = array() ) {
	$back = remove_query_arg( array( 'enquiry', 'enquiry_token' ), $back );
	$args = array( 'enquiry' => $status );

	if ( 'error' === $status && ( ! empty( $errors ) || ! empty( $values ) ) ) {
		$token = wp_generate_password( 12, false );
		set_transient(
			'gfc_enq_' . $token,
			array(
				'errors' => $errors,
				'values' => $values,
			),
			180
		);
		$args['enquiry_token'] = $token;
	}

	wp_safe_redirect( add_query_arg( $args, $back ) . '#enquiry-form' );
	exit;
}

function gfc_submit_enquiry() {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] ) {
		wp_safe_redirect( home_url( '/contact/' ) );
		exit;
	}

	$back = wp_get_referer() ? wp_get_referer() : home_url( '/contact/' );

	if ( ! isset( $_POST['gfc_enquiry_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gfc_enquiry_nonce'] ) ), 'gfc_submit_enquiry_action' ) ) {
		gfc_redirect_with_feedback(
			$back,
			'error',
			array( 'general' => 'Security check failed. Please refresh the page and try again.' )
		);
	}

	if ( ! empty( $_POST['gfc_website'] ) ) {
		gfc_redirect_with_feedback( $back, 'success' );
	}

	$name    = isset( $_POST['parent_name'] ) ? sanitize_text_field( wp_unslash( $_POST['parent_name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$grade   = isset( $_POST['grade'] ) ? sanitize_text_field( wp_unslash( $_POST['grade'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	$values = array(
		'parent_name' => $name,
		'email'       => $email,
		'phone'       => $phone,
		'grade'       => $grade,
		'message'     => $message,
	);
	$errors = array();

	if ( '' === trim( $name ) ) {
		$errors['parent_name'] = 'Please enter the parent or guardian name.';
	} elseif ( mb_strlen( $name ) > 150 ) {
		$errors['parent_name'] = 'Parent name must be 150 characters or fewer.';
	}

	if ( '' === trim( $email ) ) {
		$errors['email'] = 'Please enter an email address.';
	} elseif ( ! is_email( $email ) || mb_strlen( $email ) > 190 ) {
		$errors['email'] = 'Please enter a valid email address.';
	}

	$phone_digits = preg_replace( '/\D+/', '', $phone );
	if ( '' === trim( $phone ) ) {
		$errors['phone'] = 'Please enter a phone number.';
	} elseif ( strlen( $phone_digits ) < 7 || strlen( $phone_digits ) > 15 || mb_strlen( $phone ) > 40 || ! preg_match( '/^[0-9\+\-\(\)\s]+$/', $phone ) ) {
		$errors['phone'] = 'Please enter a valid phone number (7–15 digits).';
	}

	if ( '' === trim( $grade ) ) {
		$errors['grade'] = 'Please select the grade applying for.';
	} elseif ( ! in_array( $grade, gfc_grade_options(), true ) ) {
		$errors['grade'] = 'Please select a valid grade from the list.';
	}

	$msg_len = mb_strlen( trim( $message ) );
	if ( 0 === $msg_len ) {
		$errors['message'] = 'Please enter your enquiry message.';
	} elseif ( $msg_len < 10 ) {
		$errors['message'] = 'Message must be at least 10 characters.';
	} elseif ( $msg_len > 2000 ) {
		$errors['message'] = 'Message must be 2000 characters or fewer.';
	}

	if ( ! empty( $errors ) ) {
		gfc_redirect_with_feedback( $back, 'error', $errors, $values );
	}

	global $wpdb;
	$inserted = $wpdb->insert(
		$wpdb->prefix . GFC_TABLE,
		array(
			'parent_name' => $name,
			'email'       => $email,
			'phone'       => $phone,
			'grade'       => $grade,
			'message'     => $message,
			'created_at'  => current_time( 'mysql' ),
		),
		array( '%s', '%s', '%s', '%s', '%s', '%s' )
	);

	if ( false === $inserted || ! $wpdb->insert_id ) {
		gfc_redirect_with_feedback(
			$back,
			'error',
			array( 'general' => 'We could not save your enquiry right now. Please try again later.' ),
			$values
		);
	}

	gfc_redirect_with_feedback( $back, 'success' );
}
add_action( 'admin_post_gfc_submit_enquiry', 'gfc_submit_enquiry' );
add_action( 'admin_post_nopriv_gfc_submit_enquiry', 'gfc_submit_enquiry' );

function gfc_enquiries_menu() {
	add_menu_page(
		'Parent Enquiries',
		'Parent Enquiries',
		'edit_pages',
		'gfc-enquiries',
		'gfc_render_enquiries',
		'dashicons-email-alt',
		26
	);
}
add_action( 'admin_menu', 'gfc_enquiries_menu' );

function gfc_render_enquiries() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_die( 'You do not have permission to view this page.', 403 );
	}
	global $wpdb;
	$table = $wpdb->prefix . GFC_TABLE;
	$rows  = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY created_at DESC LIMIT 200" );
	?>
	<div class="wrap">
		<h1>Parent Enquiries</h1>
		<p>Latest parent enquiries submitted through the website.</p>
		<table class="widefat striped">
			<thead>
				<tr>
					<th>Date</th>
					<th>Parent</th>
					<th>Email</th>
					<th>Phone</th>
					<th>Grade</th>
					<th>Message</th>
				</tr>
			</thead>
			<tbody>
			<?php if ( $rows ) : ?>
				<?php foreach ( $rows as $row ) : ?>
					<tr>
						<td><?php echo esc_html( $row->created_at ); ?></td>
						<td><?php echo esc_html( $row->parent_name ); ?></td>
						<td><a href="mailto:<?php echo esc_attr( $row->email ); ?>"><?php echo esc_html( $row->email ); ?></a></td>
						<td><?php echo esc_html( $row->phone ); ?></td>
						<td><?php echo esc_html( $row->grade ); ?></td>
						<td><?php echo esc_html( $row->message ); ?></td>
					</tr>
				<?php endforeach; ?>
			<?php else : ?>
				<tr><td colspan="6">No enquiries received yet.</td></tr>
			<?php endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}
