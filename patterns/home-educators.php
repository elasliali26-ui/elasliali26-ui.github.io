<?php
/**
 * Title: Home – Schools and teachers
 * Slug: sigharal-mubdiin/home-educators
 * Categories: sigharal
 * Description: Call to action for schools, teachers and homeschooling families.
 *
 * @package Sigharal_Mubdiin
 */

$sm_contact = esc_url( home_url( '/contact/' ) );
?>
<!-- wp:group {"align":"full","className":"sm-band sm-band--white","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull sm-band sm-band--white"><!-- wp:group {"className":"sm-educators","layout":{"type":"constrained"}} -->
<div class="wp-block-group sm-educators"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"65%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:65%"><!-- wp:heading {"className":"sm-section-title"} -->
<h2 class="wp-block-heading sm-section-title">للمدارس والمعلمين والتعليم المنزلي</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>مشاريع STEM للأطفال جاهزة للحصة: أهداف تعليمية واضحة، وقوالب قص دقيقة، وخطوات مصوّرة تجعل صناعة الأشياء بالورق درسًا في الهندسة. للطلبات الكبيرة من النسخ المطبوعة أو الاستخدام داخل الفصل، تواصل معنا لنتفق على ما يناسب مدرستك.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"35%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:35%"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo $sm_contact; // phpcs:ignore ?>">اطلب عرض سعر للمدرسة</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
