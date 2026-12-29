<?php
add_filter( 'pre_get_document_title', function () { return 'Submit a Prescription Online | Ndaki Pharmacy, Nairobi'; }, 99 );
add_action( 'wp_head', function () {
    if ( ! defined( 'WPSEO_VERSION' ) ) echo '<meta name="description" content="Upload your prescription to Ndaki Pharmacy in Nairobi online or send it on WhatsApp. Our team checks it and contacts you.">';
} );
get_header();
$wa = 'https://wa.me/' . nk_info( 'wa' ) . '?text=' . rawurlencode( 'Hello Ndaki Pharmacy, I want to send my prescription.' );
$r = isset( $_GET['rx'] ) ? sanitize_key( $_GET['rx'] ) : '';
$faqs = array(
    'How do I submit a prescription online?' => 'Fill in your name and phone number, attach a clear photo or PDF of the prescription and press Send. You can also send it on WhatsApp.',
    'What files can I upload?' => 'JPG, PNG, WEBP or PDF files up to 5MB.',
    'What should the prescription show?' => 'The patient name, the medicines and doses, the date and the prescriber\'s name and signature.',
    'What happens after I send it?' => 'Our team checks the prescription and contacts you about availability, price and collection or delivery.',
);
?>
<main class="nk nk-rx-page" id="main">
<section class="nk-abanner">
  <img src="<?php echo nk_img( 'prescription_hero.webp' ); ?>" alt="Prescription and medicines at Ndaki Pharmacy">
  <div><span class="nk-pill">Care Beyond Medicine</span><h1>Submit your prescription</h1>
    <p>Upload your prescription to Ndaki Pharmacy in Nairobi. We check it and contact you.</p>
    <div class="nk-actions"><a class="nk-btn" href="#rx-form">Upload now</a><a class="nk-btn nk-green" target="_blank" rel="noopener" href="<?php echo esc_url( $wa ); ?>"><i class="fa-brands fa-whatsapp"></i> Contact us</a></div></div>
</section>
<section class="nk-grid nk-steps">
  <?php foreach ( array( array( 'file-arrow-up', '1. Upload', 'Attach a clear photo or PDF.' ), array( 'user-doctor', '2. We check', 'Our team reviews it.' ), array( 'phone', '3. We call', 'We confirm price and availability.' ), array( 'truck-fast', '4. Receive', 'Collect it or ask for delivery.' ) ) as $s ) echo '<div class="nk-tile"><i class="fa-solid fa-' . $s[0] . '"></i><h3>' . $s[1] . '</h3><p>' . $s[2] . '</p></div>'; ?>
</section>
<section class="nk-form" id="rx-form">
  <h2>Prescription form</h2>
  <?php if ( 'ok' === $r ) echo '<p class="nk-note ok">Thank you. We have received your prescription and will contact you.</p>';
  if ( 'error' === $r ) echo '<p class="nk-note bad">It was not sent. Check the form and your file, or <a href="' . esc_url( $wa ) . '">send it on WhatsApp</a>.</p>'; ?>
  <form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
    <input type="hidden" name="action" value="nk_rx"><?php wp_nonce_field( 'nk_rx', 'nk_nonce' ); ?>
    <input type="text" name="website" class="nk-hp" tabindex="-1" autocomplete="off" aria-hidden="true">
    <label>Full name<input type="text" name="name" required autocomplete="name"></label>
    <label>Phone number<input type="tel" name="phone" required autocomplete="tel"></label>
    <label class="wide">Delivery location (optional)<input type="text" name="location"></label>
    <label class="wide nk-drop-file">Prescription (photo or PDF, up to 5MB)<input type="file" name="rx_file" accept=".jpg,.jpeg,.png,.webp,.pdf" required></label>
    <label class="wide">Notes or allergies (optional)<textarea name="notes" rows="3"></textarea></label>
    <label class="wide nk-consent"><input type="checkbox" name="consent" value="1" required> I agree that Ndaki Pharmacy may use these details to process my prescription.</label>
    <button class="nk-btn wide" type="submit"><i class="fa-solid fa-paper-plane"></i> Send prescription</button>
  </form>
</section>
<section class="nk-faq"><h2>Prescription questions</h2><div>
  <?php foreach ( $faqs as $q => $a ) echo '<details><summary>' . esc_html( $q ) . '</summary><p>' . esc_html( $a ) . '</p></details>'; ?>
</div></section>
<?php $ld = array();
foreach ( $faqs as $q => $a ) $ld[] = array( '@type' => 'Question', 'name' => $q, 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $a ) );
echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $ld ) ) . '</script>'; ?>
</main>
<?php get_footer();