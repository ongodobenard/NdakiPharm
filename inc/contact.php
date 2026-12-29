<?php
add_action( 'init', function () {
    remove_action( 'wp_ajax_travotech_contact', 'travotech_contact' );
    remove_action( 'wp_ajax_nopriv_travotech_contact', 'travotech_contact' );
} );
/* Messages go to the WordPress admin email (Settings > General) */
function nk_contact_send() {
    $done = function ( $r ) { wp_safe_redirect( add_query_arg( 'sent', $r, home_url( '/contact/' ) ) . '#contact-form' ); exit; };
    if ( ! isset( $_POST['nk_nonce'] ) || ! wp_verify_nonce( $_POST['nk_nonce'], 'nk_contact' ) || ! empty( $_POST['website'] ) ) $done( 'error' );
    $name = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
    $phone = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
    $email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
    $msg = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
    if ( ! $name || ! $phone || ! $msg ) $done( 'error' );
    $sent = wp_mail( get_option( 'admin_email' ), 'Website message from ' . $name, "Name: $name\nPhone: $phone\nEmail: $email\n\n$msg\n", $email ? array( 'Reply-To: ' . $email ) : array() );
    $done( $sent ? 'ok' : 'error' );
}
add_action( 'admin_post_nk_contact', 'nk_contact_send' );
add_action( 'admin_post_nopriv_nk_contact', 'nk_contact_send' );