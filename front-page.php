<?php
add_filter( 'pre_get_document_title', function () { return 'Ndaki Pharmacy | Online Pharmacy in Nairobi, Kenya'; }, 99 );
add_action( 'wp_head', function () {
    if ( defined( 'WPSEO_VERSION' ) ) return;
    echo '<meta name="description" content="Order medicines, vitamins and skincare from Ndaki Pharmacy in Nairobi. Upload your prescription and get delivery.">';
} );
get_header();
function nk_products( $args ) {
    if ( ! function_exists( 'wc_get_product' ) ) return;
    $q = new WP_Query( $args + array( 'post_type' => 'product', 'post_status' => 'publish', 'fields' => 'ids' ) );
    if ( ! $q->posts ) { echo '<p>Products are coming soon.</p>'; return; }
    foreach ( $q->posts as $id ) {
        $p = wc_get_product( $id );
        $ajax = $p->is_type( 'simple' ) && $p->is_purchasable() && $p->is_in_stock();
        echo '<article class="nk-card"><a href="' . esc_url( $p->get_permalink() ) . '">' . $p->get_image( 'woocommerce_thumbnail' ) . '<h3>' . esc_html( $p->get_name() ) . '</h3></a><div class="nk-price">' . $p->get_price_html() . '</div>';
        echo '<a class="nk-btn ' . ( $ajax ? 'add_to_cart_button ajax_add_to_cart' : '' ) . '" data-product_id="' . (int) $id . '" data-quantity="1" rel="nofollow" href="' . esc_url( $p->add_to_cart_url() ) . '">' . esc_html( $p->add_to_cart_text() ) . '</a></article>';
    }
}
function nk_tiles( $rows ) {
    foreach ( $rows as $r ) echo '<div class="nk-tile"><i class="fa-solid fa-' . $r[0] . '"></i><h3>' . $r[1] . '</h3><p>' . $r[2] . '</p></div>';
}
$slides = array(
    array( 'homehero_bg.webp', 'Care Beyond Medicine', 'Genuine medicines and friendly professional advice for you and your family. Order online or send us your prescription, and we will help you get what you need.', 'Pharmacy shelves with medicines' ),
    array( 'jamieson_hero.webp', 'Vitamins and supplements', 'Explore vitamins, minerals and supplements for children and adults. Ask our team which option suits your daily routine before you buy.', 'Jamieson supplements' ),
    array( 'skincare_hero.webp', 'Skincare you can trust', 'Discover cleansers, creams and lotions from brands you know. Whether your skin is dry, oily or sensitive, we can help you choose with confidence.', 'Facial cleansers for skincare' ),
);
?>
<main class="nk" id="main">
<section class="nk-banner">
  <div class="nk-slider" aria-roledescription="carousel">
    <?php foreach ( $slides as $i => $s ) : $tag = 0 === $i ? 'h1' : 'h2'; ?>
    <div class="nk-slide<?php echo 0 === $i ? ' on' : ''; ?>">
      <img src="<?php echo nk_img( $s[0] ); ?>" alt="<?php echo esc_attr( $s[3] ); ?>">
      <div class="nk-copy"><<?php echo $tag; ?>><?php echo $s[1]; ?></<?php echo $tag; ?>><p><?php echo $s[2]; ?></p><a class="nk-btn" href="<?php echo nk_shop(); ?>">Shop now</a></div>
    </div>
    <?php endforeach; ?>
    <div class="nk-dots"><?php foreach ( $slides as $i => $s ) echo '<button type="button" aria-label="Slide ' . ( $i + 1 ) . '"></button>'; ?></div>
  </div>
  <div class="nk-side">
    <div class="nk-promo" style="background-image:url('<?php echo nk_img( 'right_hero1.webp' ); ?>')"><div><h2>Trusted healthcare</h2><p>Safe, effective and reliable products.</p></div></div>
    <div class="nk-promo" style="background-image:url('<?php echo nk_img( 'right2_hero.webp' ); ?>')"><div><h2>Fast delivery</h2><p>Get your medicines delivered with ease.</p></div></div>
  </div>
</section>
<section><h2>Our services</h2><p class="nk-sub">Healthcare for you and your family.</p><div class="nk-grid">
<?php nk_tiles( array( array( 'pills', 'Pharmacy services', 'A wide range of quality medicines.' ), array( 'user-doctor', 'Health consultation', 'Advice from qualified professionals.' ), array( 'house-medical', 'Home delivery', 'Medicines delivered safely.' ), array( 'headset', 'Customer support', 'We are here to help you.' ) ) ); ?>
</div></section>
<section><h2 class="nk-left">Featured products</h2><div class="nk-grid"><?php
$f = function_exists( 'wc_get_featured_product_ids' ) ? wc_get_featured_product_ids() : array();
nk_products( array( 'posts_per_page' => 8 ) + ( $f ? array( 'post__in' => $f ) : array() ) ); ?></div></section>
<section><h2 class="nk-left">Trending products</h2><div class="nk-grid"><?php nk_products( array( 'posts_per_page' => 4, 'meta_key' => 'total_sales', 'orderby' => 'meta_value_num' ) ); ?></div></section>
<section class="nk-about"><figure class="nk-care"><img src="<?php echo nk_img( 'pharmacare_healthcare_banner.webp' ); ?>" alt="Pharmacist at Ndaki Pharmacy" loading="lazy"><figcaption>Care Beyond Medicine</figcaption></figure>
  <div><h2>About Ndaki Pharmacy</h2>
    <p>Ndaki Pharmacy is a pharmacy in Nairobi, Kenya, providing genuine medicines, vitamins, supplements and skincare products for individuals and families.</p>
    <p>Shop our online pharmacy from your phone or computer, send us your prescription and ask our team how to use your medicines safely. We offer delivery so that getting what you need is simple.</p>
    <p>Our promise is Care Beyond Medicine: friendly advice, clear answers and service that puts your health first.</p><a class="nk-btn" href="<?php echo nk_url( 'about-us' ); ?>">Learn more</a></div></section>
<section><h2>Why choose us</h2><div class="nk-grid">
<?php nk_tiles( array( array( 'shield-halved', 'Quality assured', 'Genuine and safe products.' ), array( 'user-nurse', 'Professional care', 'Qualified, caring staff.' ), array( 'bolt', 'Fast service', 'Quick and reliable.' ), array( 'heart', 'Customer focus', 'Your health comes first.' ) ) ); ?>
</div></section>
<section class="nk-cta"><span class="nk-plus"><img src="<?php echo nk_img( 'ndaki_logo.webp' ); ?>" alt=""></span>
  <div><h2>Care Beyond Medicine</h2><p>Visit us today or order online for fast and reliable service.</p></div>
  <svg class="nk-wave" viewBox="0 0 320 60" preserveAspectRatio="none" aria-hidden="true"><polyline points="0,34 120,34 132,22 144,44 158,4 174,56 186,28 196,34 214,34 224,24 236,34 320,34" fill="none" stroke="#fff" stroke-width="2" stroke-linejoin="round"/></svg>
  <a class="nk-btn nk-white" href="<?php echo nk_url( 'contact' ); ?>">Contact us <i class="fa-solid fa-chevron-right"></i></a></section>
</main>
<?php get_footer();