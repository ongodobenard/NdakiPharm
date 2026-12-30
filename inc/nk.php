<?php
/* Contact details: change them here only */
function nk_info( $k ) {
    $d = array( 'phone' => '+254 713 864 580', 'phone2' => '+254 713 864 580', 'wa' => '254713864580',
        'email' => 'sales@ndakipharmaceuticals.co.ke', 'addr' => 'High Point Plaza, Nairobi', 'hours' => 'Mon-Fri 8am-6pm, Sat 8:30am-1pm' );
    return $d[ $k ];
}
function nk_img( $f ) { return esc_url( get_template_directory_uri() . '/' . ( 'skincare_hero.webp' === $f ? '' : 'assets/js/images/' ) . $f ); }
function nk_url( $slug ) { return esc_url( home_url( '/' . $slug . '/' ) ); }
function nk_shop() { return esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); }
function nk_cart() {
    $n = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
    return '<b class="nk-count">' . (int) $n . '</b>';
}
function nk_links() {
    return array( 'Home' => array( esc_url( home_url( '/' ) ), 'house' ), 'Shop' => array( nk_shop(), 'bag-shopping' ),
        'About Us' => array( nk_url( 'about-us' ), 'circle-info' ), 'Submit Prescription' => array( nk_url( 'submit-prescription' ), 'file-arrow-up' ),
        'Contact' => array( nk_url( 'contact' ), 'phone' ) );
}
add_filter( 'woocommerce_add_to_cart_fragments', function ( $f ) { $f['b.nk-count'] = nk_cart(); return $f; } );
add_action( 'wp_enqueue_scripts', function () {
    $u = get_template_directory_uri();
    wp_enqueue_style( 'nk', $u . '/assets/css/nk.css', array(), filemtime( get_template_directory() . '/assets/css/nk.css' ) );
    wp_enqueue_script( 'nk', $u . '/assets/js/nk.js', array(), filemtime( get_template_directory() . '/assets/js/nk.js' ), true );
    if ( function_exists( 'WC' ) ) { wp_enqueue_script( 'wc-add-to-cart' ); wp_enqueue_script( 'wc-cart-fragments' ); }
}, 30 );

add_action( 'wp_enqueue_scripts', function () {
    if ( ! class_exists( 'WC_AJAX' ) ) return;
    wp_localize_script( 'nk', 'NK', array(
        'add' => WC_AJAX::get_endpoint( 'add_to_cart' ),
        'cart' => wc_get_cart_url(),
        'checkout' => wc_get_checkout_url(),
    ) );
}, 31 );

function nk_per_page() { return wp_is_mobile() ? 6 : 12; }
add_filter( 'loop_shop_per_page', 'nk_per_page', PHP_INT_MAX );
add_action( 'pre_get_posts', function ( $q ) {
    if ( is_admin() || ! $q->is_main_query() ) return;
    if ( $q->is_post_type_archive( 'product' ) || $q->is_tax( get_object_taxonomies( 'product' ) ) ) $q->set( 'posts_per_page', nk_per_page() );
}, PHP_INT_MAX );

require_once __DIR__ . '/rx.php';

require_once __DIR__ . '/contact.php';

function nk_total() {
    $sum = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_subtotal() : '';
    return '<span class="nk-total">' . wp_kses_post( $sum ) . '</span>';
}
add_filter( 'woocommerce_add_to_cart_fragments', function ( $f ) { $f['span.nk-total'] = nk_total(); return $f; } );

/* Orders and messages must never go to the previous business */
add_filter( 'wp_mail', function ( $a ) {
    $mine = get_option( 'admin_email' );
    $old = '/[A-Za-z0-9._+-]+@travotechagencies\.co\.ke/i';
    $a['to'] = preg_replace( $old, $mine, $a['to'] );
    $a['headers'] = preg_replace( $old, $mine, $a['headers'] );
    $a['message'] = preg_replace( $old, $mine, $a['message'] );
    return $a;
}, PHP_INT_MAX );

/* Meta description for product pages when no SEO plugin is active */
add_action( 'wp_head', function () {
    if ( ! function_exists( 'is_product' ) || ! is_product() || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) return;
    $post = get_queried_object();
    $text = $post->post_excerpt ? $post->post_excerpt : $post->post_content;
    $text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( $text ) ) ) );
    if ( ! $text ) $text = $post->post_title . ' available from Ndaki Pharmacy in Nairobi.';
    echo '<meta name="description" content="' . esc_attr( wp_html_excerpt( $text, 155, '...' ) ) . '">' . "\n";
}, 2 );

/* No "Cart updated" bar */
add_filter( 'woocommerce_add_success', function ( $m ) { return false !== stripos( $m, 'cart updated' ) ? '' : $m; } );

/* Newsletter sign-ups are emailed to the admin address */
function nk_subscribe() {
    $back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
    $email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
    if ( is_email( $email ) && isset( $_POST['nk_sub_nonce'] ) && wp_verify_nonce( $_POST['nk_sub_nonce'], 'nk_sub' )
        && wp_mail( get_option( 'admin_email' ), 'New newsletter sign-up', $email ) ) $back = add_query_arg( 'subscribed', '1', $back );
    wp_safe_redirect( $back . '#nk-sub' );
    exit;
}
add_action( 'admin_post_nk_sub', 'nk_subscribe' );
add_action( 'admin_post_nopriv_nk_sub', 'nk_subscribe' );

function nk_favicon() {
    $u = nk_img( 'ndaki_logo.webp' );
    echo '<link rel="icon" type="image/webp" href="' . $u . '"><link rel="apple-touch-icon" href="' . $u . '">' . "\n";
}
remove_action( 'wp_head', 'wp_site_icon', 99 );
add_action( 'wp_head', 'nk_favicon', 100 );
add_action( 'admin_head', 'nk_favicon' );
add_action( 'login_head', 'nk_favicon' );
