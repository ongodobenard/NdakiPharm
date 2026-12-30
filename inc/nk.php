<?php
/* Contact details: change them here only */
function nk_info( $k ) {
    $d = array( 'phone' => '+254 713 864 580', 'phone2' => '+254 713 864 580', 'wa' => '254713864580',
        'email' => 'info@devnovatech.co.ke', 'addr' => 'High Point Plaza, Nairobi', 'hours' => 'Mon-Fri 8am-6pm, Sat 8:30am-1pm' );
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
