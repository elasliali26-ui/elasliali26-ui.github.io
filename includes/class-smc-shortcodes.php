<?php
/**
 * Shortcodes used by pages and homepage patterns. Each works in a Shortcode
 * block, so sections stay editable in the block editor.
 *
 *  [sm_products type="best|new|sale|featured|all" limit="4" columns="4" category="slug" paginate="no"]
 *  [sm_categories limit="10" include="slug,slug"]
 *  [sm_faq group="home" limit="0"]
 *  [sm_testimonials limit="3"]
 *  [sm_reviews per_page="10"]
 *  [sm_newsletter]  (see SMC_Newsletter)
 *  [sm_contact_form] (see SMC_Contact)
 *
 * @package Sigharal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shortcodes.
 */
class SMC_Shortcodes {

	/**
	 * FAQ items printed on this request (for one FAQPage schema block).
	 *
	 * @var array
	 */
	private static $faq_schema = array();

	/**
	 * Hooks.
	 */
	public static function init() {
		add_shortcode( 'sm_products', array( __CLASS__, 'products' ) );
		add_shortcode( 'sm_categories', array( __CLASS__, 'categories' ) );
		add_shortcode( 'sm_faq', array( __CLASS__, 'faq' ) );
		add_shortcode( 'sm_testimonials', array( __CLASS__, 'testimonials' ) );
		add_shortcode( 'sm_reviews', array( __CLASS__, 'reviews' ) );
		add_action( 'wp_footer', array( __CLASS__, 'print_faq_schema' ), 5 );
	}

	/**
	 * Product grid.
	 *
	 * @param array $atts Attributes.
	 * @return string
	 */
	public static function products( $atts ) {
		$a    = shortcode_atts(
			array(
				'type'     => 'all',
				'limit'    => 4,
				'columns'  => 4,
				'category' => '',
				'paginate' => 'no',
			),
			$atts,
			'sm_products'
		);
		$args = array(
			'limit'    => (int) $a['limit'],
			'columns'  => (int) $a['columns'],
			'category' => sanitize_text_field( $a['category'] ),
			'paginate' => 'yes' === $a['paginate'],
			'cache'    => false,
		);
		$type = 'products';
		switch ( $a['type'] ) {
			case 'best':
				$type                 = 'best_selling_products';
				$args['best_selling'] = true;
				break;
			case 'new':
				$args['orderby'] = 'date';
				$args['order']   = 'DESC';
				break;
			case 'sale':
				$type            = 'sale_products';
				$args['on_sale'] = true;
				break;
			case 'featured':
				$type               = 'featured_products';
				$args['visibility'] = 'featured';
				break;
			default:
				$args['orderby'] = 'menu_order title';
				$args['order']   = 'ASC';
		}
		$sc   = new WC_Shortcode_Products( $args, $type );
		$html = $sc->get_content();
		if ( false === strpos( $html, 'class="product' ) && false === strpos( $html, 'product type-product' ) ) {
			$msg = 'sale' === $a['type']
				? __( 'No special offers right now. Join our newsletter to be the first to hear about the next one.', 'sigharal-core' )
				: __( 'New books are on the way. Check back soon!', 'sigharal-core' );
			return '<div class="sm-empty-state">' . smc_icon( 'gift', 32 ) . '<p>' . esc_html( $msg ) . '</p></div>';
		}
		return '<div class="sm-products sm-products--' . esc_attr( $a['type'] ) . '">' . $html . '</div>';
	}

	/**
	 * Illustrated category cards.
	 *
	 * @param array $atts Attributes.
	 * @return string
	 */
	public static function categories( $atts ) {
		$a     = shortcode_atts( array( 'limit' => 10, 'include' => '' ), $atts, 'sm_categories' );
		$args  = array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'parent'     => 0,
			'orderby'    => 'name',
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		);
		if ( $a['include'] ) {
			$args['slug'] = array_map( 'sanitize_title', explode( ',', $a['include'] ) );
		}
		$terms = get_terms( $args );
		if ( is_wp_error( $terms ) || ! $terms ) {
			return '';
		}
		// Respect the drag-and-drop order from Products → Categories.
		usort( $terms, static fn( $x, $y ) => (int) get_term_meta( $x->term_id, 'order', true ) <=> (int) get_term_meta( $y->term_id, 'order', true ) );
		if ( ! $a['include'] ) {
			$terms = array_slice( $terms, 0, max( 1, (int) $a['limit'] ) );
		}
		$out = '<ul class="sm-cat-grid">';
		foreach ( $terms as $t ) {
			$thumb = (int) get_term_meta( $t->term_id, 'thumbnail_id', true );
			$img   = $thumb ? wp_get_attachment_image( $thumb, 'medium', false, array( 'loading' => 'lazy', 'alt' => '' ) ) : '';
			if ( ! $img ) {
				$fallback = get_template_directory() . '/assets/img/categories/' . $t->slug . '.svg';
				if ( file_exists( $fallback ) ) {
					$img = '<img src="' . esc_url( get_template_directory_uri() . '/assets/img/categories/' . $t->slug . '.svg' ) . '" alt="" loading="lazy" width="200" height="200">';
				}
			}
			if ( $t->count ) {
				/* translators: %s: number of books. */
				$count = sprintf( _n( '%s book', '%s books', $t->count, 'sigharal-core' ), number_format_i18n( $t->count ) );
			} else {
				$count = __( 'Coming soon', 'sigharal-core' );
			}
			$out .= sprintf(
				'<li class="sm-cat-card%5$s"><a href="%1$s"><span class="sm-cat-card__art">%2$s</span><span class="sm-cat-card__name">%3$s</span><span class="sm-cat-card__count">%4$s</span></a></li>',
				esc_url( get_term_link( $t ) ),
				$img,
				esc_html( $t->name ),
				esc_html( $count ),
				$t->count ? '' : ' is-soon'
			);
		}
		$out .= '</ul>';
		return $out;
	}

	/**
	 * FAQ accordion (+ FAQPage schema).
	 *
	 * @param array $atts Attributes.
	 * @return string
	 */
	public static function faq( $atts ) {
		$a    = shortcode_atts( array( 'group' => '', 'limit' => 0 ), $atts, 'sm_faq' );
		$args = array(
			'post_type'      => 'sm_faq',
			'post_status'    => 'publish',
			'posts_per_page' => $a['limit'] ? (int) $a['limit'] : 100,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
			'no_found_rows'  => true,
		);
		if ( $a['group'] ) {
			$args['tax_query'] = array( array( 'taxonomy' => 'sm_faq_group', 'field' => 'slug', 'terms' => sanitize_title( $a['group'] ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		}
		$q = new WP_Query( $args );
		if ( ! $q->have_posts() ) {
			return '';
		}
		$out = '<div class="sm-faq">';
		foreach ( $q->posts as $p ) {
			$answer = apply_filters( 'the_content', $p->post_content ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- core hook.
			$out   .= '<details class="sm-faq__item"><summary class="sm-faq__q">' . esc_html( get_the_title( $p ) ) . '</summary><div class="sm-faq__a">' . wp_kses_post( $answer ) . '</div></details>';
			self::$faq_schema[ $p->ID ] = array(
				'@type'          => 'Question',
				'name'           => wp_strip_all_tags( get_the_title( $p ) ),
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $answer ) ),
			);
		}
		$out .= '</div>';
		return $out;
	}

	/**
	 * FAQPage JSON-LD once per page.
	 */
	public static function print_faq_schema() {
		if ( ! self::$faq_schema ) {
			return;
		}
		$data = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => array_values( self::$faq_schema ),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}

	/**
	 * Testimonials (published testimonials, else 4–5★ product reviews).
	 *
	 * @param array $atts Attributes.
	 * @return string
	 */
	public static function testimonials( $atts ) {
		$a     = shortcode_atts( array( 'limit' => 3 ), $atts, 'sm_testimonials' );
		$items = array();
		$posts = get_posts(
			array(
				'post_type'      => 'sm_testimonial',
				'post_status'    => 'publish',
				'posts_per_page' => (int) $a['limit'],
			)
		);
		foreach ( $posts as $p ) {
			$items[] = array(
				'text'   => wp_strip_all_tags( $p->post_content ),
				'name'   => get_the_title( $p ),
				'role'   => get_post_meta( $p->ID, '_sm_role', true ),
				'rating' => (int) get_post_meta( $p->ID, '_sm_rating', true ),
				'img'    => get_the_post_thumbnail( $p, 'thumbnail', array( 'class' => 'sm-quote__avatar', 'loading' => 'lazy' ) ),
			);
		}
		if ( count( $items ) < (int) $a['limit'] ) {
			foreach ( self::review_comments( (int) $a['limit'] - count( $items ), 4 ) as $c ) {
				$items[] = array(
					'text'   => wp_strip_all_tags( $c->comment_content ),
					'name'   => $c->comment_author,
					/* translators: %s: product name. */
					'role'   => sprintf( __( 'Review of %s', 'sigharal-core' ), get_the_title( $c->comment_post_ID ) ),
					'rating' => (int) get_comment_meta( $c->comment_ID, 'rating', true ),
					'img'    => '',
				);
			}
		}
		if ( ! $items ) {
			$link = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
			return '<div class="sm-empty-state">' . smc_icon( 'heart', 32 ) . '<p>' . esc_html__( 'We are a new store and our first families are building right now. After your child builds a model, share your experience in a product review — it helps other parents choose.', 'sigharal-core' ) . '</p><a class="sm-btn sm-btn--outline" href="' . esc_url( $link ) . '">' . esc_html__( 'Browse the books', 'sigharal-core' ) . '</a></div>';
		}
		$out = '<div class="sm-quotes">';
		foreach ( $items as $it ) {
			$out .= '<figure class="sm-quote">' . self::stars( $it['rating'] ) . '<blockquote>' . esc_html( wp_trim_words( $it['text'], 50 ) ) . '</blockquote><figcaption>' . $it['img'] . '<span><strong>' . esc_html( $it['name'] ) . '</strong>' . ( $it['role'] ? '<small>' . esc_html( $it['role'] ) . '</small>' : '' ) . '</span></figcaption></figure>';
		}
		return $out . '</div>';
	}

	/**
	 * All product reviews with average rating (Customer Reviews page).
	 *
	 * @param array $atts Attributes.
	 * @return string
	 */
	public static function reviews( $atts ) {
		$a        = shortcode_atts( array( 'per_page' => 10 ), $atts, 'sm_reviews' );
		$per_page = max( 1, (int) $a['per_page'] );
		$paged    = max( 1, absint( $_GET['rp'] ?? 1 ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only pagination.
		$base     = array(
			'post_type' => 'product',
			'status'    => 'approve',
			'type'      => 'review',
		);
		$total    = (int) get_comments( array_merge( $base, array( 'count' => true ) ) );
		if ( ! $total ) {
			return ''; // The page shows testimonials / the empty state above.
		}
		$comments = get_comments( array_merge( $base, array( 'number' => $per_page, 'offset' => ( $paged - 1 ) * $per_page ) ) );
		global $wpdb;
		$avg = (float) $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			"SELECT AVG(cm.meta_value) FROM {$wpdb->commentmeta} cm JOIN {$wpdb->comments} c ON c.comment_ID = cm.comment_id JOIN {$wpdb->posts} p ON p.ID = c.comment_post_ID WHERE cm.meta_key = 'rating' AND c.comment_approved = '1' AND p.post_type = 'product'"
		);
		/* translators: 1: average rating, 2: number of reviews. */
		$out  = '<div class="sm-reviews-summary">' . self::stars( (int) round( $avg ) ) . '<p>' . esc_html( sprintf( __( 'Rated %1$s out of 5 from %2$s reviews', 'sigharal-core' ), number_format_i18n( $avg, 1 ), number_format_i18n( $total ) ) ) . '</p></div>';
		$out .= '<ol class="sm-reviews">';
		foreach ( $comments as $c ) {
			$verified = function_exists( 'wc_review_is_from_verified_owner' ) && wc_review_is_from_verified_owner( $c->comment_ID );
			$out     .= '<li class="sm-review">' . self::stars( (int) get_comment_meta( $c->comment_ID, 'rating', true ) )
				. '<p class="sm-review__meta"><strong>' . esc_html( $c->comment_author ) . '</strong>'
				. ( $verified ? ' <span class="sm-chip sm-chip--ok">' . esc_html__( 'Verified buyer', 'sigharal-core' ) . '</span>' : '' )
				. ' · <a href="' . esc_url( get_permalink( $c->comment_post_ID ) ) . '">' . esc_html( get_the_title( $c->comment_post_ID ) ) . '</a>'
				. ' · <time>' . esc_html( get_comment_date( '', $c ) ) . '</time></p>'
				. '<div class="sm-review__text">' . wpautop( esc_html( $c->comment_content ) ) . '</div></li>';
		}
		$out  .= '</ol>';
		$pages = (int) ceil( $total / $per_page );
		if ( $pages > 1 ) {
			$out .= '<nav class="sm-pager">' . paginate_links(
				array(
					'base'    => add_query_arg( 'rp', '%#%' ),
					'format'  => '',
					'current' => $paged,
					'total'   => $pages,
				)
			) . '</nav>';
		}
		return $out;
	}

	/**
	 * Approved product reviews with a minimum rating.
	 *
	 * @param int $limit      Limit.
	 * @param int $min_rating Min rating.
	 * @return WP_Comment[]
	 */
	private static function review_comments( $limit, $min_rating ) {
		if ( $limit < 1 ) {
			return array();
		}
		return get_comments(
			array(
				'post_type'  => 'product',
				'status'     => 'approve',
				'type'       => 'review',
				'number'     => $limit,
				'meta_query' => array( array( 'key' => 'rating', 'value' => $min_rating, 'compare' => '>=', 'type' => 'NUMERIC' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			)
		);
	}

	/**
	 * Star rating markup.
	 *
	 * @param int $rating 0–5.
	 * @return string
	 */
	public static function stars( $rating ) {
		$rating = max( 0, min( 5, (int) $rating ) );
		if ( ! $rating ) {
			return '';
		}
		/* translators: %d: rating. */
		$label = sprintf( __( 'Rated %d out of 5', 'sigharal-core' ), $rating );
		return '<span class="sm-stars" role="img" aria-label="' . esc_attr( $label ) . '">' . str_repeat( '<i class="on">★</i>', $rating ) . str_repeat( '<i>★</i>', 5 - $rating ) . '</span>';
	}
}
