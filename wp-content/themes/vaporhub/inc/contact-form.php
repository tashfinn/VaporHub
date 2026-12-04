<?php
/**
 * Simple built-in contact form: [vh_contact_form]
 *
 * Messages are emailed to the address in Customize > Vapor Hub Theme >
 * Business & Contact Details. If emails do not arrive, install a free SMTP
 * plugin (for example "WP Mail SMTP") and connect the shop mailbox.
 *
 * @package VaporHub
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render the form.
 *
 * @return string
 */
function vh_sc_contact_form() {
	$status = isset( $_GET['vh_contact'] ) ? sanitize_key( wp_unslash( $_GET['vh_contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$notice = '';
	if ( 'sent' === $status ) {
		$notice = '<div class="vh-notice vh-notice--ok" role="status">' . esc_html__( 'Thank you! Your message has been sent. We will get back to you soon.', 'vaporhub' ) . '</div>';
	} elseif ( 'error' === $status ) {
		$notice = '<div class="vh-notice vh-notice--error" role="alert">' . esc_html__( 'Sorry, your message could not be sent. Please check the fields and try again, or contact us on WhatsApp.', 'vaporhub' ) . '</div>';
	}

	ob_start();
	echo '<div id="contact-form" class="vh-form-wrap">';
	echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput
	?>
	<form class="vh-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="vh_contact">
		<input type="hidden" name="vh_return" value="<?php echo esc_url( get_permalink() ); ?>">
		<input type="hidden" name="vh_time" value="<?php echo esc_attr( time() ); ?>">
		<?php wp_nonce_field( 'vh_contact', 'vh_contact_nonce' ); ?>
		<div class="vh-form__row">
			<p class="vh-form__field">
				<label for="vh-name"><?php esc_html_e( 'Your name', 'vaporhub' ); ?> <span aria-hidden="true">*</span></label>
				<input id="vh-name" name="vh_name" type="text" required autocomplete="name">
			</p>
			<p class="vh-form__field">
				<label for="vh-phone"><?php esc_html_e( 'Phone / WhatsApp', 'vaporhub' ); ?></label>
				<input id="vh-phone" name="vh_phone" type="tel" autocomplete="tel">
			</p>
		</div>
		<p class="vh-form__field">
			<label for="vh-email"><?php esc_html_e( 'Email', 'vaporhub' ); ?> <span aria-hidden="true">*</span></label>
			<input id="vh-email" name="vh_email" type="email" required autocomplete="email">
		</p>
		<p class="vh-form__field">
			<label for="vh-message"><?php esc_html_e( 'Message', 'vaporhub' ); ?> <span aria-hidden="true">*</span></label>
			<textarea id="vh-message" name="vh_message" rows="5" required></textarea>
		</p>
		<p class="vh-form__hp" aria-hidden="true">
			<label for="vh-website">Website</label>
			<input id="vh-website" name="vh_website" type="text" tabindex="-1" autocomplete="off">
		</p>
		<p><button type="submit" class="vh-btn"><?php esc_html_e( 'Send message', 'vaporhub' ); ?></button></p>
	</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'vh_contact_form', 'vh_sc_contact_form' );

/**
 * Handle a form submission.
 */
function vh_handle_contact() {
	$return = isset( $_POST['vh_return'] ) ? esc_url_raw( wp_unslash( $_POST['vh_return'] ) ) : home_url( '/' );
	$return = wp_validate_redirect( $return, home_url( '/' ) );
	$fail   = add_query_arg( 'vh_contact', 'error', $return ) . '#contact-form';

	if ( ! isset( $_POST['vh_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['vh_contact_nonce'] ) ), 'vh_contact' ) ) {
		wp_safe_redirect( $fail );
		exit;
	}

	// Spam traps: hidden field filled, or form sent too fast.
	$time = isset( $_POST['vh_time'] ) ? absint( $_POST['vh_time'] ) : 0;
	if ( ! empty( $_POST['vh_website'] ) || ( time() - $time ) < 3 ) {
		wp_safe_redirect( add_query_arg( 'vh_contact', 'sent', $return ) . '#contact-form' );
		exit;
	}

	// One message per minute per visitor.
	$ip_key = 'vh_cf_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	if ( get_transient( $ip_key ) ) {
		wp_safe_redirect( $fail );
		exit;
	}

	$name    = isset( $_POST['vh_name'] ) ? sanitize_text_field( wp_unslash( $_POST['vh_name'] ) ) : '';
	$email   = isset( $_POST['vh_email'] ) ? sanitize_email( wp_unslash( $_POST['vh_email'] ) ) : '';
	$phone   = isset( $_POST['vh_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['vh_phone'] ) ) : '';
	$message = isset( $_POST['vh_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['vh_message'] ) ) : '';

	if ( ! $name || ! is_email( $email ) || ! $message ) {
		wp_safe_redirect( $fail );
		exit;
	}

	$to = vh_opt( 'vh_contact_form_email' );
	if ( ! is_email( $to ) ) {
		$to = vh_opt( 'vh_email' );
	}
	if ( ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}

	/* translators: %s: visitor name */
	$subject = sprintf( __( 'New website message from %s', 'vaporhub' ), $name );
	$body    = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\n\n{$message}\n";
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

	$sent = wp_mail( $to, $subject, $body, $headers );
	set_transient( $ip_key, 1, MINUTE_IN_SECONDS );

	wp_safe_redirect( add_query_arg( 'vh_contact', $sent ? 'sent' : 'error', $return ) . '#contact-form' );
	exit;
}
add_action( 'admin_post_nopriv_vh_contact', 'vh_handle_contact' );
add_action( 'admin_post_vh_contact', 'vh_handle_contact' );
