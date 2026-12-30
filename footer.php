<?php $nk_wa = 'https://wa.me/' . nk_info( 'wa' ); $nk_tel = str_replace( ' ', '', nk_info( 'phone' ) ); ?>
<footer class="nk-ft">
  <svg class="nk-wv top" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0H1440V0H960C820 14 720 34 560 34S300 8 170 18S40 40 0 46Z" fill="#fff"/></svg>
  <div class="nk-ft-in">
    <div class="nk-ft-brand">
      <div class="nk-ft-id"><span><img src="<?php echo nk_img( 'ndaki_logo.webp' ); ?>" alt="Ndaki Pharmacy logo"></span><div><strong>Ndaki <em>Pharmacy</em></strong><small>Care Beyond Medicine</small></div></div>
      <p>Ndaki Pharmacy is a licensed pharmacy in Nairobi. We supply genuine medicines and health products, and our team is ready to guide you on their safe use.</p>
      <div class="nk-ft-pill"><i class="fa-solid fa-shield-halved"></i> Care <b>Beyond Medicine</b></div>
    </div>
    <nav><h3>Quick links</h3>
      <?php $nk_i = array( 'Home' => 'house', 'Shop' => 'cart-shopping', 'About Us' => 'circle-info', 'Submit Prescription' => 'file-prescription', 'Contact' => 'envelope' );
      foreach ( nk_links() as $label => $l ) echo '<a href="' . $l[0] . '"><i class="fa-solid fa-' . $nk_i[ $label ] . '"></i>' . $label . '</a>'; ?>
    </nav>
    <div class="nk-ft-contact"><h3>Contact us</h3>
      <a href="tel:<?php echo esc_attr( $nk_tel ); ?>"><i class="fa-solid fa-phone"></i><?php echo esc_html( nk_info( 'phone' ) ); ?></a>
      <a href="mailto:<?php echo esc_attr( nk_info( 'email' ) ); ?>"><i class="fa-solid fa-envelope"></i><?php echo esc_html( nk_info( 'email' ) ); ?></a>
      <span><i class="fa-solid fa-location-dot"></i><?php echo esc_html( nk_info( 'addr' ) ); ?></span>
    </div>
    <div><h3>Follow us</h3>
      <div class="nk-ft-social"><?php foreach ( array( 'facebook-f' => '#', 'whatsapp' => $nk_wa, 'x-twitter' => '#', 'linkedin-in' => '#', 'youtube' => '#' ) as $s => $u ) echo '<a aria-label="' . $s . '" href="' . esc_url( $u ) . '"><i class="fa-brands fa-' . $s . '"></i></a>'; ?></div>
      <h4>Stay Updated</h4><p id="nk-sub"><?php echo isset( $_GET['subscribed'] ) ? 'Thank you for subscribing.' : 'Get the latest health tips and offers.'; ?></p>
      <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
        <input type="hidden" name="action" value="nk_sub"><?php wp_nonce_field( 'nk_sub', 'nk_sub_nonce' ); ?>
        <input type="email" name="email" required placeholder="Your Email Address" aria-label="Your email address"><button type="submit">Subscribe</button>
      </form>
    </div>
  </div>
  <div class="nk-ft-base">
    <span>&copy; <?php echo gmdate( 'Y' ); ?> Ndaki Pharmacy. All rights reserved.</span>
    <a href="<?php echo nk_url( 'terms' ); ?>">Terms &amp; Conditions</a>
    <a href="<?php echo nk_url( 'privacy-policy' ); ?>">Privacy Policy</a>
    <span>Designed and developed by <a href="https://devnovatech.co.ke" target="_blank" rel="noopener">Devnovatech Software Developers</a></span>
  </div>
  <svg class="nk-wv bottom" viewBox="0 0 1440 34" preserveAspectRatio="none" aria-hidden="true"><path d="M0 8C200 30 420 14 640 22S1060 38 1440 6V34H0Z" fill="#2ecc71"/><path d="M0 16C200 36 420 20 640 28S1060 42 1440 16V34H0Z" fill="#fff"/></svg>
</footer>
<a class="nk-chat" href="<?php echo esc_url( $nk_wa ); ?>" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp"><span>Chat with us</span><b><i class="fa-brands fa-whatsapp"></i></b></a>
<nav class="nk-bar" aria-label="Quick actions">
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="fa-solid fa-house"></i>Home</a>
  <a href="<?php echo nk_shop(); ?>"><i class="fa-solid fa-bag-shopping"></i>Shop</a>
  <a href="<?php echo nk_url( 'submit-prescription' ); ?>"><i class="fa-solid fa-file-prescription"></i>Upload</a>
  <a href="<?php echo function_exists( 'wc_get_cart_url' ) ? esc_url( wc_get_cart_url() ) : '#'; ?>"><i class="fa-solid fa-cart-shopping"></i>Cart</a>
  <button type="button" data-nk-open aria-controls="nkDrawer"><i class="fa-solid fa-bars"></i>Menu</button>
</nav>
<?php wp_footer(); ?>
</body>
</html>