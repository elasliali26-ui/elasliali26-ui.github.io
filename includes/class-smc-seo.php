<?php
/**
 * Lightweight SEO: meta description, Open Graph/Twitter cards, Organization +
 * WebSite schema, hreflang-ready html. Switches itself off when Yoast SEO,
 * Rank Math, SEOPress or AIOSEO is active, to avoid duplicate tags.
 *
 * @package Sigharal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * SEO.
 */
class SMC_SEO {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'wp_head', array( __CLASS__, 'head' ), 3 );
		add_action( 'add_meta_boxes', array( __CLASS__, 'meta_box' ) );
		add_action( 'save_post', array( __CLASS__, 'save' ) );
		add_filter( 'wp_robots', array( __CLASS__, 'robots' ) );
		add_filter( 'pre_get_document_title', array( __CLASS__, 'title' ), 20 );
	}

	/**
	 * Is a full SEO plugin active?
	 *
	 * @return bool
	 */
	public static function seo_plugin_active() {
		return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
	}

	/**
	 * Description for the current request.
	 *
	 * @return string
	 */
	public static function description() {
		$desc = '';
		if ( is_singular() ) {
			$id   = get_queried_object_id();
			$desc = (string) get_post_meta( $id, '_sm_meta_desc', true );
			if ( ! $desc && 'product' === get_post_type( $id ) && function_exists( 'wc_get_product' ) ) {
				$p    = wc_get_product( $id );
				$desc = $p ? $p->get_short_description() : '';
			}
			if ( ! $desc ) {
				$desc = has_excerpt( $id ) ? get_the_excerpt( $id ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', $id ) ) ), 30, '…' );
			}
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$desc = term_description();
		}
		if ( ! $desc && ( is_front_page() || is_home() ) ) {
			$desc = get_bloginfo( 'description' );
		}
		$desc = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $desc ) ) );
		return mb_strlen( $desc ) > 160 ? mb_substr( $desc, 0, 157 ) . '…' : $desc;
	}

	/**
	 * Custom SEO title (meta title) for a page, post or product.
	 *
	 * @param string $title Title.
	 * @return string
	 */
	public static function title( $title ) {
		if ( self::seo_plugin_active() || ! is_singular() ) {
			return $title;
		}
		$custom = trim( (string) get_post_meta( get_queried_object_id(), '_sm_meta_title', true ) );
		return '' !== $custom ? $custom : $title;
	}

	/**
	 * Print tags.
	 */
	public static function head() {
		if ( self::seo_plugin_active() ) {
			return;
		}
		$desc  = self::description();
		$title = wp_get_document_title();
		$url   = is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
		$img   = '';
		if ( is_singular() && has_post_thumbnail() ) {
			$img = get_the_post_thumbnail_url( null, 'large' );
		} elseif ( is_tax( 'product_cat' ) ) {
			$thumb = (int) get_term_meta( get_queried_object_id(), 'thumbnail_id', true );
			$img   = $thumb ? wp_get_attachment_image_url( $thumb, 'large' ) : '';
		}
		if ( ! $img ) {
			$img = (string) get_option( 'smc_social_image', '' );
		}
		if ( $desc ) {
			echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		}
		$type = is_singular( 'product' ) ? 'product' : ( is_singular( 'post' ) ? 'article' : 'website' );
		$tags = array(
			'og:locale'      => determine_locale(),
			'og:site_name'   => get_bloginfo( 'name' ),
			'og:type'        => $type,
			'og:title'       => $title,
			'og:description' => $desc,
			'og:url'         => $url,
			'og:image'       => $img,
		);
		foreach ( $tags as $prop => $val ) {
			if ( $val ) {
				echo '<meta property="' . esc_attr( $prop ) . '" content="' . esc_attr( $val ) . '">' . "\n";
			}
		}
		echo '<meta name="twitter:card" content="' . ( $img ? 'summary_large_image' : 'summary' ) . '">' . "\n";

		if ( is_front_page() ) {
			$logo = has_custom_logo() ? wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' ) : get_template_directory_uri() . '/assets/img/brand/logo-mark.svg';
			$same = array_values( array_filter( array_map( static fn( $k ) => get_theme_mod( 'sm_' . $k ), array( 'facebook', 'instagram', 'youtube', 'tiktok', 'x' ) ) ) );
			$data = array(
				'@context' => 'https://schema.org',
				'@graph'   => array(
					array_filter(
						array(
							'@type'  => 'Organization',
							'@id'    => home_url( '/#organization' ),
							'name'   => get_bloginfo( 'name' ),
							'url'    => home_url( '/' ),
							'logo'   => $logo,
							'sameAs' => $same ? $same : null,
						)
					),
					array(
						'@type'           => 'WebSite',
						'@id'             => home_url( '/#website' ),
						'url'             => home_url( '/' ),
						'name'            => get_bloginfo( 'name' ),
						'inLanguage'      => get_bloginfo( 'language' ),
						'publisher'       => array( '@id' => home_url( '/#organization' ) ),
						'potentialAction' => array(
							'@type'       => 'SearchAction',
							'target'      => home_url( '/?s={search_term_string}&post_type=product' ),
							'query-input' => 'required name=search_term_string',
						),
					),
				),
			);
			echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
		}
	}

	/**
	 * Noindex thin/private pages (cart, checkout, account, internal search).
	 *
	 * @param array $robots Robots.
	 * @return array
	 */
	public static function robots( $robots ) {
		if ( self::seo_plugin_active() ) {
			return $robots;
		}
		if ( is_search() || ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}

	/**
	 * Meta description box.
	 */
	public static function meta_box() {
		if ( self::seo_plugin_active() ) {
			return;
		}
		foreach ( array( 'post', 'page', 'product' ) as $type ) {
			add_meta_box( 'sm_seo', __( 'Search engine title and description', 'sigharal-core' ), array( __CLASS__, 'render_box' ), $type, 'normal', 'low' );
		}
	}

	/**
	 * Render box.
	 *
	 * @param WP_Post $post Post.
	 */
	public static function render_box( $post ) {
		wp_nonce_field( 'sm_seo', 'sm_seo_nonce' );
		echo '<p><label for="sm_meta_title"><strong>' . esc_html__( 'SEO title', 'sigharal-core' ) . '</strong></label><input id="sm_meta_title" type="text" name="sm_meta_title" class="widefat" maxlength="70" value="' . esc_attr( get_post_meta( $post->ID, '_sm_meta_title', true ) ) . '"></p>';
		echo '<p class="description">' . esc_html__( 'Up to 60 characters. Leave empty to use the page title.', 'sigharal-core' ) . '</p>';
		echo '<p><label for="sm_meta_desc"><strong>' . esc_html__( 'Meta description', 'sigharal-core' ) . '</strong></label></p>';
		echo '<textarea id="sm_meta_desc" name="sm_meta_desc" rows="2" class="widefat" maxlength="170">' . esc_textarea( get_post_meta( $post->ID, '_sm_meta_desc', true ) ) . '</textarea>';
		echo '<p class="description">' . esc_html__( 'Up to 155 characters shown under the title in Google. Leave empty to use the excerpt or short description.', 'sigharal-core' ) . '</p>';
	}

	/**
	 * Save.
	 *
	 * @param int $post_id Post ID.
	 */
	public static function save( $post_id ) {
		if ( ! isset( $_POST['sm_seo_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sm_seo_nonce'] ), 'sm_seo' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		update_post_meta( $post_id, '_sm_meta_desc', sanitize_textarea_field( wp_unslash( $_POST['sm_meta_desc'] ?? '' ) ) );
		update_post_meta( $post_id, '_sm_meta_title', sanitize_text_field( wp_unslash( $_POST['sm_meta_title'] ?? '' ) ) );
	}
}
