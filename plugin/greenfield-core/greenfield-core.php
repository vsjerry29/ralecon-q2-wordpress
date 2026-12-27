<?php

//   Plugin Name: Greenfield Core
//   Version: 1.0.0
 

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'GFC_TABLE', 'greenfield_enquiries' );

function gfc_grade_options() {
    return array( 'Nursery', 'LKG', 'UKG', 'Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5', 'Grade 6', 'Grade 7', 'Grade 8', 'Grade 9', 'Grade 10', 'Grade 11', 'Grade 12' );
}

function gfc_register_school_news() {
    register_post_type( 'school_news', array(
        'labels' => array(
            'name' => 'School News', 'singular_name' => 'School News',
            'add_new_item' => 'Add News Article', 'edit_item' => 'Edit News Article',
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array( 'slug' => 'school-news' ),
        'menu_icon' => 'dashicons-megaphone',
        'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'show_in_rest' => true,
    ) );
}
add_action( 'init', 'gfc_register_school_news' );

function gfc_create_enquiries_table() {
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    $table = $wpdb->prefix . GFC_TABLE;
    $charset = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        parent_name varchar(150) NOT NULL,
        email varchar(190) NOT NULL,
        phone varchar(40) NOT NULL,
        grade varchar(80) NOT NULL,
        message text NOT NULL,
        created_at datetime NOT NULL,
        PRIMARY KEY  (id)
    ) $charset;";
    dbDelta( $sql );
}
register_activation_hook( __FILE__, 'gfc_create_enquiries_table' );

function gfc_get_enquiry_feedback() {
    $status = isset( $_GET['enquiry'] ) ? sanitize_key( wp_unslash( $_GET['enquiry'] ) ) : '';
    return array( 'status' => in_array( $status, array( 'success', 'error' ), true ) ? $status : '', 'errors' => array(), 'values' => array() );
}

function gfc_submit_enquiry() {
    if ( ! isset( $_POST['gfc_enquiry_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gfc_enquiry_nonce'] ) ), 'gfc_submit_enquiry_action' ) ) {
        wp_die( 'Security check failed.' );
    }
    $back = wp_get_referer() ? wp_get_referer() : home_url( '/contact/' );
    if ( ! empty( $_POST['gfc_website'] ) ) {
        wp_safe_redirect( add_query_arg( 'enquiry', 'success', $back ) ); exit;
    }
    $name = isset( $_POST['parent_name'] ) ? sanitize_text_field( wp_unslash( $_POST['parent_name'] ) ) : '';
    $email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    $phone = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
    $grade = isset( $_POST['grade'] ) ? sanitize_text_field( wp_unslash( $_POST['grade'] ) ) : '';
    $message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
    if ( '' === $name || ! is_email( $email ) || '' === $phone || ! in_array( $grade, gfc_grade_options(), true ) || '' === $message ) {
        wp_safe_redirect( add_query_arg( 'enquiry', 'error', $back ) ); exit;
    }
    global $wpdb;
    $wpdb->insert( $wpdb->prefix . GFC_TABLE, array(
        'parent_name' => $name, 'email' => $email, 'phone' => $phone,
        'grade' => $grade, 'message' => $message, 'created_at' => current_time( 'mysql' ),
    ), array( '%s', '%s', '%s', '%s', '%s', '%s' ) );
    wp_safe_redirect( add_query_arg( 'enquiry', $wpdb->insert_id ? 'success' : 'error', $back ) ); exit;
}
add_action( 'admin_post_gfc_submit_enquiry', 'gfc_submit_enquiry' );
add_action( 'admin_post_nopriv_gfc_submit_enquiry', 'gfc_submit_enquiry' );

function gfc_enquiries_menu() {
    add_menu_page( 'Parent Enquiries', 'Parent Enquiries', 'manage_options', 'gfc-enquiries', 'gfc_render_enquiries', 'dashicons-email-alt', 26 );
}
add_action( 'admin_menu', 'gfc_enquiries_menu' );

function gfc_render_enquiries() {
    if ( ! current_user_can( 'manage_options' ) ) { return; }
    global $wpdb;
    $rows = $wpdb->get_results( 'SELECT * FROM ' . $wpdb->prefix . GFC_TABLE . ' ORDER BY created_at DESC LIMIT 200' );
    ?>
    <div class="wrap"><h1>Parent Enquiries</h1>
    <p>Latest parent enquiries submitted through the website.</p>
    <table class="widefat striped"><thead><tr><th>Date</th><th>Parent</th><th>Email</th><th>Phone</th><th>Grade</th><th>Message</th></tr></thead><tbody>
    <?php if ( $rows ) : foreach ( $rows as $row ) : ?>
        <tr><td><?php echo esc_html( $row->created_at ); ?></td><td><?php echo esc_html( $row->parent_name ); ?></td><td><a href="mailto:<?php echo esc_attr( $row->email ); ?>"><?php echo esc_html( $row->email ); ?></a></td><td><?php echo esc_html( $row->phone ); ?></td><td><?php echo esc_html( $row->grade ); ?></td><td><?php echo esc_html( $row->message ); ?></td></tr>
    <?php endforeach; else : ?><tr><td colspan="6">No enquiries received yet.</td></tr><?php endif; ?>
    </tbody></table></div>
    <?php
}
