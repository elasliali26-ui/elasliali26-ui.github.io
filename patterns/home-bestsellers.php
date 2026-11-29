<?php
/**
 * Title: Home – Best-selling books
 * Slug: sigharal-mubdiin/home-bestsellers
 * Categories: sigharal
 * Description: Product cards with price, rating, difficulty, age and add to cart.
 *
 * @package Sigharal_Mubdiin
 */

$sm_shop = function_exists( 'wc_get_page_permalink' ) ? esc_url( wc_get_page_permalink( 'shop' ) ) : esc_url( home_url( '/shop/' ) );
?>
<!-- wp:group {"align":"full","className":"sm-band sm-band--white","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull sm-band sm-band--white"><!-- wp:heading {"textAlign":"center","className":"sm-section-title"} -->
<h2 class="wp-block-heading has-text-align-center sm-section-title">الكتب الأكثر مبيعًا</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"sm-section-lead"} -->
<p class="has-text-align-center sm-section-lead">مشاريع اختارها الأهل والمعلمون، وكل كتاب فيه قوالب قص دقيقة وخطوات مصوّرة، بنسخة مطبوعة أو PDF.</p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[sm_products type="best" limit="4"]
<!-- /wp:shortcode -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo $sm_shop; // phpcs:ignore ?>">عرض كل الكتب</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
