<?php
/**
 * Title: Home – Hero
 * Slug: sigharal-mubdiin/home-hero
 * Categories: sigharal
 * Description: Headline, subtitle, call to action and the paper robot illustration.
 *
 * @package Sigharal_Mubdiin
 */

$sm_img  = esc_url( get_template_directory_uri() . '/assets/img/brand/hero-robot.svg' );
$sm_shop = function_exists( 'wc_get_page_permalink' ) ? esc_url( wc_get_page_permalink( 'shop' ) ) : esc_url( home_url( '/shop/' ) );
?>
<!-- wp:group {"align":"full","className":"sm-hero","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull sm-hero"><!-- wp:columns {"verticalAlignment":"center","className":"sm-hero__cols"} -->
<div class="wp-block-columns are-vertically-aligned-center sm-hero__cols"><!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%"><!-- wp:paragraph {"className":"sm-eyebrow"} -->
<p class="sm-eyebrow">اقرأ · قُصّ · اطوِ · ابنِ!</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"sm-hero__title"} -->
<h1 class="wp-block-heading sm-hero__title">حوّل الورق إلى <mark class="sm-mark">اختراعات</mark> مذهلة!</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sm-hero__lead"} -->
<p class="sm-hero__lead">اكتشف كتباً تعليمية تساعد أطفالك على صناعة الروبوتات والمركبات والمجسمات ثلاثية الأبعاد بأنفسهم.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"sm-hero__ctas"} -->
<div class="wp-block-buttons sm-hero__ctas"><!-- wp:button {"className":"is-style-fill sm-btn-lg"} -->
<div class="wp-block-button is-style-fill sm-btn-lg"><a class="wp-block-button__link wp-element-button" href="<?php echo $sm_shop; // phpcs:ignore ?>">اكتشف الكتب</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline sm-btn-lg"} -->
<div class="wp-block-button is-style-outline sm-btn-lg"><a class="wp-block-button__link wp-element-button" href="#how-it-works">كيف تعمل؟</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:list {"className":"sm-hero__facts"} -->
<ul class="wp-block-list sm-hero__facts"><!-- wp:list-item -->
<li>للأعمار 6–12 سنة</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>قوالب قص دقيقة بالمليمتر</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>كتاب مطبوع يصلك أو PDF فوري</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"42%","className":"sm-hero__art"} -->
<div class="wp-block-column is-vertically-aligned-center sm-hero__art" style="flex-basis:42%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sm-hero__img"} -->
<figure class="wp-block-image size-full sm-hero__img"><img src="<?php echo $sm_img; // phpcs:ignore ?>" alt="روبوت ورقي ثلاثي الأبعاد مصنوع من الكرتون" width="450" height="510"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
