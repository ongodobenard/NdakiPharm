<?php
/* Prescriptions go to the WordPress admin email (Settings > General) */
add_action( 'init', function () {
    remove_action( 'wp_ajax_travotech_submit_prescription', 'travotech_submit_prescription' );
    remove_action( 'wp_ajax_nopriv_travotech_submit_prescription', 'travotech_submit_prescription' );
} );
/* Until a mailbox password is set, use the server's own mail instead of the old mailbox */
add_action( 'phpmailer_init', function ( $m ) {
    if ( defined( 'NK_SMTP_PASSWORD' ) ) return;
    $m->isMail();
    $m->setFrom( 'wordpress@' . preg_replace( '/^www\./', '', wp_parse_url( home_url(), PHP_URL_HOST ) ), 'Ndaki Pharmacy' );
}, PHP_INT_MAX );

function nk_rx_send() {
    $back = home_url( '/submit-prescription/' );
    $done = function ( $r ) use ( $back ) { wp_safe_redirect( add_query_arg( 'rx', $r, $back ) . '#rx-form' ); exit; };
    if ( ! isset( $_POST['nk_nonce'] ) || ! wp_verify_nonce( $_POST['nk_nonce'], 'nk_rx' ) || ! empty( $_POST['website'] ) ) $done( 'error' );
    $f = array();
    foreach ( array( 'name', 'phone', 'location', 'notes' ) as $k ) $f[ $k ] = sanitize_textarea_field( wp_unslash( $_POST[ $k ] ?? '' ) );
    $email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
    if ( ! is_email( $email ) ) $done( 'error' );
    $file = $_FILES['rx_file'] ?? null;
    if ( ! $f['name'] || ! $f['phone'] || empty( $_POST['consent'] ) || ! $file || UPLOAD_ERR_OK !== $file['error'] || $file['size'] > 5 * MB_IN_BYTES ) $done( 'error' );
    $type = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], array( 'jpg|jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'pdf' => 'application/pdf' ) );
    if ( ! $type['ext'] ) $done( 'error' );
    $path = get_temp_dir() . 'prescription-' . wp_generate_password( 12, false ) . '.' . $type['ext'];
    if ( ! move_uploaded_file( $file['tmp_name'], $path ) ) $done( 'error' );
    $body = "Name: {$f['name']}\nPhone: {$f['phone']}\nEmail: {$email}\nDelivery location: {$f['location']}\nNotes: {$f['notes']}\n";
    $sent = wp_mail( get_option( 'admin_email' ), 'New prescription from the website', $body, array( 'Reply-To: ' . $email ), array( $path ) );
    wp_delete_file( $path );
    $done( $sent ? 'ok' : 'error' );
}
add_action( 'admin_post_nk_rx', 'nk_rx_send' );
add_action( 'admin_post_nopriv_nk_rx', 'nk_rx_send' );