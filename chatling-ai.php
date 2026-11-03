<?php
/**
 * Plugin Name:       Chatling AI
 * Plugin URI:        https://hozt.com
 * Description:       Embed your Chatling.ai chatbot on your WordPress site. Configure your Chatbot ID and toggle the widget on or off from the admin settings page.
 * Version:           1.1.2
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

define( 'CHATLING_AI_VERSION', '1.1.2' );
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

	// Hide the floating chat icon and/or open the chat from the site search.
	$hide_icon       = ! empty( $options['hide_icon'] );
	$search_enabled  = ! empty( $options['search_enabled'] );
	$search_selector = ! empty( $options['search_selector'] ) ? trim( $options['search_selector'] ) : chatling_ai_default_search_selector();

	if ( $hide_icon || $search_enabled ) {
		chatling_ai_render_search_integration( $hide_icon, $search_enabled ? $search_selector : '' );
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
	max-width: 220px;
	min-width: 160px;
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
 * Default CSS selector for site search fields/forms that should open the chat.
 *
 * @return string
 */
function chatling_ai_default_search_selector() {
	return 'form[role="search"], .search-form, .dgwt-wcas-search-wrapp, .woocommerce-product-search';
}

/**
 * Output CSS/JS to hide the floating chat icon and/or turn the site search into a Chatling trigger.
 *
 * @param bool   $hide_icon Whether to hide the floating chat icon.
 * @param string $selector  CSS selector for search inputs/forms that should open the chat (empty = disabled).
 */
function chatling_ai_render_search_integration( $hide_icon, $selector ) {
	?>
<?php if ( $hide_icon ) : ?>
<style id="chatling-hide-icon-css">#chtl-chat-icon-container{display:none!important}</style>
<?php endif; ?>
<script id="chatling-search-js">
(function () {
	var hideIcon = <?php echo $hide_icon ? 'true' : 'false'; ?>;
	var selector = <?php echo wp_json_encode( $selector ); ?>;

	function openChat() {
		if (window.Chatling && typeof window.Chatling.open === 'function') {
			window.Chatling.open();
			return true;
		}
		return false;
	}

	if (hideIcon) {
		var tries = 0;
		var timer = setInterval(function () {
			if (window.Chatling && typeof window.Chatling.hideChatIcon === 'function') {
				window.Chatling.hideChatIcon();
				clearInterval(timer);
			} else if (++tries > 50) {
				clearInterval(timer);
			}
		}, 200);
	}

	if (!selector) return;

	// Validate the selector once; an invalid one disables the search integration instead of throwing.
	try { document.createDocumentFragment().querySelector(selector); } catch (err) { return; }

	function closestMatch(el) {
		try {
			return el && el.closest && !el.closest('[data-chatling-form], [data-chatling-open]') ? el.closest(selector) : null;
		} catch (e) { return null; }
	}

	// Open on click of the search field (not on focus, so keyboard users can tab past it).
	document.addEventListener('click', function (e) {
		if (!closestMatch(e.target) || !openChat()) return;
		if (e.target.blur) e.target.blur();
		e.preventDefault();
	}, true);

	// Intercept submission of a form that is itself a search form, or whose active field matches.
	document.addEventListener('submit', function (e) {
		var form = e.target;
		if (!form || !form.matches || form.matches('[data-chatling-form]')) return;
		var hit = closestMatch(form) || (form.contains(document.activeElement) && closestMatch(document.activeElement));
		if (!hit || !openChat()) return;
		e.preventDefault();
		e.stopImmediatePropagation();
	}, true);
}());
</script>
	<?php
}

/**
 * [chatling] shortcode: renders a search-style field that opens the Chatling chat.
 *
 * Attributes:
 *   placeholder - Text shown in the field (default "Search for products...").
 *   type        - "search" (field, default), "icon" (search icon only) or "button".
 *   label       - Button text when type="button" (default "Chat with us").
 *   class       - Extra CSS class(es).
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function chatling_ai_shortcode( $atts ) {
	$options = get_option( 'chatling_ai_options', array() );
	if ( empty( $options['enabled'] ) || empty( $options['chatbot_id'] ) ) {
		return '';
	}

	$atts = shortcode_atts(
		array(
			'placeholder' => __( 'Search for products...', 'chatling-ai' ),
			'type'        => 'search',
			'label'       => __( 'Chat with us', 'chatling-ai' ),
			'class'       => '',
		),
		$atts,
		'chatling'
	);

	$classes = 'chatling-trigger ' . sanitize_html_class( 'chatling-trigger-' . $atts['type'] );
	foreach ( preg_split( '/\s+/', trim( $atts['class'] ) ) as $c ) {
		if ( '' !== $c ) {
			$classes .= ' ' . sanitize_html_class( $c );
		}
	}

	if ( 'icon' === $atts['type'] ) {
		$label = esc_attr( $atts['label'] );
		$html  = '<button type="button" class="' . esc_attr( $classes ) . '" data-chatling-open="1" aria-label="' . $label . '" title="' . $label . '">'
			. '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>'
			. '</button>';
	} elseif ( 'button' === $atts['type'] ) {
		$html = '<button type="button" class="' . esc_attr( $classes ) . '" data-chatling-open="1">' . esc_html( $atts['label'] ) . '</button>';
	} else {
		$html = '<form class="' . esc_attr( $classes ) . '" role="search" data-chatling-form="1">'
			. '<input type="search" name="chatling-q" autocomplete="off" enterkeyhint="send" aria-label="' . esc_attr( $atts['placeholder'] ) . '" placeholder="' . esc_attr( $atts['placeholder'] ) . '" />'
			. '</form>';
	}

	chatling_ai_shortcode_used( true );

	return $html;
}
add_shortcode( 'chatling', 'chatling_ai_shortcode' );

/**
 * Track whether the [chatling] shortcode rendered on this request.
 *
 * @param bool $set Mark the shortcode as used.
 * @return bool
 */
function chatling_ai_shortcode_used( $set = false ) {
	static $used = false;
	if ( $set ) {
		$used = true;
	}
	return $used;
}

/**
 * Print the shortcode CSS/JS once in the footer, only when the shortcode was rendered in page output.
 */
function chatling_ai_print_shortcode_assets() {
	if ( ! chatling_ai_shortcode_used() ) {
		return;
	}
	$i18n = array(
		'copied'  => __( 'Your question was copied. Press %s+V in the chat to paste it.', 'chatling-ai' ),
		'loading' => __( 'Chat is still loading, please try again in a moment.', 'chatling-ai' ),
	);
	echo '<style id="chatling-shortcode-css">'
			. '.chatling-trigger-search{margin:0;min-width:140px;width:100%}'
			. '.chatling-trigger-search input{width:100%;box-sizing:border-box;padding:9px 12px 9px 36px;border:1px solid transparent;border-radius:8px;cursor:pointer;font:inherit;font-size:14px;line-height:1.4;color:#374151;text-overflow:ellipsis;-webkit-appearance:none;appearance:none;transition:background-color .15s,border-color .15s;'
			. 'background:#f1f3f5 url("data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2717%27 height=%2717%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%236b7280%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3E%3Ccircle cx=%2711%27 cy=%2711%27 r=%278%27/%3E%3Cpath d=%27m21 21-4.3-4.3%27/%3E%3C/svg%3E") no-repeat 12px center}'
			. '.chatling-trigger-search input::placeholder{color:#6b7280;opacity:1;text-overflow:ellipsis}'
			. '.chatling-trigger-search input:hover{background-color:#e9ecef}'
			. '.chatling-trigger-search input:focus{outline:none;border-color:#0e7490}'
			. '.chatling-trigger-button{cursor:pointer}'
			. 'button.chatling-trigger-icon{display:inline-flex;align-items:center;justify-content:center;padding:6px;margin:0;border:0;background:none;color:inherit;cursor:pointer;line-height:1}'
			. 'button.chatling-trigger-icon:hover{opacity:.7}'
		. '</style>';
	echo '<script id="chatling-shortcode-js">(function(){var T=' . wp_json_encode( $i18n ) . ';'
		. 'function fb(t){var a=document.createElement("textarea");a.value=t;a.style.cssText="position:fixed;opacity:0";document.body.appendChild(a);a.select();try{document.execCommand("copy");}catch(e){}a.remove();}'
		. 'function copy(t){try{if(navigator.clipboard&&window.isSecureContext){return navigator.clipboard.writeText(t).catch(function(){fb(t);});}}catch(e){}fb(t);return Promise.resolve();}'
		. 'function toast(m){var d=document.getElementById("chatling-toast");if(!d){d=document.createElement("div");d.id="chatling-toast";d.setAttribute("role","status");d.style.cssText="position:fixed;left:50%;bottom:24px;transform:translateX(-50%);max-width:90vw;background:#111827;color:#fff;padding:10px 16px;border-radius:8px;font:14px/1.4 -apple-system,BlinkMacSystemFont,Segoe UI,Roboto,sans-serif;box-shadow:0 4px 16px rgba(0,0,0,.25);z-index:2147483647;transition:opacity .3s";document.body.appendChild(d);}d.textContent=m;d.style.opacity="1";clearTimeout(d._t);d._t=setTimeout(function(){d.style.opacity="0";},7000);}'
		. 'function open(){if(window.Chatling&&typeof Chatling.open==="function"){Chatling.open();return true;}return false;}'
		. 'document.addEventListener("click",function(e){var t=e.target.closest&&e.target.closest("button[data-chatling-open]");if(!t)return;e.preventDefault();if(!open())toast(T.loading);});'
		. 'document.addEventListener("submit",function(e){var f=e.target;if(!f.matches||!f.matches("form[data-chatling-form]"))return;e.preventDefault();e.stopPropagation();var i=f.querySelector("input"),q=i?i.value.trim():"";if(!open()){toast(T.loading);return;}if(q){copy(q).then(function(){var k=/Mac|iPhone|iPad/.test(navigator.userAgent)?"Cmd":"Ctrl";toast(T.copied.replace("%s",k));});}if(i){i.value="";i.blur();}},true);'
		. '})();</script>' . "\n";
}
add_action( 'wp_footer', 'chatling_ai_print_shortcode_assets', 20 );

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
