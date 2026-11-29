<?php
/**
 * Content types: Testimonials, FAQ (+ groups), Contact messages.
 *
 * @package Sigharal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers custom post types.
 */
class SMC_Content_Types {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'meta_boxes' ) );
		add_action( 'save_post_sm_testimonial', array( __CLASS__, 'save_testimonial' ) );
		add_filter( 'manage_sm_message_posts_columns', array( __CLASS__, 'message_columns' ) );
		add_action( 'manage_sm_message_posts_custom_column', array( __CLASS__, 'message_column' ), 10, 2 );
	}

	/**
	 * Flush rewrite rules on activation.
	 */
	public static function activate() {
		self::register();
		flush_rewrite_rules();
	}

	/**
	 * Register types and taxonomy.
	 */
	public static function register() {
		register_post_type(
			'sm_testimonial',
			array(
				'labels'        => array(
					'name'          => __( 'Testimonials', 'sigharal-core' ),
					'singular_name' => __( 'Testimonial', 'sigharal-core' ),
					'add_new_item'  => __( 'Add testimonial', 'sigharal-core' ),
					'edit_item'     => __( 'Edit testimonial', 'sigharal-core' ),
				),
				'public'        => false,
				'show_ui'       => true,
				'show_in_rest'  => true,
				'menu_icon'     => 'dashicons-format-quote',
				'menu_position' => 56,
				'supports'      => array( 'title', 'editor', 'thumbnail' ),
			)
		);

		register_post_type(
			'sm_faq',
			array(
				'labels'        => array(
					'name'          => __( 'FAQ', 'sigharal-core' ),
					'singular_name' => __( 'Question', 'sigharal-core' ),
					'add_new_item'  => __( 'Add question', 'sigharal-core' ),
					'edit_item'     => __( 'Edit question', 'sigharal-core' ),
				),
				'public'        => false,
				'show_ui'       => true,
				'show_in_rest'  => true,
				'menu_icon'     => 'dashicons-editor-help',
				'menu_position' => 57,
				'supports'      => array( 'title', 'editor', 'page-attributes' ),
			)
		);

		register_taxonomy(
			'sm_faq_group',
			'sm_faq',
			array(
				'labels'            => array(
					'name'          => __( 'FAQ groups', 'sigharal-core' ),
					'singular_name' => __( 'FAQ group', 'sigharal-core' ),
				),
				'public'            => false,
				'show_ui'           => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'hierarchical'      => true,
			)
		);

		register_post_type(
			'sm_message',
			array(
				'labels'          => array(
					'name'          => __( 'Contact messages', 'sigharal-core' ),
					'singular_name' => __( 'Contact message', 'sigharal-core' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => 'woocommerce',
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
				'supports'        => array( 'title', 'editor' ),
			)
		);
	}

	/**
	 * Testimonial meta box.
	 */
	public static function meta_boxes() {
		add_meta_box( 'sm_testimonial_meta', __( 'Testimonial details', 'sigharal-core' ), array( __CLASS__, 'testimonial_box' ), 'sm_testimonial', 'side' );
	}

	/**
	 * Render testimonial box.
	 *
	 * @param WP_Post $post Post.
	 */
	public static function testimonial_box( $post ) {
		wp_nonce_field( 'sm_testimonial', 'sm_testimonial_nonce' );
		$role   = get_post_meta( $post->ID, '_sm_role', true );
		$rating = (int) get_post_meta( $post->ID, '_sm_rating', true );
		echo '<p><label>' . esc_html__( 'Role (e.g. Mother of Omar, 9)', 'sigharal-core' ) . '<br><input type="text" class="widefat" name="sm_role" value="' . esc_attr( $role ) . '"></label></p>';
		echo '<p><label>' . esc_html__( 'Rating (1–5)', 'sigharal-core' ) . '<br><input type="number" min="1" max="5" name="sm_rating" value="' . esc_attr( $rating ? $rating : 5 ) . '"></label></p>';
		echo '<p class="description">' . esc_html__( 'Publish only real feedback you have permission to share. Title = customer name, content = their words.', 'sigharal-core' ) . '</p>';
	}

	/**
	 * Save testimonial meta.
	 *
	 * @param int $post_id Post ID.
	 */
	public static function save_testimonial( $post_id ) {
		if ( ! isset( $_POST['sm_testimonial_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sm_testimonial_nonce'] ), 'sm_testimonial' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		update_post_meta( $post_id, '_sm_role', sanitize_text_field( wp_unslash( $_POST['sm_role'] ?? '' ) ) );
		update_post_meta( $post_id, '_sm_rating', max( 1, min( 5, absint( $_POST['sm_rating'] ?? 5 ) ) ) );
	}

	/**
	 * Message list columns.
	 *
	 * @param array $cols Columns.
	 * @return array
	 */
	public static function message_columns( $cols ) {
		return array(
			'cb'       => $cols['cb'],
			'title'    => __( 'Subject', 'sigharal-core' ),
			'sm_from'  => __( 'From', 'sigharal-core' ),
			'sm_topic' => __( 'Topic', 'sigharal-core' ),
			'date'     => $cols['date'],
		);
	}

	/**
	 * Message column values.
	 *
	 * @param string $col     Column.
	 * @param int    $post_id Post.
	 */
	public static function message_column( $col, $post_id ) {
		if ( 'sm_from' === $col ) {
			$email = get_post_meta( $post_id, '_sm_email', true );
			echo esc_html( get_post_meta( $post_id, '_sm_name', true ) ) . '<br><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
		} elseif ( 'sm_topic' === $col ) {
			echo esc_html( get_post_meta( $post_id, '_sm_topic_label', true ) );
		}
	}
}
