<?php
require_once('../../../wp-load.php');
require_once('../../../wp-admin/includes/post.php' );

if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'icey-oli-magic-link-nonce')) {
	wp_die('Security check failed!', 'Error', ['response' => 403]);
}

$icey_oli_options = get_option('icey_oli_settings', []);
$icey_oli_allowed_ips = isset($icey_oli_options['icey_oli_ips']) ? explode(PHP_EOL, trim($icey_oli_options['icey_oli_ips'])) : [];
$icey_oli_client_ip = trim(filter_var($_SERVER['REMOTE_ADDR'], FILTER_VALIDATE_IP));
$message = '';

if (!in_array($icey_oli_client_ip, $icey_oli_allowed_ips)) {
	$icey_oli_allowed_ips[] = $icey_oli_client_ip;
	$icey_oli_options['icey_oli_ips'] = implode(PHP_EOL, $icey_oli_allowed_ips);
	update_option('icey_oli_settings', $icey_oli_options);
	$message = __('Success! Your IP has been added.', 'icey-only-logged-in');
} else {
	$message = __('Your IP is already on the list.', 'icey-only-logged-in');
}
?>
<!DOCTYPE html>
<html>
<head>
	<style>
	    body {
			font-family: Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
		}
		section {
			display: flex;
			flex-direction: column;
			justify-content: center;
			align-items: center;
			padding: 30px;
		}
		section > div {
			width: 100%;
			display: flex;
			flex-direction: column;
			max-width: 900px;
			background-color: #222;
			color: #fff;
			padding: 50px 30px;
			text-align: center;
		}
		a {
			color: #fff;
			font-weight: bold;
			transition: 0.4s all;
		}
		a:hover {
			color: #e8355f;
		}
	</style>
</head>
<body>
<section>
	<div>
		<h1><?php echo esc_html($message); ?></h1>
		<p><a href="<?php echo esc_url(get_bloginfo('url')); ?>"><?php _e('Go to site', 'icey-only-logged-in'); ?></a></p>
	</div>
</section>
</body>
</html>