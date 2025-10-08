<?php
/*
Plugin Name: Icey - Only logged in
Plugin URI: https:/icey.se/
Description: Only logged-in users can view the site or REST API when activated.
Author: Icey
Version: 1.0.11
Author URI: https://icey.se/
Text Domain: icey-only-logged-in
Domain Path: /languages
*/

function icey_oli_load_textdomain() {
    load_plugin_textdomain('icey-only-logged-in', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('plugins_loaded', 'icey_oli_load_textdomain');

$icey_oli_options 			= (get_option( 'icey_oli_settings' )) ? get_option( 'icey_oli_settings' ) : "";
$icey_oli_allowed_ips 		= (is_array($icey_oli_options)) ? $icey_oli_options['icey_oli_ips'] : "";
$icey_oli_allowed_ips_array = (!empty($icey_oli_allowed_ips)) ? explode(PHP_EOL, $icey_oli_allowed_ips) : [];
$icey_oli_client_ip 		= trim(filter_var($_SERVER['REMOTE_ADDR'], FILTER_VALIDATE_IP));
$icey_oli_allowed			= false;

if(is_array($icey_oli_allowed_ips_array)){
	foreach($icey_oli_allowed_ips_array as $ipu){
		$ipu = trim($ipu);
		if($icey_oli_client_ip == $ipu){
			$icey_oli_allowed = true;
		}
	}
}

if(!$icey_oli_allowed){
	function icey_oli_frontend() {
		if ( ! is_user_logged_in() ) { auth_redirect(); }
	}
	add_action( 'template_redirect', 'icey_oli_frontend' );

	function icey_oli_rest_api_lock( $result ) {
		if ( ! empty( $result ) ) {
			return $result;
		}
		if ( ! is_user_logged_in() ) {
			return new WP_Error( 'rest_not_logged_in', __('API Requests are only supported for authenticated requests.', 'icey-only-logged-in'), array( 'status' => 401, ) );
		}
		return $result;
	}
	add_filter( 'rest_authentication_errors', 'icey_oli_rest_api_lock' );

	function icey_oli_remove_woocommerce_password_reset_link_change() {
		remove_filter( 'lostpassword_url', 'wc_lostpassword_url', 10, 1 );
	}
	add_action( 'plugins_loaded', 'icey_oli_remove_woocommerce_password_reset_link_change' );
}

function icey_oli_add_admin_menu(  ) { 
	add_options_page( __('Icey - Only logged in', 'icey-only-logged-in'), __('Icey - Only logged in', 'icey-only-logged-in'), 'manage_options', 'icey_-_only_logged_in', 'icey_oli_options_page' );
}
add_action( 'admin_menu', 'icey_oli_add_admin_menu' );

function icey_oli_settings_init(  ) { 
	register_setting( 'pluginPage', 'icey_oli_settings' );
	add_settings_section(
		'icey_oli_pluginPage_section', 
		__( 'Allow users to visit the site without logging in', 'icey-only-logged-in' ), 
		'icey_oli_settings_section_callback', 
		'pluginPage'
	);

	add_settings_field( 
		'icey_oli_ips', 
		__( 'Enter all IPs that should be allowed, one per row', 'icey-only-logged-in' ), 
		'icey_oli_ips_render', 
		'pluginPage', 
		'icey_oli_pluginPage_section' 
	);
}
add_action( 'admin_init', 'icey_oli_settings_init' );

function icey_oli_ips_render(  ) { 
	global $icey_oli_options, $icey_oli_allowed_ips;
	?>
	<textarea id='icey_oli_settings[icey_oli_ips]' name='icey_oli_settings[icey_oli_ips]' rows="4" cols="50"><?php echo esc_textarea($icey_oli_allowed_ips); ?></textarea>
	<?php
}

function icey_oli_settings_section_callback() { 
	$magic_link_hash = hash('ripemd160', get_bloginfo('name')."icey");
	?>
	<p><?php _e('Magic link to add user IP automatically to the list below:', 'icey-only-logged-in'); ?></p>
	<p><a href="<?= plugin_dir_url(__FILE__) ?>icey-only-logged-in-magic.php?key=<?= $magic_link_hash ?>" target="_blank"><?php _e('Right click and copy link', 'icey-only-logged-in'); ?></a></p>
	<?php
}

function icey_oli_options_page() { 
	?>
	<div class="wrap">
		<style>
			#wpbody-content > .wrap{
				background-color: #fff;
				padding: 20px;
			}
			.icey_settings_wrapper{
				display: flex;
				flex-direction: column;
				width: 100%;
				max-width: 800px;
			}
			textarea{
				width: 100%;
			}
			.icey_settings_wrapper .notice-error{
				display: none !important;
			}
		</style>
		<div class="icey_settings_wrapper">
			<form action='options.php' method='post'>
				<h1 class="wp-heading-inline"><?php _e('Icey - Only logged in', 'icey-only-logged-in'); ?></h1>
				<?php
				settings_fields( 'pluginPage' );
				do_settings_sections( 'pluginPage' );
				submit_button();
				?>
			</form>
		</div>
	</div>
	<?php
}

function icey_oli_settings_link( $links ) {
	$url = '/wp-admin/options-general.php?page=icey_-_only_logged_in';
	$settings_link = "<a href='$url'>" . __('Settings', 'icey-only-logged-in') . '</a>';
	array_push(
		$links,
		$settings_link
	);
	return $links;
}
add_filter( 'plugin_action_links_icey-only-logged-in/icey-only-logged-in.php', 'icey_oli_settings_link' );