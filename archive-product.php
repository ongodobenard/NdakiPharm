<?php
defined( 'ABSPATH' ) || exit;
get_header();

function nk_cat_icon( $name ) {
    $map = array( 'prescription' => 'file-prescription', 'mother|maternity|pregnan' => 'person-breastfeeding', 'infant|baby|formula' => 'baby-carriage',
        'beauty|personal|cosmetic' => 'spa', 'skin' => 'hand-sparkles', 'hair' => 'spray-can-sparkles', 'diabet|weight' => 'weight-scale',
        'lubricant|an(a)?esthe' => 'syringe', 'device|equipment' => 'stethoscope', 'ortho|physio' => 'bone', 'reproduct|sexual|fertil' => 'venus-mars',
        'vitamin|supplement' => 'capsules', 'pain' => 'tablets', 'cold|flu|cough|fever' => 'head-side-cough', 'respirat|asthma' => 'lungs',
        'heart|pressure|cardi' => 'heart-circle-check', 'digest|stomach|gastro' => 'bacteria', 'first aid|wound' => 'kit-medical',
        'oral|dental' => 'tooth', 'eye' => 'eye', 'allerg|infect' => 'virus-slash', 'wom[ae]n' => 'venus', 'general|health' => 'heart-pulse' );
    foreach ( $map as $k => $icon ) if ( preg_match( '/\b(' . $k . ')/i', $name ) ) return $icon;
    return 'hand-holding-medical';
}
$shop = nk_shop();
$cats = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true ) );
$cats = is_wp_error( $cats ) ? array() : array_filter( $cats, function ( $c ) { return 'uncategorized' !== $c->slug; } );
$current = is_product_category() ? get_queried_object()->slug : ( isset( $_GET['product_cat'] ) ? sanitize_title( wp_unslash( $_GET['product_cat'] ) ) : '' );
$min = isset( $_GET['min_price'] ) && '' !== $_GET['min_price'] ? absint( $_GET['min_price'] ) : '';
$max = isset( $_GET['max_price'] ) && '' !== $_GET['max_price'] ? absint( $_GET['max_price'] ) : '';
?>
<main class="nk nk-shop" id="main">
<section class="nk-shead">
  <img src="<?php echo nk_img( 'shophero_bg.webp' ); ?>" alt="Medicines and health products at Ndaki Pharmacy">
  <div>
    <span class="nk-pill">Care Beyond Medicine</span>
    <h1><?php if ( is_product_category() || is_search() && get_search_query() ) { echo esc_html( woocommerce_page_title( false ) ); } else { echo 'Quality medicines. <em>Better health.</em>'; } ?></h1>
    <p>Browse medicines, vitamins and skincare from Ndaki Pharmacy in Nairobi. Search, filter by price or category, and order what you need online.</p>
    <a class="nk-btn" href="#products">Shop now <i class="fa-solid fa-chevron-right"></i></a>
  </div>
</section>

<?php if ( $cats ) : ?>
<nav class="nk-cats" aria-label="Product categories">
  <?php foreach ( $cats as $c ) echo '<a class="' . ( $current === $c->slug ? 'on' : '' ) . '" href="' . esc_url( get_term_link( $c ) ) . '"><i class="fa-solid fa-' . nk_cat_icon( $c->name ) . '"></i><span>' . esc_html( $c->name ) . '</span></a>'; ?>
</nav>
<?php endif; ?>

<form class="nk-filter" method="get" action="<?php echo $shop; ?>">
  <label class="nk-f-search">Search<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Search for medicines..."></label>
  <label class="nk-f-cat">Category<select name="product_cat"><option value="" data-url="<?php echo $shop; ?>">All categories</option>
    <?php foreach ( $cats as $c ) echo '<option data-url="' . esc_url( get_term_link( $c ) ) . '" value="' . esc_attr( $c->slug ) . '"' . selected( $current, $c->slug, false ) . '>' . esc_html( $c->name ) . '</option>'; ?></select></label>
  <?php global $wpdb; $top = (float) $wpdb->get_var( "SELECT MAX(max_price) FROM {$wpdb->prefix}wc_product_meta_lookup" ); $top = $top > 0 ? (int) ceil( $top / 500 ) * 500 : 10000; $val = '' === $max ? $top : min( $max, $top ); ?>
  <?php $low = '' === $min ? 0 : min( $min, $val ); ?>
  <div class="nk-range"><span>Price: <b>KSh <?php echo number_format( $low ); ?> to KSh <?php echo number_format( $val ); ?></b></span>
    <div class="nk-dual"><input type="range" name="min_price" aria-label="Minimum price" min="0" max="<?php echo $top; ?>" step="50" value="<?php echo $low; ?>"><input type="range" name="max_price" aria-label="Maximum price" min="0" max="<?php echo $top; ?>" step="50" value="<?php echo $val; ?>"></div></div>
  <input type="hidden" name="post_type" value="product">
  <button class="nk-btn" type="submit"><i class="fa-solid fa-filter"></i> Filter</button>
</form>

<section id="products">
  <div class="nk-head"><h2>Popular products</h2><a href="<?php echo $shop; ?>">View all products <i class="fa-solid fa-arrow-right"></i></a></div>
  <?php if ( function_exists( 'wc_print_notices' ) ) wc_print_notices(); ?>
  <?php if ( have_posts() ) : ?>
  <div class="nk-grid">
    <?php while ( have_posts() ) : the_post();
      $p = wc_get_product( get_the_ID() );
      if ( ! $p ) continue;
      $ajax = $p->is_type( 'simple' ) && $p->is_purchasable() && $p->is_in_stock(); ?>
    <article class="nk-card">
      <a href="<?php the_permalink(); ?>"><?php echo $p->get_image( 'woocommerce_thumbnail' ); ?><h3><?php echo esc_html( $p->get_name() ); ?></h3></a>
      <div class="nk-price"><?php echo $p->get_price_html(); ?></div>
      <?php if ( $p->get_review_count() ) echo '<div class="nk-stars"><i class="fa-solid fa-star"></i> ' . esc_html( $p->get_average_rating() ) . ' (' . (int) $p->get_review_count() . ')</div>'; ?>
      <a class="nk-btn <?php echo $ajax ? 'add_to_cart_button ajax_add_to_cart' : ''; ?>" data-product_id="<?php the_ID(); ?>" rel="nofollow" href="<?php echo esc_url( $p->add_to_cart_url() ); ?>"><i class="fa-solid fa-cart-shopping"></i> <?php echo esc_html( $p->add_to_cart_text() ); ?></a>
    </article>
    <?php endwhile; ?>
  </div>
  <div class="nk-pages"><?php echo paginate_links( array( 'prev_text' => '&lsaquo;', 'next_text' => '&rsaquo;' ) ); ?></div>
  <?php else : ?>
  <p>No products match. <a href="<?php echo $shop; ?>">Clear the filters</a>.</p>
  <?php endif; ?>
</section>

<section class="nk-trust">
  <?php foreach ( array( 'shield-halved' => 'Genuine medicines', 'truck-fast' => 'Fast, reliable delivery', 'headset' => 'Expert support', 'lock' => 'Secure, easy payments' ) as $i => $label ) echo '<div><i class="fa-solid fa-' . $i . '"></i><span>' . $label . '</span></div>'; ?>
</section>
<section class="nk-cta nk-matters"><span class="nk-plus"><i class="fa-solid fa-heart-pulse"></i></span>
  <div><h2>Your health matters. Shop smart. Live healthy.</h2></div>
  <a class="nk-btn nk-white" href="#products">Start shopping <i class="fa-solid fa-chevron-right"></i></a></section>
</main>
<?php get_footer();