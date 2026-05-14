<?php
/**
 * Admin settings page for Chatling AI.
 *
 * @package Chatling_AI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the settings page under Settings menu.
 */
function chatling_ai_add_settings_page() {
	add_options_page(
		__( 'Chatling AI Settings', 'chatling-ai' ),
		__( 'Chatling AI', 'chatling-ai' ),
		'manage_options',
		'chatling-ai',
		'chatling_ai_render_settings_page'
	);
}
add_action( 'admin_menu', 'chatling_ai_add_settings_page' );

/**
 * Register settings, sections, and fields.
 */
function chatling_ai_register_settings() {
	register_setting(
		'chatling_ai_options_group',
		'chatling_ai_options',
		array(
			'sanitize_callback' => 'chatling_ai_sanitize_options',
		)
	);

	add_settings_section(
		'chatling_ai_main_section',
		__( 'Chatbot Configuration', 'chatling-ai' ),
		'chatling_ai_section_description',
		'chatling-ai'
	);

	add_settings_field(
		'chatling_ai_enabled',
		__( 'Enable Chatbot', 'chatling-ai' ),
		'chatling_ai_field_enabled',
		'chatling-ai',
		'chatling_ai_main_section'
	);

	add_settings_field(
		'chatling_ai_chatbot_id',
		__( 'Chatbot ID', 'chatling-ai' ),
		'chatling_ai_field_chatbot_id',
		'chatling-ai',
		'chatling_ai_main_section'
	);
}
add_action( 'admin_init', 'chatling_ai_register_settings' );

/**
 * Sanitize and validate options before saving.
 *
 * @param array $input Raw input from the settings form.
 * @return array
 */
function chatling_ai_sanitize_options( $input ) {
	$output = array();

	$output['enabled']    = ! empty( $input['enabled'] ) ? 1 : 0;
	$output['chatbot_id'] = isset( $input['chatbot_id'] ) ? sanitize_text_field( $input['chatbot_id'] ) : '';

	return $output;
}

/**
 * Section description callback.
 */
function chatling_ai_section_description() {
	echo '<p>' . wp_kses(
		sprintf(
			/* translators: %s: link to chatling.ai */
			__( 'Enter your Chatling.ai Chatbot ID to embed the chat widget on every page of your site. You can find your Chatbot ID in the <a href="%s" target="_blank" rel="noopener noreferrer">Chatling.ai dashboard</a> under your chatbot\'s embed settings.', 'chatling-ai' ),
			'https://chatling.ai'
		),
		array(
			'a' => array(
				'href'   => array(),
				'target' => array(),
				'rel'    => array(),
			),
		)
	) . '</p>';
}

/**
 * Render the Enable/Disable toggle field.
 */
function chatling_ai_field_enabled() {
	$options = get_option( 'chatling_ai_options', array() );
	$enabled = ! empty( $options['enabled'] );
	?>
	<label for="chatling_ai_enabled">
		<input
			type="checkbox"
			id="chatling_ai_enabled"
			name="chatling_ai_options[enabled]"
			value="1"
			<?php checked( $enabled ); ?>
		/>
		<?php esc_html_e( 'Show the Chatling AI chat widget on the front end', 'chatling-ai' ); ?>
	</label>
	<?php
}

/**
 * Render the Chatbot ID text field.
 */
function chatling_ai_field_chatbot_id() {
	$options    = get_option( 'chatling_ai_options', array() );
	$chatbot_id = isset( $options['chatbot_id'] ) ? $options['chatbot_id'] : '';
	?>
	<input
		type="text"
		id="chatling_ai_chatbot_id"
		name="chatling_ai_options[chatbot_id]"
		value="<?php echo esc_attr( $chatbot_id ); ?>"
		class="regular-text"
		placeholder="e.g. 1234567890"
	/>
	<p class="description">
		<?php esc_html_e( 'Your unique Chatbot ID from the Chatling.ai embed snippet (the value of chatbotId).', 'chatling-ai' ); ?>
	</p>
	<?php
}

/**
 * Render the full settings page HTML.
 */
function chatling_ai_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

		<?php
		$options    = get_option( 'chatling_ai_options', array() );
		$enabled    = ! empty( $options['enabled'] );
		$chatbot_id = isset( $options['chatbot_id'] ) ? $options['chatbot_id'] : '';

		if ( $enabled && empty( $chatbot_id ) ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'The chatbot is enabled but no Chatbot ID has been entered. The widget will not appear until you supply a valid ID.', 'chatling-ai' ) . '</p></div>';
		}

		if ( $enabled && ! empty( $chatbot_id ) ) {
			echo '<div class="notice notice-success"><p>' . esc_html__( 'The Chatling AI widget is active on your site.', 'chatling-ai' ) . '</p></div>';
		}
		?>

		<form method="post" action="options.php">
			<?php
			settings_fields( 'chatling_ai_options_group' );
			do_settings_sections( 'chatling-ai' );
			submit_button( __( 'Save Settings', 'chatling-ai' ) );
			?>
		</form>

		<hr />
		<h2><?php esc_html_e( 'How to find your Chatbot ID', 'chatling-ai' ); ?></h2>
		<ol>
			<li><?php esc_html_e( 'Log in to your Chatling.ai account.', 'chatling-ai' ); ?></li>
			<li><?php esc_html_e( 'Open the chatbot you want to embed.', 'chatling-ai' ); ?></li>
			<li><?php esc_html_e( 'Go to Settings → Embed on website.', 'chatling-ai' ); ?></li>
			<li>
				<?php
				echo wp_kses(
					__( 'Copy the value of <code>chatbotId</code> from the embed snippet and paste it into the field above.', 'chatling-ai' ),
					array( 'code' => array() )
				);
				?>
			</li>
		</ol>

		<p>
			<?php
			echo wp_kses(
				sprintf(
					/* translators: %s: link to chatling.ai */
					__( 'Need help? Visit <a href="%s" target="_blank" rel="noopener noreferrer">chatling.ai</a> for documentation and support.', 'chatling-ai' ),
					'https://chatling.ai'
				),
				array(
					'a' => array(
						'href'   => array(),
						'target' => array(),
						'rel'    => array(),
					),
				)
			);
			?>
		</p>
	</div>
	<?php
}
