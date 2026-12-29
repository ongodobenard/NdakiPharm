<?php
/* Template Name: About Ndaki Pharmacy */
add_filter( 'pre_get_document_title', function () { return 'About Us | Ndaki Pharmacy, Nairobi'; }, 99 );
add_action( 'wp_head', function () {
    if ( ! defined( 'WPSEO_VERSION' ) ) echo '<meta name="description" content="About Ndaki Pharmacy in Nairobi, Kenya: medicines, supplements, skincare, prescription support and delivery.">';
} );
get_header();
?>
<main class="nk nk-about-page" id="main">
<section class="nk-abanner">
  <img src="<?php echo nk_img( 'homehero_bg.webp' ); ?>" alt="Inside a pharmacy with medicines on the shelves">
  <div><span class="nk-pill">Care Beyond Medicine</span><h1>About Ndaki Pharmacy</h1><p>Ndaki Pharmacy is a pharmacy in Nairobi, Kenya for prescriptions, diabetic and weight management products, medical devices, mother and child essentials, vitamins and skincare.</p>
    <div class="nk-actions"><a class="nk-btn nk-green" target="_blank" rel="noopener" href="https://wa.me/<?php echo nk_info( 'wa' ); ?>?text=<?php echo rawurlencode( 'Hello Ndaki Pharmacy, I have a question.' ); ?>"><i class="fa-brands fa-whatsapp"></i> Contact us</a><a class="nk-btn" href="<?php echo nk_shop(); ?>">Shop now</a></div></div>
</section>
<section class="nk-story">
  <div><h2>Who we are</h2>
    <p>Ndaki Pharmacy serves individuals and families in Nairobi, Kenya with medicines, vitamins, supplements and skincare products.</p>
    <p>We want every visit, in person or online, to leave you clear about what you are taking and how to use it safely.</p>
    <a class="nk-btn" href="<?php echo nk_shop(); ?>">Visit our shop</a></div>
  <figure class="nk-slogan"><img src="<?php echo nk_img( 'pharmacare_healthcare_banner.webp' ); ?>" alt="Pharmacist at Ndaki Pharmacy" loading="lazy"><figcaption>Care Beyond Medicine</figcaption></figure>
</section>
<section><h2>What we do</h2><div class="nk-grid">
  <?php foreach ( array( array( 'pills', 'Medicines', 'Genuine medicines and health products.' ), array( 'file-prescription', 'Prescriptions', 'Send us your prescription and we will guide you.' ), array( 'user-doctor', 'Advice', 'Ask our team how to use medicines safely.' ), array( 'truck-fast', 'Delivery', 'Get your order brought to you.' ) ) as $r ) echo '<div class="nk-tile"><i class="fa-solid fa-' . $r[0] . '"></i><h3>' . $r[1] . '</h3><p>' . $r[2] . '</p></div>'; ?>
</div></section>
<section class="nk-duo">
  <div><i class="fa-solid fa-bullseye"></i><h2>Our mission</h2><p>To make safe, genuine medicines and clear health advice easy to reach.</p></div>
  <div><i class="fa-solid fa-hand-holding-heart"></i><h2>Our promise</h2><p>Care Beyond Medicine: we listen, we explain and we put your health first.</p></div>
</section>
<?php
$nk_faqs = array(
    'Where is Ndaki Pharmacy located?' => 'Ndaki Pharmacy is at ' . nk_info( 'addr' ) . '. You can also browse and order from our online pharmacy.',
    'What are your opening hours?' => 'Our hours are ' . nk_info( 'hours' ) . '. Message us on WhatsApp if you have a question.',
    'How do I submit a prescription?' => 'Use the Submit Prescription page or send a clear photo of your prescription on WhatsApp. Our team will check it and contact you.',
    'Which medicines need a prescription?' => 'Prescription only medicines, such as antibiotics and many long-term treatments, are supplied only against a valid prescription from a qualified clinician.',
    'Do you stock diabetes care products?' => 'Browse our Diabetic and Weight Management category, or ask us about a particular item. Always follow your clinician\'s advice on diabetes treatment.',
    'Can you help with weight management?' => 'You can find weight management products in our shop. Speak to a doctor or dietitian before starting any weight loss product.',
    'Do you sell medical devices?' => 'Yes, see our Medical Devices category. Ask us which device suits your need and how to use it.',
    'Do you have mother and child products?' => 'Our Mother and Child and Infant and Baby Formula categories cover everyday needs. Ask a clinician before giving a baby any medicine.',
    'Do you sell vitamins and supplements?' => 'Yes. Tell our team about any medicines you take, because some supplements can interact with them.',
    'Do you stock skincare and personal care products?' => 'Yes, our Beauty and Personal Care category includes cleansers, creams and lotions.',
    'Do you deliver?' => 'We offer delivery. Send us your location on WhatsApp to confirm the cost and timing.',
    'How do I order online?' => 'Search or filter in the shop, add items to your cart and complete checkout. For help, message us on WhatsApp.',
);
$nk_wa = 'https://wa.me/' . nk_info( 'wa' ) . '?text=' . rawurlencode( 'Hello Ndaki Pharmacy, I have a question.' );
?>
<section class="nk-faq"><h2>Frequently asked questions</h2><div>
<?php foreach ( $nk_faqs as $q => $a ) echo '<details><summary>' . esc_html( $q ) . '</summary><p>' . esc_html( $a ) . '</p></details>'; ?>
</div></section>
<?php
$nk_ld = array();
foreach ( $nk_faqs as $q => $a ) $nk_ld[] = array( '@type' => 'Question', 'name' => $q, 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $a ) );
echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $nk_ld ) ) . '</script>';
?>
<section class="nk-cta nk-matters"><span class="nk-plus"><i class="fa-solid fa-comments"></i></span><div><h2>Have a question? Talk to us.</h2></div>
  <a class="nk-btn nk-white" target="_blank" rel="noopener" href="https://wa.me/<?php echo nk_info( 'wa' ); ?>">Contact us</a></section>
</main>
<?php get_footer();