<?php
/**
 * Contact form: nonce + honeypot + rate limit, emailed to the store and kept
 * under WooCommerce → Contact messages.
 *
 * @package Sigharal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Contact.
 */
class SMC_Contact {

	/**
	 * Topics.
	 *
	 * @return array
	 */
	public static function topics() {
		return array(
			'general' => __( 'General question', 'sigharal-core' ),
			'order'   => __( 'Help with an order or download', 'sigharal-core' ),
			'school'  => __( 'School / classroom licence', 'sigharal-core' ),
			'partner' => __( 'Partnership or wholesale', 'sigharal-core' ),
		);
	}

	/**
	 * Hooks.
	 */
	public static function init() {
		add_shortcode( 'sm_contact_form', array( __CLASS__, 'form' ) );
		add_action( 'admin_post_nopriv_sm_contact', array( __CLASS__, 'handle' ) );
		add_action( 'admin_post_sm_contact', array( __CLASS__, 'handle' ) );
	}

	/**
	 * Form markup.
	 *
	 * @return string
	 */
	public static function form() {
		$status = isset( $_GET['sm_contact'] ) ? sanitize_key( $_GET['sm_contact'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$msgs   = array(
			'sent'    => array( 'success', __( 'Thank you! Your message has been sent. We usually reply within one working day.', 'sigharal-core' ) ),
			'invalid' => array( 'error', __( 'Please fill in your name, a valid email and your message.', 'sigharal-core' ) ),
			'limit'   => array( 'error', __( 'Too many messages. Please try again later.', 'sigharal-core' ) ),
		);
		ob_start();
		?>
		<form class="sm-form sm-contact-form" id="sm-contact" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php if ( isset( $msgs[ $status ] ) ) : ?>
				<p class="sm-notice sm-notice--<?php echo esc_attr( $msgs[ $status ][0] ); ?>" role="status"><?php echo esc_html( $msgs[ $status ][1] ); ?></p>
			<?php endif; ?>
			<input type="hidden" name="action" value="sm_contact">
			<input type="hidden" name="sm_back" value="<?php echo esc_url( get_permalink() ); ?>">
			<?php wp_nonce_field( 'sm_contact', 'sm_nonce' ); ?>
			<div class="sm-form__grid">
				<p><label for="sm-c-name"><?php esc_html_e( 'Your name', 'sigharal-core' ); ?> *</label><input id="sm-c-name" name="sm_name" type="text" required maxlength="100" autocomplete="name"></p>
				<p><label for="sm-c-email"><?php esc_html_e( 'Email', 'sigharal-core' ); ?> *</label><input id="sm-c-email" name="sm_email" type="email" required autocomplete="email" dir="ltr"></p>
				<p><label for="sm-c-phone"><?php esc_html_e( 'Phone (optional)', 'sigharal-core' ); ?></label><input id="sm-c-phone" name="sm_phone" type="tel" maxlength="30" autocomplete="tel" dir="ltr"></p>
				<p><label for="sm-c-topic"><?php esc_html_e( 'Topic', 'sigharal-core' ); ?></label>
					<select id="sm-c-topic" name="sm_topic">
						<?php foreach ( self::topics() as $k => $label ) : ?>
							<option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
			</div>
			<p><label for="sm-c-msg"><?php esc_html_e( 'Message', 'sigharal-core' ); ?> *</label><textarea id="sm-c-msg" name="sm_message" rows="6" required maxlength="5000"></textarea></p>
			<p class="sm-hp" aria-hidden="true"><label>Website <input type="text" name="sm_website" tabindex="-1" autocomplete="off"></label></p>
			<p><button type="submit" class="sm-btn"><?php esc_html_e( 'Send message', 'sigharal-core' ); ?></button></p>
		</form>
		<?php
		return ob_get_clean();
	}

	/**
	 * Handle submission.
	 */
	public static function handle() {
		$back = wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['sm_back'] ?? '' ) ), home_url( '/' ) );
		$go   = static function ( $code ) use ( $back ) {
			wp_safe_redirect( add_query_arg( 'sm_contact', $code, $back ) . '#sm-contact' );
			exit;
		};
		if ( ! isset( $_POST['sm_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sm_nonce'] ), 'sm_contact' ) ) {
			$go( 'invalid' );
		}
		if ( ! empty( $_POST['sm_website'] ) ) {
			$go( 'sent' );
		}
		if ( ! smc_rate_limit( 'contact', 4 ) ) {
			$go( 'limit' );
		}
		$name    = sanitize_text_field( wp_unslash( $_POST['sm_name'] ?? '' ) );
		$email   = sanitize_email( wp_unslash( $_POST['sm_email'] ?? '' ) );
		$phone   = sanitize_text_field( wp_unslash( $_POST['sm_phone'] ?? '' ) );
		$topic   = sanitize_key( $_POST['sm_topic'] ?? 'general' );
		$message = sanitize_textarea_field( wp_unslash( $_POST['sm_message'] ?? '' ) );
		$topics  = self::topics();
		if ( ! $name || ! is_email( $email ) || mb_strlen( $message ) < 5 ) {
			$go( 'invalid' );
		}
		$topic_label = $topics[ $topic ] ?? $topics['general'];

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'sm_message',
				'post_status'  => 'private',
				'post_title'   => wp_trim_words( $topic_label . ' — ' . $name, 12 ),
				'post_content' => $message,
			)
		);
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, '_sm_name', $name );
			update_post_meta( $post_id, '_sm_email', $email );
			update_post_meta( $post_id, '_sm_phone', $phone );
			update_post_meta( $post_id, '_sm_topic_label', $topic_label );
		}

		$to      = apply_filters( 'smc_contact_recipient', get_option( 'admin_email' ) );
		/* translators: 1: site name, 2: topic. */
		$subject = sprintf( __( '[%1$s] New message: %2$s', 'sigharal-core' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $topic_label );
		$body    = sprintf( "%s: %s\n%s: %s\n%s: %s\n%s: %s\n\n%s", __( 'Name', 'sigharal-core' ), $name, __( 'Email', 'sigharal-core' ), $email, __( 'Phone', 'sigharal-core' ), $phone, __( 'Topic', 'sigharal-core' ), $topic_label, $message );
		wp_mail( $to, $subject, $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );

		$go( 'sent' );
	}
}
