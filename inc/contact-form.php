<?php
/**
 * Enquiry form.
 *
 * Posts to admin-post.php, so it works without JavaScript and without a plugin.
 * Every submission is saved as a private "Enquiry" post and emailed to the site owner.
 *
 * @package Kiln
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Service options shown in the dropdown (taken from the Customizer services list).
 *
 * @return array
 */
function kiln_form_services() {
	$titles   = wp_list_pluck( kiln_services(), 'title' );
	$titles[] = __( 'Something else', 'kiln' );
	return $titles;
}

/**
 * Budget options.
 *
 * @return array
 */
function kiln_form_budgets() {
	return array( 'Under ₹5,000', '₹5,000 – ₹15,000', '₹15,000 – ₹40,000', '₹40,000+' );
}

/**
 * Handle a submission.
 */
function kiln_handle_enquiry() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'enquiry', $back );

	// 1. Nonce: the request came from our form.
	if ( ! isset( $_POST['kiln_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['kiln_nonce'] ), 'kiln_enquiry' ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'error', $back ) . '#contact' );
		exit;
	}

	// 2. Honeypot: bots fill every field, people never see this one.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $back ) . '#contact' );
		exit;
	}

	// 3. Simple rate limit: one enquiry per IP per minute.
	$ip      = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$rl_key  = 'kiln_rl_' . md5( $ip );
	if ( get_transient( $rl_key ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'slow', $back ) . '#contact' );
		exit;
	}

	// 4. Sanitise and validate.
	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$service = isset( $_POST['service'] ) ? sanitize_text_field( wp_unslash( $_POST['service'] ) ) : '';
	$budget  = isset( $_POST['budget'] ) ? sanitize_text_field( wp_unslash( $_POST['budget'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( ! in_array( $service, kiln_form_services(), true ) ) {
		$service = '';
	}
	if ( ! in_array( $budget, kiln_form_budgets(), true ) ) {
		$budget = '';
	}

	if ( '' === $name || ! is_email( $email ) || strlen( $message ) < 10 ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'invalid', $back ) . '#contact' );
		exit;
	}

	// 5. Save it in the dashboard.
	$post_id = wp_insert_post(
		array(
			'post_type'    => 'kiln_enquiry',
			'post_status'  => 'private',
			'post_title'   => $name,
			'post_content' => $message,
			'meta_input'   => array(
				'_kiln_email'   => $email,
				'_kiln_service' => $service,
				'_kiln_budget'  => $budget,
			),
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'error', $back ) . '#contact' );
		exit;
	}

	// 6. Email the owner. Reply-To is the visitor, so "Reply" just works.
	$to      = sanitize_email( kiln_mod( 'kiln_contact_email' ) );
	$subject = sprintf( '[%s] New enquiry from %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $name );
	$body    = "Name: {$name}\nEmail: {$email}\nService: {$service}\nBudget: {$budget}\n\n{$message}\n\n"
		. 'View in dashboard: ' . admin_url( 'edit.php?post_type=kiln_enquiry' );
	if ( $to ) {
		wp_mail( $to, $subject, $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );
	}

	set_transient( $rl_key, 1, MINUTE_IN_SECONDS );

	wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $back ) . '#contact' );
	exit;
}
add_action( 'admin_post_nopriv_kiln_enquiry', 'kiln_handle_enquiry' );
add_action( 'admin_post_kiln_enquiry', 'kiln_handle_enquiry' );

/**
 * Print the form (used on the front page and via [kiln_contact] shortcode).
 *
 * @return string
 */
function kiln_contact_form() {
	$status   = isset( $_GET['enquiry'] ) ? sanitize_key( $_GET['enquiry'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- display only.
	$messages = array(
		'sent'    => array( 'ok', __( 'Thanks! Your message is in. I usually reply within a day.', 'kiln' ) ),
		'invalid' => array( 'err', __( 'Please add your name, a valid email and a short message.', 'kiln' ) ),
		'slow'    => array( 'err', __( 'You just sent one. Please wait a minute before sending another.', 'kiln' ) ),
		'error'   => array( 'err', __( 'Something went wrong. Please try again or email me directly.', 'kiln' ) ),
	);

	ob_start();
	if ( isset( $messages[ $status ] ) ) {
		printf(
			'<div class="notice notice--%1$s" role="status">%2$s</div>',
			esc_attr( $messages[ $status ][0] ),
			esc_html( $messages[ $status ][1] )
		);
	}
	?>
	<form class="form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="kiln_enquiry">
		<?php wp_nonce_field( 'kiln_enquiry', 'kiln_nonce' ); ?>
		<label class="hp" aria-hidden="true">Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>

		<label><?php esc_html_e( 'Your name', 'kiln' ); ?>
			<input type="text" name="name" required maxlength="80" autocomplete="name">
		</label>
		<label><?php esc_html_e( 'Email', 'kiln' ); ?>
			<input type="email" name="email" required maxlength="120" autocomplete="email">
		</label>
		<label><?php esc_html_e( 'What do you need?', 'kiln' ); ?>
			<select name="service">
				<?php foreach ( kiln_form_services() as $option ) : ?>
					<option><?php echo esc_html( $option ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<label><?php esc_html_e( 'Budget', 'kiln' ); ?>
			<select name="budget">
				<?php foreach ( kiln_form_budgets() as $option ) : ?>
					<option><?php echo esc_html( $option ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<label><?php esc_html_e( 'Tell me about the project', 'kiln' ); ?>
			<textarea name="message" rows="5" required minlength="10" maxlength="3000"></textarea>
		</label>
		<div><button class="btn" type="submit"><?php esc_html_e( 'Send enquiry', 'kiln' ); ?> →</button></div>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'kiln_contact', 'kiln_contact_form' );
