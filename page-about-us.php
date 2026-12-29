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
  <div><span class="nk-pill">Care Beyond Medicine</span><h1>About Ndaki Pharmacy</h1><p>Your pharmacy in Nairobi for genuine medicines and friendly advice.</p></div>
</section>
<section class="nk-story">
  <div><h2>Who we are</h2>
    <p>Ndaki Pharmacy serves individuals and families in Nairobi, Kenya with medicines, vitamins, supplements and skincare products.</p>
    <p>We want every visit, in person or online, to leave you clear about what you are taking and how to use it safely.</p>
    <a class="nk-btn" href="<?php echo nk_shop(); ?>">Visit our shop</a></div>
  <img src="<?php echo nk_img( 'pharmacare_healthcare_banner.webp' ); ?>" alt="Pharmacist at Ndaki Pharmacy" loading="lazy">
</section>
<section><h2>What we do</h2><div class="nk-grid">
  <?php foreach ( array( array( 'pills', 'Medicines', 'Genuine medicines and health products.' ), array( 'file-prescription', 'Prescriptions', 'Send us your prescription and we will guide you.' ), array( 'user-doctor', 'Advice', 'Ask our team how to use medicines safely.' ), array( 'truck-fast', 'Delivery', 'Get your order brought to you.' ) ) as $r ) echo '<div class="nk-tile"><i class="fa-solid fa-' . $r[0] . '"></i><h3>' . $r[1] . '</h3><p>' . $r[2] . '</p></div>'; ?>
</div></section>
<section class="nk-duo">
  <div><i class="fa-solid fa-bullseye"></i><h2>Our mission</h2><p>To make safe, genuine medicines and clear health advice easy to reach.</p></div>
  <div><i class="fa-solid fa-hand-holding-heart"></i><h2>Our promise</h2><p>Care Beyond Medicine: we listen, we explain and we put your health first.</p></div>
</section>
<section class="nk-cta nk-matters"><span class="nk-plus"><i class="fa-solid fa-comments"></i></span><div><h2>Have a question? Talk to us.</h2></div>
  <a class="nk-btn nk-white" href="<?php echo nk_url( 'contact' ); ?>">Contact us</a></section>
</main>
<?php get_footer();