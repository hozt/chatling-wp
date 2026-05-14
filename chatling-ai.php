<?php
/**
 * Plugin Name:       Chatling AI
 * Plugin URI:        https://hozt.com
 * Description:       Embed your Chatling.ai chatbot on your WordPress site. Configure your Chatbot ID and toggle the widget on or off from the admin settings page.
 * Version:           1.0.0
 * Requires at least: 5.6
 * Requires PHP:      7.4
 * Author:            Jeffrey Haug
 * Author URI:        https://hozt.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       chatling-ai
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CHATLING_AI_VERSION', '1.0.0' );
define( 'CHATLING_AI_PLUGIN_FILE', __FILE__ );

// Load admin settings page.
if ( is_admin() ) {
	require_once plugin_dir_path( __FILE__ ) . 'includes/admin-settings.php';
}

/**
 * Inject the Chatling.ai embed script into the front-end footer.
 */
function chatling_ai_inject_script() {
	$options  = get_option( 'chatling_ai_options', array() );
	$enabled  = ! empty( $options['enabled'] ) ? (bool) $options['enabled'] : false;
	$bot_id   = isset( $options['chatbot_id'] ) ? sanitize_text_field( $options['chatbot_id'] ) : '';

	if ( ! $enabled || empty( $bot_id ) ) {
		return;
	}

	// Output is intentionally raw script tags — this is the vendor-required embed format.
	echo "\n<!-- Chatling AI -->\n";
	echo '<script>window.chtlConfig = { chatbotId: "' . esc_js( $bot_id ) . '" }</script>' . "\n";
	echo '<script async data-id="' . esc_attr( $bot_id ) . '" id="chtl-script" type="text/javascript" src="https://chatling.ai/js/embed.js"></script>' . "\n";
	echo "<!-- / Chatling AI -->\n\n";
}
add_action( 'wp_footer', 'chatling_ai_inject_script' );

/**
 * Add a Settings link on the Plugins list page.
 *
 * @param array $links Existing plugin action links.
 * @return array
 */
function chatling_ai_plugin_action_links( $links ) {
	$settings_link = '<a href="' . esc_url( admin_url( 'options-general.php?page=chatling-ai' ) ) . '">' . __( 'Settings', 'chatling-ai' ) . '</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'chatling_ai_plugin_action_links' );
