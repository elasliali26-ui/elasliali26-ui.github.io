<?php
/**
 * Structured book/project data for products.
 *
 * Admin: a "Book details" tab in the Product data box.
 * Front: chips on product cards (age, difficulty, time), a quick-facts box,
 * a "Specifications" tab, an "Inside the book" preview tab, and schema.org data.
 *
 * Age and difficulty are global WooCommerce attributes (pa_age, pa_difficulty)
 * so they can be filtered, shown in layered-nav widgets and translated.
 *
 * @package Sigharal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Product fields.
 */
class SMC_Product_Fields {

	const AGE_TAX        = 'pa_age';
	const DIFFICULTY_TAX = 'pa_difficulty';

	/**
	 * Field definitions: key => [label, type, placeholder/help].
	 *
	 * @return array
	 */
	public static function fields() {
		return array(
			'_sm_isbn'          => array( __( 'ISBN', 'sigharal-core' ), 'text', __( '978-…  (leave empty if none)', 'sigharal-core' ) ),
			'_sm_age_min'       => array( __( 'Minimum age', 'sigharal-core' ), 'number', '6' ),
			'_sm_age_max'       => array( __( 'Maximum age', 'sigharal-core' ), 'number', '12' ),
			'_sm_assembly_time' => array( __( 'Estimated assembly time', 'sigharal-core' ), 'text', __( 'e.g. 2.5–3.5 hours (two sessions)', 'sigharal-core' ) ),
			'_sm_pages'         => array( __( 'Number of pages', 'sigharal-core' ), 'number', '28' ),
			'_sm_paper_size'    => array( __( 'Paper size', 'sigharal-core' ), 'text', 'A4' ),
			'_sm_paper_weight'  => array( __( 'Recommended paper thickness', 'sigharal-core' ), 'text', __( 'e.g. 220–250 gsm card', 'sigharal-core' ) ),
			'_sm_dimensions'    => array( __( 'Finished model dimensions', 'sigharal-core' ), 'text', __( 'e.g. 180 × 98 × 60 mm (H × W × D)', 'sigharal-core' ) ),
			'_sm_pieces'        => array( __( 'Number of pieces', 'sigharal-core' ), 'number', '25' ),
			'_sm_format'        => array( __( 'Format', 'sigharal-core' ), 'text', __( 'e.g. Printable PDF (A4)', 'sigharal-core' ) ),
			'_sm_language'      => array( __( 'Language', 'sigharal-core' ), 'text', __( 'e.g. Arabic', 'sigharal-core' ) ),
			'_sm_included'      => array( __( 'What’s included (one per line)', 'sigharal-core' ), 'textarea', '' ),
			'_sm_tools'         => array( __( 'Required tools (one per line)', 'sigharal-core' ), 'textarea', '' ),
			'_sm_materials'     => array( __( 'Materials needed (one per line)', 'sigharal-core' ), 'textarea', '' ),
			'_sm_objectives'    => array( __( 'Educational objectives (one per line)', 'sigharal-core' ), 'textarea', '' ),
			'_sm_preview_ids'   => array( __( 'Assembly instructions preview images', 'sigharal-core' ), 'images', __( 'Sample pages shown in the “Inside the book” tab.', 'sigharal-core' ) ),
			'_sm_sample_url'    => array( __( 'Free sample PDF (URL, optional)', 'sigharal-core' ), 'url', 'https://' ),
		);
	}

	/**
	 * Hooks.
	 */
	public static function init() {
		add_filter( 'woocommerce_product_data_tabs', array( __CLASS__, 'admin_tab' ) );
		add_action( 'woocommerce_product_data_panels', array( __CLASS__, 'admin_panel' ) );
		add_action( 'woocommerce_admin_process_product_object', array( __CLASS__, 'save' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_assets' ) );

		add_action( 'woocommerce_after_shop_loop_item_title', array( __CLASS__, 'loop_chips' ), 7 );
		add_action( 'woocommerce_single_product_summary', array( __CLASS__, 'quick_facts' ), 25 );
		add_filter( 'woocommerce_product_tabs', array( __CLASS__, 'front_tabs' ) );
		add_filter( 'woocommerce_structured_data_product', array( __CLASS__, 'schema' ), 10, 2 );
		add_filter( 'woocommerce_display_product_attributes', array( __CLASS__, 'hide_duplicate_attributes' ), 10, 2 );

		// Keep "Beginner / Intermediate / Advanced projects" categories in sync with the difficulty attribute.
		add_action( 'woocommerce_after_product_object_save', array( __CLASS__, 'sync_level_category' ) );
	}

	/* ------------------------------------------------------------------ admin */

	/**
	 * Add tab.
	 *
	 * @param array $tabs Tabs.
	 * @return array
	 */
	public static function admin_tab( $tabs ) {
		$tabs['sm_book'] = array(
			'label'    => __( 'Book details', 'sigharal-core' ),
			'target'   => 'sm_book_data',
			'class'    => array(),
			'priority' => 15,
		);
		return $tabs;
	}

	/**
	 * Panel markup.
	 */
	public static function admin_panel() {
		global $post;
		echo '<div id="sm_book_data" class="panel woocommerce_options_panel hidden">';
		echo '<p class="form-field"><em>' . esc_html__( 'Age range and difficulty are set in the Attributes tab (Age, Difficulty) so customers can filter by them.', 'sigharal-core' ) . '</em></p>';
		foreach ( self::fields() as $key => $f ) {
			list( $label, $type, $hint ) = $f;
			$value = get_post_meta( $post->ID, $key, true );
			switch ( $type ) {
				case 'textarea':
					woocommerce_wp_textarea_input( array( 'id' => $key, 'label' => $label, 'value' => $value, 'rows' => 4, 'style' => 'height:7em' ) );
					break;
				case 'images':
					$ids = array_filter( array_map( 'absint', explode( ',', (string) $value ) ) );
					echo '<div class="form-field sm-preview-field"><label>' . esc_html( $label ) . '</label>';
					echo '<input type="hidden" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( implode( ',', $ids ) ) . '">';
					echo '<ul class="sm-preview-thumbs">';
					foreach ( $ids as $id ) {
						echo '<li>' . wp_get_attachment_image( $id, array( 60, 60 ) ) . '</li>';
					}
					echo '</ul><button type="button" class="button sm-preview-pick" data-target="' . esc_attr( $key ) . '">' . esc_html__( 'Choose images', 'sigharal-core' ) . '</button>';
					echo ' <span class="description">' . esc_html( $hint ) . '</span></div>';
					break;
				default:
					woocommerce_wp_text_input(
						array(
							'id'                => $key,
							'label'             => $label,
							'value'             => $value,
							'placeholder'       => $hint,
							'type'              => 'number' === $type ? 'number' : ( 'url' === $type ? 'url' : 'text' ),
							'custom_attributes' => 'number' === $type ? array( 'min' => '0', 'step' => '1' ) : array(),
						)
					);
			}
		}
		echo '</div>';
	}

	/**
	 * Media picker for preview images.
	 *
	 * @param string $hook Hook.
	 */
	public static function admin_assets( $hook ) {
		$screen = get_current_screen();
		if ( ! $screen || 'product' !== $screen->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'smc-admin', SMC_URL . 'assets/admin.js', array( 'jquery' ), SMC_VERSION, true );
		wp_add_inline_style( 'woocommerce_admin_styles', '.sm-preview-thumbs{display:flex;gap:6px;flex-wrap:wrap;margin:6px 0}.sm-preview-thumbs img{width:60px;height:60px;object-fit:cover;border-radius:6px}.sm-preview-field{padding:5px 20px 5px 162px!important}' );
	}

	/**
	 * Save fields.
	 *
	 * @param WC_Product $product Product.
	 */
	public static function save( $product ) {
		// Nonce verified by WooCommerce before this action fires.
		foreach ( self::fields() as $key => $f ) {
			if ( ! isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
				continue;
			}
			$raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			switch ( $f[1] ) {
				case 'textarea':
					$val = sanitize_textarea_field( $raw );
					break;
				case 'number':
					$val = '' === trim( $raw ) ? '' : (string) absint( $raw );
					break;
				case 'url':
					$val = esc_url_raw( trim( $raw ) );
					break;
				case 'images':
					$val = implode( ',', array_filter( array_map( 'absint', explode( ',', $raw ) ) ) );
					break;
				default:
					$val = sanitize_text_field( $raw );
			}
			$product->update_meta_data( $key, $val );
		}
	}

	/* ------------------------------------------------------------------ data */

	/**
	 * Get a field value.
	 *
	 * @param WC_Product|int $product Product.
	 * @param string         $key     Meta key.
	 * @return string
	 */
	public static function get( $product, $key ) {
		$product = is_numeric( $product ) ? wc_get_product( $product ) : $product;
		if ( ! $product ) {
			return '';
		}
		$id = $product->is_type( 'variation' ) ? $product->get_parent_id() : $product->get_id();
		return (string) get_post_meta( $id, $key, true );
	}

	/**
	 * Attribute term names for a product.
	 *
	 * @param WC_Product $product Product.
	 * @param string     $tax     Taxonomy.
	 * @return string[]
	 */
	public static function terms( $product, $tax ) {
		$id    = $product->is_type( 'variation' ) ? $product->get_parent_id() : $product->get_id();
		$terms = taxonomy_exists( $tax ) ? wc_get_product_terms( $id, $tax, array( 'fields' => 'all' ) ) : array();
		return $terms ? $terms : array();
	}

	/**
	 * Human age text, e.g. "8–12 سنة".
	 *
	 * @param WC_Product $product Product.
	 * @return string
	 */
	public static function age_text( $product ) {
		$min = self::get( $product, '_sm_age_min' );
		$max = self::get( $product, '_sm_age_max' );
		if ( $min && $max ) {
			/* translators: 1: min age, 2: max age. */
			return sprintf( __( '%1$s–%2$s years', 'sigharal-core' ), number_format_i18n( (int) $min ), number_format_i18n( (int) $max ) );
		}
		$terms = self::terms( $product, self::AGE_TAX );
		if ( $terms ) {
			/* translators: %s: age range(s). */
			return sprintf( __( '%s years', 'sigharal-core' ), implode( '، ', wp_list_pluck( $terms, 'name' ) ) );
		}
		return '';
	}

	/**
	 * Difficulty: [label, level 1–3].
	 *
	 * @param WC_Product $product Product.
	 * @return array|null
	 */
	public static function difficulty( $product ) {
		$terms = self::terms( $product, self::DIFFICULTY_TAX );
		if ( ! $terms ) {
			return null;
		}
		$order = array( 'beginner' => 1, 'intermediate' => 2, 'advanced' => 3 );
		$best  = null;
		foreach ( $terms as $t ) {
			$lvl = $order[ $t->slug ] ?? 1;
			if ( ! $best || $lvl > $best[1] ) {
				$best = array( $t->name, $lvl, $t->slug );
			}
		}
		return $best;
	}

	/* ------------------------------------------------------------------ front */

	/**
	 * Chips on product cards: difficulty, age, assembly time.
	 */
	public static function loop_chips() {
		global $product;
		if ( ! $product ) {
			return;
		}
		$chips = '';
		$diff  = self::difficulty( $product );
		if ( $diff ) {
			$chips .= sprintf(
				'<span class="sm-chip sm-chip--level sm-chip--level-%1$d" title="%2$s"><span class="sm-dots" aria-hidden="true"><i></i><i></i><i></i></span>%3$s</span>',
				(int) $diff[1],
				esc_attr__( 'Difficulty', 'sigharal-core' ),
				esc_html( $diff[0] )
			);
		}
		$age = self::age_text( $product );
		if ( $age ) {
			$chips .= '<span class="sm-chip sm-chip--age" title="' . esc_attr__( 'Recommended age', 'sigharal-core' ) . '">' . smc_icon( 'child', 14 ) . esc_html( $age ) . '</span>';
		}
		if ( $chips ) {
			echo '<div class="sm-chips">' . $chips . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		}
	}

	/**
	 * Quick facts grid in the product summary.
	 */
	public static function quick_facts() {
		global $product;
		if ( ! $product ) {
			return;
		}
		$facts = array();
		$age   = self::age_text( $product );
		$diff  = self::difficulty( $product );
		if ( $age ) {
			$facts[] = array( 'child', __( 'Age', 'sigharal-core' ), $age );
		}
		if ( $diff ) {
			$facts[] = array( 'level', __( 'Difficulty', 'sigharal-core' ), $diff[0] );
		}
		$map = array(
			'_sm_assembly_time' => array( 'clock', __( 'Build time', 'sigharal-core' ) ),
			'_sm_pages'         => array( 'book', __( 'Pages', 'sigharal-core' ) ),
			'_sm_pieces'        => array( 'puzzle', __( 'Pieces', 'sigharal-core' ) ),
			'_sm_dimensions'    => array( 'ruler', __( 'Finished size', 'sigharal-core' ) ),
		);
		foreach ( $map as $key => $m ) {
			$v = self::get( $product, $key );
			if ( '' !== $v ) {
				$facts[] = array( $m[0], $m[1], is_numeric( $v ) ? number_format_i18n( (int) $v ) : $v );
			}
		}
		if ( ! $facts ) {
			return;
		}
		echo '<ul class="sm-quick-facts">';
		foreach ( $facts as $f ) {
			printf(
				'<li>%1$s<span class="sm-quick-facts__label">%2$s</span><strong class="sm-quick-facts__value">%3$s</strong></li>',
				smc_icon( $f[0], 20 ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				esc_html( $f[1] ),
				esc_html( $f[2] )
			);
		}
		echo '</ul>';
	}

	/**
	 * Product page tabs.
	 *
	 * @param array $tabs Tabs.
	 * @return array
	 */
	public static function front_tabs( $tabs ) {
		global $product;
		if ( ! $product ) {
			return $tabs;
		}
		$tabs['sm_specs'] = array(
			'title'    => __( 'Specifications', 'sigharal-core' ),
			'priority' => 15,
			'callback' => array( __CLASS__, 'render_specs_tab' ),
		);
		if ( self::get( $product, '_sm_objectives' ) ) {
			$tabs['sm_learning'] = array(
				'title'    => __( 'What your child learns', 'sigharal-core' ),
				'priority' => 16,
				'callback' => array( __CLASS__, 'render_learning_tab' ),
			);
		}
		if ( self::get( $product, '_sm_preview_ids' ) || self::get( $product, '_sm_sample_url' ) ) {
			$tabs['sm_preview'] = array(
				'title'    => __( 'Inside the book', 'sigharal-core' ),
				'priority' => 17,
				'callback' => array( __CLASS__, 'render_preview_tab' ),
			);
		}
		// Age and difficulty already appear in our specs table.
		unset( $tabs['additional_information'] );
		return $tabs;
	}

	/**
	 * Specs table.
	 */
	public static function render_specs_tab() {
		global $product;
		$rows = array();
		$age  = self::age_text( $product );
		$diff = self::difficulty( $product );
		if ( $age ) {
			$rows[ __( 'Recommended age', 'sigharal-core' ) ] = esc_html( $age );
		}
		if ( $diff ) {
			$rows[ __( 'Difficulty', 'sigharal-core' ) ] = esc_html( $diff[0] );
		}
		$simple = array(
			'_sm_assembly_time' => __( 'Estimated assembly time', 'sigharal-core' ),
			'_sm_pages'         => __( 'Number of pages', 'sigharal-core' ),
			'_sm_paper_size'    => __( 'Paper size', 'sigharal-core' ),
			'_sm_paper_weight'  => __( 'Recommended paper thickness', 'sigharal-core' ),
			'_sm_dimensions'    => __( 'Finished model dimensions', 'sigharal-core' ),
			'_sm_pieces'        => __( 'Number of pieces', 'sigharal-core' ),
			'_sm_format'        => __( 'Format', 'sigharal-core' ),
			'_sm_language'      => __( 'Language', 'sigharal-core' ),
		);
		foreach ( $simple as $key => $label ) {
			$v = self::get( $product, $key );
			if ( '' !== $v ) {
				$rows[ $label ] = esc_html( is_numeric( $v ) ? number_format_i18n( (int) $v ) : $v );
			}
		}
		foreach ( array( '_sm_tools' => __( 'Required tools', 'sigharal-core' ), '_sm_materials' => __( 'Materials needed', 'sigharal-core' ) ) as $key => $label ) {
			$lines = smc_lines( self::get( $product, $key ) );
			if ( $lines ) {
				$rows[ $label ] = '<ul class="sm-spec-list"><li>' . implode( '</li><li>', array_map( 'esc_html', $lines ) ) . '</li></ul>';
			}
		}
		if ( $product->get_sku() ) {
			$rows[ __( 'SKU', 'sigharal-core' ) ] = esc_html( $product->get_sku() );
		}
		$isbn = self::get( $product, '_sm_isbn' );
		if ( $isbn ) {
			$rows['ISBN'] = '<span dir="ltr">' . esc_html( $isbn ) . '</span>';
		}
		echo '<h2>' . esc_html__( 'Specifications', 'sigharal-core' ) . '</h2><table class="sm-specs shop_attributes"><tbody>';
		foreach ( $rows as $label => $html ) {
			echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . wp_kses_post( $html ) . '</td></tr>';
		}
		echo '</tbody></table>';
	}

	/**
	 * Learning objectives.
	 */
	public static function render_learning_tab() {
		global $product;
		$lines = smc_lines( self::get( $product, '_sm_objectives' ) );
		echo '<h2>' . esc_html__( 'What your child learns', 'sigharal-core' ) . '</h2><ul class="sm-objectives">';
		foreach ( $lines as $l ) {
			echo '<li>' . smc_icon( 'check', 18 ) . '<span>' . esc_html( $l ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</ul>';
	}

	/**
	 * Preview gallery.
	 */
	public static function render_preview_tab() {
		global $product;
		$ids = array_filter( array_map( 'absint', explode( ',', self::get( $product, '_sm_preview_ids' ) ) ) );
		echo '<h2>' . esc_html__( 'Inside the book', 'sigharal-core' ) . '</h2>';
		if ( $ids ) {
			echo '<div class="sm-preview-grid">';
			foreach ( $ids as $id ) {
				$full = wp_get_attachment_image_url( $id, 'full' );
				$cap  = wp_get_attachment_caption( $id );
				echo '<figure><a href="' . esc_url( $full ) . '" target="_blank" rel="noopener">' . wp_get_attachment_image( $id, 'medium_large', false, array( 'loading' => 'lazy' ) ) . '</a>';
				if ( $cap ) {
					echo '<figcaption>' . esc_html( $cap ) . '</figcaption>';
				}
				echo '</figure>';
			}
			echo '</div>';
		}
		$sample = self::get( $product, '_sm_sample_url' );
		if ( $sample ) {
			echo '<p><a class="button sm-btn sm-btn--outline" href="' . esc_url( $sample ) . '" target="_blank" rel="noopener">' . smc_icon( 'download', 18 ) . esc_html__( 'Download a free sample', 'sigharal-core' ) . '</a></p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}

	/**
	 * Hide age/difficulty from the generic attributes table (shown in specs).
	 *
	 * @param array      $attrs   Attributes.
	 * @param WC_Product $product Product.
	 * @return array
	 */
	public static function hide_duplicate_attributes( $attrs, $product ) {
		unset( $attrs[ 'attribute_' . self::AGE_TAX ], $attrs[ 'attribute_' . self::DIFFICULTY_TAX ] );
		return $attrs;
	}

	/**
	 * schema.org additions: ISBN, audience age, page count, additional properties.
	 *
	 * @param array      $markup  Markup.
	 * @param WC_Product $product Product.
	 * @return array
	 */
	public static function schema( $markup, $product ) {
		$isbn = preg_replace( '/[^0-9X]/', '', strtoupper( self::get( $product, '_sm_isbn' ) ) );
		if ( 13 === strlen( $isbn ) ) {
			$markup['gtin13'] = $isbn;
			$markup['isbn']   = $isbn;
		}
		$min = (int) self::get( $product, '_sm_age_min' );
		$max = (int) self::get( $product, '_sm_age_max' );
		if ( $min || $max ) {
			$markup['audience'] = array_filter(
				array(
					'@type'          => 'PeopleAudience',
					'suggestedMinAge' => $min ? $min : null,
					'suggestedMaxAge' => $max ? $max : null,
				)
			);
		}
		$props = array();
		$diff  = self::difficulty( $product );
		if ( $diff ) {
			$props[] = array( '@type' => 'PropertyValue', 'name' => __( 'Difficulty', 'sigharal-core' ), 'value' => $diff[0] );
		}
		foreach ( array( '_sm_pages' => __( 'Number of pages', 'sigharal-core' ), '_sm_pieces' => __( 'Number of pieces', 'sigharal-core' ), '_sm_assembly_time' => __( 'Estimated assembly time', 'sigharal-core' ), '_sm_dimensions' => __( 'Finished model dimensions', 'sigharal-core' ) ) as $key => $label ) {
			$v = self::get( $product, $key );
			if ( '' !== $v ) {
				$props[] = array( '@type' => 'PropertyValue', 'name' => $label, 'value' => $v );
			}
		}
		if ( $props ) {
			$markup['additionalProperty'] = $props;
		}
		return $markup;
	}

	/**
	 * Put the product in the matching level category (Beginner/Intermediate/Advanced projects).
	 *
	 * @param WC_Product $product Product.
	 */
	public static function sync_level_category( $product ) {
		static $running = false;
		if ( $running || $product->is_type( 'variation' ) ) {
			return;
		}
		$levels = array( 'beginner', 'intermediate', 'advanced' );
		$want   = array();
		foreach ( self::terms( $product, self::DIFFICULTY_TAX ) as $t ) {
			if ( in_array( $t->slug, $levels, true ) ) {
				$want[] = $t->slug;
			}
		}
		$level_cat_ids = array();
		$want_ids      = array();
		foreach ( $levels as $slug ) {
			$cat = get_term_by( 'slug', $slug, 'product_cat' );
			if ( $cat ) {
				$level_cat_ids[] = (int) $cat->term_id;
				if ( in_array( $slug, $want, true ) ) {
					$want_ids[] = (int) $cat->term_id;
				}
			}
		}
		if ( ! $level_cat_ids || ! $want_ids ) {
			return;
		}
		$current = array_map( 'intval', $product->get_category_ids() );
		$next    = array_values( array_unique( array_merge( array_diff( $current, $level_cat_ids ), $want_ids ) ) );
		sort( $current );
		sort( $next );
		if ( $current !== $next ) {
			$running = true;
			$product->set_category_ids( $next );
			$product->save();
			$running = false;
		}
	}
}
