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

	// --- Chatbot section ---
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

	// --- Teaser section ---
	add_settings_section(
		'chatling_ai_teaser_section',
		__( 'Teaser Message', 'chatling-ai' ),
		'chatling_ai_teaser_section_description',
		'chatling-ai'
	);

	add_settings_field(
		'chatling_ai_teaser_enabled',
		__( 'Enable Teaser', 'chatling-ai' ),
		'chatling_ai_field_teaser_enabled',
		'chatling-ai',
		'chatling_ai_teaser_section'
	);

	add_settings_field(
		'chatling_ai_teaser_message',
		__( 'Message', 'chatling-ai' ),
		'chatling_ai_field_teaser_message',
		'chatling-ai',
		'chatling_ai_teaser_section'
	);

	add_settings_field(
		'chatling_ai_teaser_delay',
		__( 'Delay (seconds)', 'chatling-ai' ),
		'chatling_ai_field_teaser_delay',
		'chatling-ai',
		'chatling_ai_teaser_section'
	);

	add_settings_field(
		'chatling_ai_teaser_max_views',
		__( 'Max page loads', 'chatling-ai' ),
		'chatling_ai_field_teaser_max_views',
		'chatling-ai',
		'chatling_ai_teaser_section'
	);

	// --- Search & icon section ---
	add_settings_section(
		'chatling_ai_search_section',
		__( 'Search & Chat Icon', 'chatling-ai' ),
		'chatling_ai_search_section_description',
		'chatling-ai'
	);

	add_settings_field(
		'chatling_ai_search_enabled',
		__( 'Use Site Search for Chat', 'chatling-ai' ),
		'chatling_ai_field_search_enabled',
		'chatling-ai',
		'chatling_ai_search_section'
	);

	add_settings_field(
		'chatling_ai_search_selector',
		__( 'Search CSS Selector', 'chatling-ai' ),
		'chatling_ai_field_search_selector',
		'chatling-ai',
		'chatling_ai_search_section'
	);

	add_settings_field(
		'chatling_ai_hide_icon',
		__( 'Hide Chat Icon', 'chatling-ai' ),
		'chatling_ai_field_hide_icon',
		'chatling-ai',
		'chatling_ai_search_section'
	);
}
add_action( 'admin_init', 'chatling_ai_register_settings' );

/**
 * Search & icon section description.
 */
function chatling_ai_search_section_description() {
	echo '<p>' . esc_html__( 'Open the Chatling chat window from your existing site search box instead of (or in addition to) the floating chat icon.', 'chatling-ai' ) . '</p>';
}

/**
 * Render the search-as-chat toggle.
 */
function chatling_ai_field_search_enabled() {
	$options = get_option( 'chatling_ai_options', array() );
	?>
	<label for="chatling_ai_search_enabled">
		<input type="checkbox" id="chatling_ai_search_enabled" name="chatling_ai_options[search_enabled]" value="1" <?php checked( ! empty( $options['search_enabled'] ) ); ?> />
		<?php esc_html_e( 'Clicking or submitting the site search opens Chatling instead of searching', 'chatling-ai' ); ?>
	</label>
	<?php
}

/**
 * Render the search selector field.
 */
function chatling_ai_field_search_selector() {
	$options  = get_option( 'chatling_ai_options', array() );
	$selector = ! empty( $options['search_selector'] ) ? $options['search_selector'] : chatling_ai_default_search_selector();
	?>
	<input type="text" id="chatling_ai_search_selector" name="chatling_ai_options[search_selector]" value="<?php echo esc_attr( $selector ); ?>" class="regular-text code" />
	<p class="description">
		<?php esc_html_e( 'CSS selector matching your search input or form. Use your browser inspector to find it, e.g. input[type="search"], .header-search, #search-input.', 'chatling-ai' ); ?>
	</p>
	<?php
}

/**
 * Render the hide-icon toggle.
 */
function chatling_ai_field_hide_icon() {
	$options = get_option( 'chatling_ai_options', array() );
	?>
	<label for="chatling_ai_hide_icon">
		<input type="checkbox" id="chatling_ai_hide_icon" name="chatling_ai_options[hide_icon]" value="1" <?php checked( ! empty( $options['hide_icon'] ) ); ?> />
		<?php esc_html_e( 'Hide the floating chat icon (chat is opened only via the search box)', 'chatling-ai' ); ?>
	</label>
	<p class="description">
		<?php esc_html_e( 'Only enable this if visitors have another way to open the chat: "Use Site Search for Chat" above, or a [chatling] shortcode on the page. Otherwise the chat cannot be opened.', 'chatling-ai' ); ?>
	</p>
	<?php
}

/**
 * Sanitize and validate options before saving.
 *
 * @param array $input Raw input from the settings form.
 * @return array
 */
function chatling_ai_sanitize_options( $input ) {
	$output = array();

	$output['enabled']           = ! empty( $input['enabled'] ) ? 1 : 0;
	$output['chatbot_id']        = isset( $input['chatbot_id'] ) ? sanitize_text_field( $input['chatbot_id'] ) : '';
	$output['teaser_enabled']    = ! empty( $input['teaser_enabled'] ) ? 1 : 0;
	$output['teaser_message']    = isset( $input['teaser_message'] ) ? sanitize_textarea_field( $input['teaser_message'] ) : '';
	$output['teaser_delay']      = isset( $input['teaser_delay'] ) ? absint( $input['teaser_delay'] ) : 3;
	$output['teaser_max_views']  = isset( $input['teaser_max_views'] ) ? absint( $input['teaser_max_views'] ) : 0;
	$output['search_enabled']    = ! empty( $input['search_enabled'] ) ? 1 : 0;
	$output['search_selector']   = isset( $input['search_selector'] ) ? sanitize_text_field( $input['search_selector'] ) : '';
	$output['hide_icon']         = ! empty( $input['hide_icon'] ) ? 1 : 0;

	return $output;
}

/**
 * Chatbot section description.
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
 * Teaser section description.
 */
function chatling_ai_teaser_section_description() {
	echo '<p>' . esc_html__( 'Show a small dismissible speech bubble above the chat button to draw visitors\' attention. Once closed, it will not reappear for the same visitor.', 'chatling-ai' ) . '</p>';
}

/**
 * Render the Enable/Disable chatbot toggle.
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
 * Render the Chatbot ID field.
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
 * Render the teaser enable toggle.
 */
function chatling_ai_field_teaser_enabled() {
	$options = get_option( 'chatling_ai_options', array() );
	$enabled = ! empty( $options['teaser_enabled'] );
	?>
	<label for="chatling_ai_teaser_enabled">
		<input
			type="checkbox"
			id="chatling_ai_teaser_enabled"
			name="chatling_ai_options[teaser_enabled]"
			value="1"
			<?php checked( $enabled ); ?>
		/>
		<?php esc_html_e( 'Show a teaser bubble above the chat button', 'chatling-ai' ); ?>
	</label>
	<?php
}

/**
 * Render the teaser message textarea.
 */
function chatling_ai_field_teaser_message() {
	$options = get_option( 'chatling_ai_options', array() );
	$message = isset( $options['teaser_message'] ) ? $options['teaser_message'] : '';
	?>
	<textarea
		id="chatling_ai_teaser_message"
		name="chatling_ai_options[teaser_message]"
		rows="3"
		class="large-text"
		placeholder="<?php esc_attr_e( 'Hi there! 👋 How can we help you today?', 'chatling-ai' ); ?>"
	><?php echo esc_textarea( $message ); ?></textarea>
	<p class="description">
		<?php esc_html_e( 'Text displayed in the teaser bubble. The first line is shown as a bold title; any lines after that appear in a smaller font. Emoji are supported.', 'chatling-ai' ); ?>
	</p>
	<?php
}

/**
 * Render the teaser delay field.
 */
function chatling_ai_field_teaser_delay() {
	$options = get_option( 'chatling_ai_options', array() );
	$delay   = isset( $options['teaser_delay'] ) ? absint( $options['teaser_delay'] ) : 3;
	?>
	<input
		type="number"
		id="chatling_ai_teaser_delay"
		name="chatling_ai_options[teaser_delay]"
		value="<?php echo esc_attr( $delay ); ?>"
		min="0"
		max="60"
		style="width:70px;"
	/>
	<p class="description">
		<?php esc_html_e( 'How many seconds after page load before the teaser appears. Set to 0 to show immediately.', 'chatling-ai' ); ?>
	</p>
	<?php
}

/**
 * Render the teaser max page loads field.
 */
function chatling_ai_field_teaser_max_views() {
	$options   = get_option( 'chatling_ai_options', array() );
	$max_views = isset( $options['teaser_max_views'] ) ? absint( $options['teaser_max_views'] ) : 0;
	?>
	<input
		type="number"
		id="chatling_ai_teaser_max_views"
		name="chatling_ai_options[teaser_max_views]"
		value="<?php echo esc_attr( $max_views ); ?>"
		min="0"
		max="100"
		style="width:70px;"
	/>
	<p class="description">
		<?php esc_html_e( 'Show the teaser on this many page loads per visitor, then stop. Set to 0 to keep showing until the visitor closes it.', 'chatling-ai' ); ?>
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
