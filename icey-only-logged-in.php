<?php
/*
Plugin Name: Icey - Only logged in
Plugin URI: https:/icey.se/
Description: Only logged-in users can view the site or REST API when activated.
Author: Icey
Version: 1.0.13
Author URI: https://icey.se/
Text Domain: icey-only-logged-in
Domain Path: /languages
*/

if (!defined('ABSPATH')) { exit; }

function icey_oli_load_textdomain() {
	load_plugin_textdomain('icey-only-logged-in', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('plugins_loaded', 'icey_oli_load_textdomain');

function icey_oli_run_check() {
	$options = get_option('icey_oli_settings', []);
	$allowed_ips = isset($options['icey_oli_ips']) ? $options['icey_oli_ips'] : "";
	$allowed_ips_array = !empty($allowed_ips) ? explode(PHP_EOL, $allowed_ips) : [];
	$client_ip = trim(filter_var($_SERVER['REMOTE_ADDR'], FILTER_VALIDATE_IP));
	$is_allowed = false;

	foreach ($allowed_ips_array as $ip) {
		if (trim($ip) === $client_ip) {
			$is_allowed = true;
			break;
		}
	}

	if (!$is_allowed) {
		add_action('template_redirect', 'icey_oli_frontend');
		add_filter('rest_authentication_errors', 'icey_oli_rest_api_lock');
		add_action('plugins_loaded', 'icey_oli_remove_woocommerce_password_reset_link_change');
	}
}
add_action('init', 'icey_oli_run_check');

function icey_oli_frontend() {
	if (!is_user_logged_in()) {
		auth_redirect();
	}
}

function icey_oli_rest_api_lock($result) {
	if (!empty($result)) {
		return $result;
	}
	if (!is_user_logged_in()) {
		return new WP_Error('rest_not_logged_in', __('API Requests are only supported for authenticated requests.', 'icey-only-logged-in'), array('status' => 401,));
	}
	return $result;
}

function icey_oli_remove_woocommerce_password_reset_link_change() {
	remove_filter('lostpassword_url', 'wc_lostpassword_url', 10, 1);
}

function icey_oli_add_admin_menu() {
	add_options_page(__('Icey - Only logged in', 'icey-only-logged-in'), __('Icey - Only logged in', 'icey-only-logged-in'), 'manage_options', 'icey_-_only_logged_in', 'icey_oli_options_page');
}
add_action('admin_menu', 'icey_oli_add_admin_menu');

function icey_oli_settings_init() {
	register_setting('pluginPage', 'icey_oli_settings');
	add_settings_section(
		'icey_oli_pluginPage_section',
		__('Allow users to visit the site without logging in', 'icey-only-logged-in'),
		'icey_oli_settings_section_callback',
		'pluginPage'
	);
	add_settings_field(
		'icey_oli_ips',
		__('Enter all IPs that should be allowed, one per row', 'icey-only-logged-in'),
		'icey_oli_ips_render',
		'pluginPage',
		'icey_oli_pluginPage_section'
	);
}
add_action('admin_init', 'icey_oli_settings_init');

function icey_oli_ips_render() {
	$options = get_option('icey_oli_settings', []);
	$allowed_ips = isset($options['icey_oli_ips']) ? $options['icey_oli_ips'] : '';
	?>
	<textarea id='icey_oli_settings[icey_oli_ips]' name='icey_oli_settings[icey_oli_ips]' rows="4" cols="50"><?php echo esc_textarea($allowed_ips); ?></textarea>
	<?php
}

function icey_oli_settings_section_callback() {
	$nonce = wp_create_nonce('icey-oli-magic-link-nonce');
	$magic_link_url = plugin_dir_url(__FILE__) . 'icey-only-logged-in-magic.php?_wpnonce=' . $nonce;
	?>
	<p><?php _e('Magic link to add user IP automatically to the list below:', 'icey-only-logged-in'); ?></p>
	<p><a href="<?php echo esc_url($magic_link_url); ?>" target="_blank"><?php _e('Right click and copy link', 'icey-only-logged-in'); ?></a></p>
	<?php
}

function icey_oli_options_page() {
	?>
	<div class="wrap">
		<div class="icey_settings_wrapper">
			<form action='options.php' method='post'>
				<h1 class="wp-heading-inline"><?php _e('Icey - Only logged in', 'icey-only-logged-in'); ?></h1>
				<?php
				settings_fields('pluginPage');
				do_settings_sections('pluginPage');
				submit_button();
				?>
			</form>
		</div>
	</div>
	<?php
}

function icey_oli_admin_styles($hook) {
    if ('settings_page_icey_-_only_logged_in' !== $hook) {
        return;
    }
    wp_enqueue_style('icey-oli-admin', plugin_dir_url(__FILE__) . 'admin.css');
}
add_action('admin_enqueue_scripts', 'icey_oli_admin_styles');

function icey_oli_settings_link($links) {
	$url = admin_url('options-general.php?page=icey_-_only_logged_in');
	$settings_link = "<a href='$url'>" . __('Settings', 'icey-only-logged-in') . '</a>';
	array_push(
		$links,
		$settings_link
	);
	return $links;
}
add_filter('plugin_action_links_icey-only-logged-in/icey-only-logged-in.php', 'icey_oli_settings_link');