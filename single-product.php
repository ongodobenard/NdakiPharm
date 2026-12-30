<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) : the_post();
    global $product;
    $product = wc_get_product( get_the_ID() );
    $id = $product->get_id();
    $imgs = array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) );
    $simple = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
    $rx = has_term( array( 'prescription-only-medicine', 'prescription-only' ), 'product_cat', $id );
    $wa = 'https://wa.me/' . nk_info( 'wa' ) . '?text=' . rawurlencode( 'Hello Ndaki Pharmacy, I am asking about ' . $product->get_name() . ' ' . get_permalink() );
?>
<main class="nk nk-product" id="main">
  <p class="nk-crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <a href="<?php echo nk_shop(); ?>">Shop</a> / <?php echo esc_html( $product->get_name() ); ?></p>
  <?php wc_print_notices(); ?>
  <section class="nk-pwrap">
    <div class="nk-gallery">
      <?php echo $imgs ? wp_get_attachment_image( reset( $imgs ), 'woocommerce_single', false, array( 'id' => 'nk-main-img' ) ) : wc_placeholder_img( 'woocommerce_single' ); ?>
      <?php if ( count( $imgs ) > 1 ) { echo '<div class="nk-thumbs">'; foreach ( $imgs as $i ) echo '<button type="button" data-full="' . esc_url( wp_get_attachment_image_url( $i, 'woocommerce_single' ) ) . '">' . wp_get_attachment_image( $i, 'thumbnail' ) . '</button>'; echo '</div>'; } ?>
    </div>
    <div class="nk-info">
      <div class="nk-tags"><?php echo wc_get_product_category_list( $id, ' ' ); ?></div>
      <h1><?php echo esc_html( $product->get_name() ); ?></h1>
      <div class="nk-price"><?php echo $product->get_price_html(); ?></div>
      <p class="nk-stock <?php echo $product->is_in_stock() ? '' : 'out'; ?>"><i class="fa-solid fa-circle-<?php echo $product->is_in_stock() ? 'check' : 'xmark'; ?>"></i> <?php echo $product->is_in_stock() ? 'In stock' : 'Out of stock'; ?></p>
      <div class="nk-short"><?php echo wp_kses_post( wpautop( $product->get_short_description() ) ); ?></div>
      <?php if ( $rx ) echo '<p class="nk-rxnote"><i class="fa-solid fa-file-prescription"></i> A valid prescription is required. <a href="' . nk_url( 'submit-prescription' ) . '">Upload it here</a>.</p>'; ?>
      <div class="nk-buy">
        <?php if ( $simple ) : ?>
          <input type="number" id="sp-qty-input" min="1" value="1" aria-label="Quantity"<?php echo $product->get_max_purchase_quantity() > 0 ? ' max="' . (int) $product->get_max_purchase_quantity() . '"' : ''; ?>>
          <a class="nk-btn" id="sp-main-atc" rel="nofollow" data-pid="<?php echo (int) $id; ?>" data-name="<?php echo esc_attr( $product->get_name() ); ?>" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"><i class="fa-solid fa-cart-shopping"></i> Add to cart</a>
        <?php elseif ( ! $product->is_type( 'simple' ) ) : woocommerce_template_single_add_to_cart(); endif; ?>
        <a class="nk-btn nk-green" target="_blank" rel="noopener" href="<?php echo esc_url( $wa ); ?>"><i class="fa-brands fa-whatsapp"></i> Ask on WhatsApp</a>
      </div>
      <ul class="nk-assure"><li><i class="fa-solid fa-shield-halved"></i> Genuine products</li><li><i class="fa-solid fa-truck-fast"></i> Delivery available</li><li><i class="fa-solid fa-headset"></i> Friendly advice</li></ul>
    </div>
  </section>
  <?php if ( $product->get_description() ) : ?>
  <section class="nk-desc"><h2>Product details</h2><?php the_content(); ?></section>
  <?php endif; ?>
  <?php $related = wc_get_related_products( $id, 4 ); if ( $related ) : ?>
  <section><h2 class="nk-left">You may also like</h2><div class="nk-grid">
    <?php foreach ( $related as $rid ) { $p = wc_get_product( $rid ); if ( ! $p ) continue;
      $ajax = $p->is_type( 'simple' ) && $p->is_purchasable() && $p->is_in_stock();
      echo '<article class="nk-card"><a href="' . esc_url( $p->get_permalink() ) . '">' . $p->get_image( 'woocommerce_thumbnail' ) . '<h3>' . esc_html( $p->get_name() ) . '</h3></a><div class="nk-price">' . $p->get_price_html() . '</div><a class="nk-btn ' . ( $ajax ? 'add_to_cart_button ajax_add_to_cart' : '' ) . '" data-product_id="' . (int) $rid . '" rel="nofollow" href="' . esc_url( $p->add_to_cart_url() ) . '">' . esc_html( $p->add_to_cart_text() ) . '</a></article>'; } ?>
  </div></section>
  <?php endif; ?>
</main>
<script>
document.querySelectorAll('.nk-thumbs button').forEach(function(b){
  b.addEventListener('click',function(){var m=document.getElementById('nk-main-img');m.removeAttribute('srcset');m.src=b.getAttribute('data-full');});
});
</script>
<?php
    if ( WC()->structured_data ) WC()->structured_data->generate_product_data( $product );
endwhile;
get_footer();