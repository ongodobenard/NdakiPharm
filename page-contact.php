<?php
add_filter( 'pre_get_document_title', function () { return 'Contact Us | Ndaki Pharmacy, Nairobi'; }, 99 );
add_action( 'wp_head', function () {
    if ( ! defined( 'WPSEO_VERSION' ) ) echo '<meta name="description" content="Contact Ndaki Pharmacy in Nairobi by WhatsApp, phone, email or our contact form. See our opening hours and location.">';
} );
get_header();
$r = isset( $_GET['sent'] ) ? sanitize_key( $_GET['sent'] ) : '';
$wa = 'https://wa.me/' . nk_info( 'wa' );
$tel = str_replace( ' ', '', nk_info( 'phone' ) );
?>
<main class="nk nk-rx-page nk-contact" id="main">
<section class="nk-abanner">
  <img src="<?php echo nk_img( 'contacthero_bg.webp' ); ?>" alt="Contact Ndaki Pharmacy in Nairobi">
  <div><span class="nk-pill">Care Beyond Medicine</span><h1>Contact us</h1>
    <p>Have a question about a medicine, a prescription or a delivery? The Ndaki Pharmacy team in Nairobi is ready to help. Send us a WhatsApp message, give us a call or fill in the form below, and tell us what you need so that we can guide you.</p>
    <div class="nk-actions"><a class="nk-btn nk-green" target="_blank" rel="noopener" href="<?php echo esc_url( $wa ); ?>"><i class="fa-brands fa-whatsapp"></i> WhatsApp us</a><a class="nk-btn" href="tel:<?php echo esc_attr( $tel ); ?>">Call us</a></div></div>
</section>
<div class="nk-reach">
  <section class="nk-form" id="contact-form">
    <h2>Send us a message</h2>
    <?php if ( 'ok' === $r ) echo '<p class="nk-note ok">Thank you. Your message has been sent.</p>';
    if ( 'error' === $r ) echo '<p class="nk-note bad">Your message was not sent. Please try again or use WhatsApp.</p>'; ?>
    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
      <input type="hidden" name="action" value="nk_contact"><?php wp_nonce_field( 'nk_contact', 'nk_nonce' ); ?>
      <input type="text" name="website" class="nk-hp" tabindex="-1" autocomplete="off" aria-hidden="true">
      <label class="wide">Full name<input type="text" name="name" required autocomplete="name"></label>
      <label>Phone number<input type="tel" name="phone" required autocomplete="tel"></label>
      <label>Email (optional)<input type="email" name="email" autocomplete="email"></label>
      <label class="wide">Message<textarea name="message" rows="5" required></textarea></label>
      <button class="nk-btn wide" type="submit"><i class="fa-solid fa-paper-plane"></i> Send message</button>
    </form>
  </section>
  <aside class="nk-reach-info">
    <h2>Reach us</h2>
    <a href="tel:<?php echo esc_attr( $tel ); ?>"><i class="fa-solid fa-phone"></i><span><b>Call</b><?php echo esc_html( nk_info( 'phone' ) ); ?></span></a>
    <a target="_blank" rel="noopener" href="<?php echo esc_url( $wa ); ?>"><i class="fa-brands fa-whatsapp"></i><span><b>WhatsApp</b>+<?php echo esc_html( nk_info( 'wa' ) ); ?></span></a>
    <a href="mailto:<?php echo esc_attr( nk_info( 'email' ) ); ?>"><i class="fa-solid fa-envelope"></i><span><b>Email</b><?php echo esc_html( nk_info( 'email' ) ); ?></span></a>
    <div><i class="fa-solid fa-location-dot"></i><span><b>Visit</b><?php echo esc_html( nk_info( 'addr' ) ); ?></span></div>
    <div><i class="fa-solid fa-clock"></i><span><b>Hours</b><?php echo esc_html( nk_info( 'hours' ) ); ?></span></div>
  </aside>
</div>
<section class="nk-map"><iframe title="Map to Ndaki Pharmacy" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=<?php echo rawurlencode( nk_info( 'addr' ) ); ?>&amp;output=embed"></iframe></section>
</main>
<?php get_footer();