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
 * Inject the Chatling.ai embed script and optional teaser bubble into the front-end footer.
 */
function chatling_ai_inject_script() {
	$options  = get_option( 'chatling_ai_options', array() );
	$enabled  = ! empty( $options['enabled'] );
	$bot_id   = isset( $options['chatbot_id'] ) ? sanitize_text_field( $options['chatbot_id'] ) : '';

	if ( ! $enabled || empty( $bot_id ) ) {
		return;
	}

	// Output is intentionally raw script tags — this is the vendor-required embed format.
	echo "\n<!-- Chatling AI -->\n";
	echo '<script>window.chtlConfig = { chatbotId: "' . esc_js( $bot_id ) . '" }</script>' . "\n";
	echo '<script async data-id="' . esc_attr( $bot_id ) . '" id="chtl-script" type="text/javascript" src="https://chatling.ai/js/embed.js"></script>' . "\n";

	// Teaser bubble.
	$teaser_enabled   = ! empty( $options['teaser_enabled'] );
	$teaser_message   = isset( $options['teaser_message'] ) ? $options['teaser_message'] : '';
	$teaser_delay     = isset( $options['teaser_delay'] ) ? absint( $options['teaser_delay'] ) : 3;
	$teaser_max_views = isset( $options['teaser_max_views'] ) ? absint( $options['teaser_max_views'] ) : 0;

	if ( $teaser_enabled && ! empty( $teaser_message ) ) {
		chatling_ai_render_teaser( $teaser_message, $teaser_delay, $teaser_max_views );
	}

	echo "<!-- / Chatling AI -->\n\n";
}
add_action( 'wp_footer', 'chatling_ai_inject_script' );

/**
 * Output the teaser bubble HTML, CSS, and JS.
 *
 * @param string $message   The teaser message text.
 * @param int    $delay     Seconds before the bubble appears.
 * @param int    $max_views Max page loads to show the teaser (0 = until dismissed).
 */
function chatling_ai_render_teaser( $message, $delay, $max_views = 0 ) {
	?>
<style id="chatling-teaser-css">
#chatling-teaser {
	display: none;
	position: fixed;
	bottom: 90px;
	right: 20px;
	background: #ffffff;
	border-radius: 12px;
	box-shadow: 0 4px 24px rgba(0, 0, 0, 0.15);
	padding: 16px 40px 16px 20px;
	max-width: 280px;
	min-width: 180px;
	z-index: 2147483646;
	font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
	font-size: 15px;
	line-height: 1.5;
	color: #222222;
	box-sizing: border-box;
}
#chatling-teaser-title {
	display: block;
	font-size: 15px;
	font-weight: 700;
	line-height: 1.4;
	margin: 0 0 6px;
}
#chatling-teaser-body {
	display: block;
	font-size: 12px;
	font-weight: 400;
	line-height: 1.45;
	color: #444444;
}
#chatling-teaser-close {
	position: absolute;
	top: 8px;
	right: 10px;
	background: none;
	border: none;
	cursor: pointer;
	font-size: 20px;
	line-height: 1;
	color: #999999;
	padding: 0;
	margin: 0;
}
#chatling-teaser-close:hover {
	color: #333333;
}
</style>
<div id="chatling-teaser" role="status" aria-live="polite">
	<button id="chatling-teaser-close" aria-label="<?php esc_attr_e( 'Close', 'chatling-ai' ); ?>">&times;</button>
	<?php
	$lines = preg_split( '/\r\n|\r|\n/', $message );
	$lines = array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
	$title = array_shift( $lines );
	$body  = implode( "\n", $lines );

	if ( $title ) {
		echo '<strong id="chatling-teaser-title">' . esc_html( $title ) . '</strong>';
	}
	if ( $body ) {
		echo '<span id="chatling-teaser-body">' . nl2br( esc_html( $body ) ) . '</span>';
	}
	?>
</div>
<script id="chatling-teaser-js">
(function () {
	var DISMISS_KEY = 'chatling_teaser_dismissed';
	var VIEWS_KEY = 'chatling_teaser_views';
	var maxViews = <?php echo (int) $max_views; ?>;

	if (localStorage.getItem(DISMISS_KEY)) return;

	var views = parseInt(localStorage.getItem(VIEWS_KEY) || '0', 10);
	if (isNaN(views) || views < 0) views = 0;

	if (maxViews > 0 && views >= maxViews) {
		localStorage.setItem(DISMISS_KEY, '1');
		return;
	}

	views += 1;
	localStorage.setItem(VIEWS_KEY, String(views));

	if (maxViews > 0 && views >= maxViews) {
		localStorage.setItem(DISMISS_KEY, '1');
	}

	var delay = <?php echo (int) $delay * 1000; ?>;
	var teaser = document.getElementById('chatling-teaser');
	var closeBtn = document.getElementById('chatling-teaser-close');

	setTimeout(function () {
		teaser.style.display = 'block';
	}, delay);

	closeBtn.addEventListener('click', function () {
		teaser.style.display = 'none';
		localStorage.setItem(DISMISS_KEY, '1');
	});
}());
</script>
	<?php
}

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
