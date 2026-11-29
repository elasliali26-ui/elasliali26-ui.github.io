<?php
/**
 * Title: Home – Featured projects gallery
 * Slug: sigharal-mubdiin/home-gallery
 * Categories: sigharal
 * Description: A gallery of pages and models from inside the books.
 *
 * @package Sigharal_Mubdiin
 */

$sm_base = esc_url( get_template_directory_uri() . '/assets/img/projects/' );
$sm_imgs = array(
	'04_finished_views.jpg'     => 'الروبوت الورقي من أربع زوايا',
	'09_mechanisms.jpg'         => 'كيف تعمل آلية الرأس الدوّار والذراعين',
	'16_exploded.jpg'           => 'منظر مفكك لقطع الروبوت',
	'17_assembly_steps_1-2.jpg' => 'خطوات تجميع مصوّرة',
	'11_template_T1_torso.jpg'  => 'قالب قص دقيق بالمليمتر',
	'26_challenge.jpg'          => 'تحدي: هل تستطيع تحسين اختراعك؟',
);
?>
<!-- wp:group {"align":"full","className":"sm-band sm-band--white","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull sm-band sm-band--white"><!-- wp:heading {"textAlign":"center","className":"sm-section-title"} -->
<h2 class="wp-block-heading has-text-align-center sm-section-title">مشاريع مميزة من داخل الكتب</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"sm-section-lead"} -->
<p class="has-text-align-center sm-section-lead">رسومات هندسية حقيقية وقوالب دقيقة وخطوات واضحة، صُممت ليبني الطفل نموذجًا يعمل فعلًا.</p>
<!-- /wp:paragraph -->

<!-- wp:gallery {"columns":3,"linkTo":"none","className":"sm-gallery"} -->
<figure class="wp-block-gallery has-nested-images columns-3 is-cropped sm-gallery">
<?php foreach ( $sm_imgs as $sm_file => $sm_alt ) : ?>
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $sm_base . $sm_file; // phpcs:ignore ?>" alt="<?php echo esc_attr( $sm_alt ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html( $sm_alt ); ?></figcaption></figure>
<!-- /wp:image -->
<?php endforeach; ?>
</figure>
<!-- /wp:gallery --></div>
<!-- /wp:group -->
