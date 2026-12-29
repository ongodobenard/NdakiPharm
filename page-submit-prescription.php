<?php
add_filter( 'pre_get_document_title', function () { return 'Submit a Prescription Online | Ndaki Pharmacy, Nairobi'; }, 99 );
add_action( 'wp_head', function () {
    if ( ! defined( 'WPSEO_VERSION' ) ) echo '<meta name="description" content="Upload your prescription to Ndaki Pharmacy in Nairobi online or send it on WhatsApp. Our team checks it and contacts you.">';
} );
get_header();
$wa = 'https://wa.me/' . nk_info( 'wa' ) . '?text=' . rawurlencode( 'Hello Ndaki Pharmacy, I want to send my prescription.' );
$r = isset( $_GET['rx'] ) ? sanitize_key( $_GET['rx'] ) : '';
$faqs = array(
    'How do I submit a prescription online?' => 'Fill in your name, phone number and email, attach a clear photo or PDF of the prescription and press Send. You can also send it on WhatsApp.',
    'What files can I upload?' => 'JPG, PNG, WEBP or PDF files up to 5MB.',
    'What should the prescription show?' => 'The patient name, the medicines and doses, the date and the prescriber\'s name and signature.',
    'What happens after I send it?' => 'Our team checks the prescription and contacts you about availability, price and collection or delivery.',
);
?>
<main class="nk nk-rx-page" id="main">
<section class="nk-abanner">
  <img src="<?php echo nk_img( 'prescription_hero.webp' ); ?>" alt="Prescription and medicines at Ndaki Pharmacy">
  <div><span class="nk-pill">Care Beyond Medicine</span><h1>Submit your prescription</h1>
    <p>Order prescription medicines from Ndaki Pharmacy in Nairobi without queuing. Upload a clear photo or PDF of your prescription, and our team will check it, confirm availability and price, and arrange collection or delivery. You can also send it to us on WhatsApp.</p>
    <div class="nk-actions"><a class="nk-btn" href="#rx-form">Upload now</a><a class="nk-btn nk-green" target="_blank" rel="noopener" href="<?php echo esc_url( $wa ); ?>"><i class="fa-brands fa-whatsapp"></i> Contact us</a></div></div>
</section>
<div class="nk-rx-wrap">
<section class="nk-form" id="rx-form">
  <h2>Prescription form</h2>
  <?php if ( 'ok' === $r ) echo '<p class="nk-note ok">Thank you. We have received your prescription and will contact you.</p>';
  if ( 'error' === $r ) echo '<p class="nk-note bad">It was not sent. Check the form and your file, or <a href="' . esc_url( $wa ) . '">send it on WhatsApp</a>.</p>'; ?>
  <form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
    <input type="hidden" name="action" value="nk_rx"><?php wp_nonce_field( 'nk_rx', 'nk_nonce' ); ?>
    <input type="text" name="website" class="nk-hp" tabindex="-1" autocomplete="off" aria-hidden="true">
    <label>Full name<input type="text" name="name" required autocomplete="name"></label>
    <label>Phone number<input type="tel" name="phone" required autocomplete="tel"></label>
    <label>Email address<input type="email" name="email" required autocomplete="email"></label>
    <label>Delivery location (optional)<input type="text" name="location" autocomplete="street-address"></label>
    <label class="wide nk-drop-file">Prescription (photo or PDF, up to 5MB)<input type="file" name="rx_file" accept=".jpg,.jpeg,.png,.webp,.pdf" required></label>
    <label class="wide">Notes or allergies (optional)<textarea name="notes" rows="3"></textarea></label>
    <label class="wide nk-consent"><input type="checkbox" name="consent" value="1" required> I agree that Ndaki Pharmacy may use these details to process my prescription.</label>
    <button class="nk-btn wide" type="submit"><i class="fa-solid fa-paper-plane"></i> Send prescription</button>
  </form>
</section>
<aside class="nk-how">
  <h2>How to order prescription medicines</h2>
  <ol>
    <li><h3>Take a clear photo</h3><p>Show the whole prescription, including the date, medicines, doses and prescriber's signature.</p></li>
    <li><h3>Upload it</h3><p>Fill in your name, phone number and email, attach the photo or PDF and press Send.</p></li>
    <li><h3>Pharmacist check</h3><p>Our team reviews the prescription and may call you with a question.</p></li>
    <li><h3>Confirm your order</h3><p>We tell you what is available and the price before you pay.</p></li>
    <li><h3>Delivery or pickup</h3><p>Choose delivery to your location or collect from the pharmacy.</p></li>
  </ol>
</aside>
</div>
<section class="nk-faq"><h2>Prescription questions</h2><div>
  <?php foreach ( $faqs as $q => $a ) echo '<details><summary>' . esc_html( $q ) . '</summary><p>' . esc_html( $a ) . '</p></details>'; ?>
</div></section>
<?php $ld = array();
foreach ( $faqs as $q => $a ) $ld[] = array( '@type' => 'Question', 'name' => $q, 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $a ) );
echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $ld ) ) . '</script>'; ?>
</main>
<?php get_footer();