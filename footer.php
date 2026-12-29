<footer class="nk-footer">
  <div class="nk-fbrand">
    <span class="nk-flogo"><img src="<?php echo nk_img( 'ndaki_logo.webp' ); ?>" alt="Ndaki Pharmacy logo"></span>
    <h2>Ndaki Pharmacy</h2><p><em>Care Beyond Medicine</em></p>
    <p>Ndaki Pharmacy is a licensed pharmacy in Nairobi. We supply genuine medicines and health products, and our team is ready to guide you on their safe use.</p>
  </div>
  <div><h3>Quick links</h3><?php foreach ( nk_links() as $t => $l ) echo '<a href="' . $l[0] . '">' . $t . '</a>'; ?></div>
  <div><h3>Contact us</h3>
    <a href="tel:<?php echo str_replace( ' ', '', nk_info( 'phone' ) ); ?>"><i class="fa-solid fa-phone"></i> <?php echo nk_info( 'phone' ); ?></a>
    <a href="tel:<?php echo str_replace( ' ', '', nk_info( 'phone2' ) ); ?>"><i class="fa-solid fa-phone"></i> <?php echo nk_info( 'phone2' ); ?></a>
    <a href="mailto:<?php echo nk_info( 'email' ); ?>"><i class="fa-solid fa-envelope"></i> <?php echo nk_info( 'email' ); ?></a>
    <p><i class="fa-solid fa-location-dot"></i> <?php echo nk_info( 'addr' ); ?></p></div>
  <div class="nk-social"><h3>Follow us</h3><?php foreach ( array( 'facebook-f', 'whatsapp', 'x-twitter', 'linkedin-in', 'youtube' ) as $s ) echo '<a aria-label="' . $s . '" href="' . ( 'whatsapp' === $s ? 'https://wa.me/' . nk_info( 'wa' ) : '#' ) . '"><i class="fa-brands fa-' . $s . '"></i></a>'; ?></div>
  <p class="nk-copyr">&copy; <?php echo gmdate( 'Y' ); ?> Ndaki Pharmacy. <a href="<?php echo nk_url( 'terms' ); ?>">Terms</a> <a href="<?php echo nk_url( 'privacy-policy' ); ?>">Privacy</a><span class="nk-credit">Designed and developed by <a href="https://devnovatech.co.ke" target="_blank" rel="noopener">Devnovatech Software Developers</a></span></p>
</footer>
<a class="nk-wa" href="https://wa.me/<?php echo nk_info( 'wa' ); ?>" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
<nav class="nk-bar" aria-label="Quick actions">
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="fa-solid fa-house"></i>Home</a>
  <a href="<?php echo nk_shop(); ?>"><i class="fa-solid fa-bag-shopping"></i>Shop</a>
  <a href="<?php echo nk_url( 'submit-prescription' ); ?>"><i class="fa-solid fa-file-arrow-up"></i>Upload</a>
  <a href="<?php echo function_exists( 'wc_get_cart_url' ) ? esc_url( wc_get_cart_url() ) : '#'; ?>"><i class="fa-solid fa-cart-shopping"></i>Cart</a>
  <button type="button" data-nk-open aria-controls="nkDrawer"><i class="fa-solid fa-bars"></i>Menu</button>
</nav>
<?php wp_footer(); ?>
</body>
</html>