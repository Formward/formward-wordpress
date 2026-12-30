<?php
/**
 * Run with wp eval-file on a disposable WordPress site with the plugin active.
 */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$html = do_shortcode( '[formward_form id="sample-form" redirect_url="/thanks" button="Send it"]' );
foreach ( array( 'action="https://forms.formward.eu/f/sample-form"', 'method="POST"', 'name="_gotcha"', 'name="_redirect" value="/thanks"', 'name="email"', 'name="message"', 'Send it' ) as $fragment ) {
	if ( false === strpos( $html, $fragment ) ) {
		WP_CLI::error( 'Shortcode output does not match the submission contract.' );
	}
}

if ( ! current_user_can( 'manage_options' ) ) {
	WP_CLI::error( 'Run as a test administrator with --user.' );
}
require_once ABSPATH . 'wp-admin/includes/admin.php';
$GLOBALS['plugin_page'] = 'formward';
ob_start();
formward_render_settings_page();
$settings = ob_get_clean();
foreach ( array( 'Cloudflare Turnstile', 'hosted form', 'allowed origins' ) as $fragment ) {
	if ( false === strpos( $settings, $fragment ) ) {
		WP_CLI::error( 'Missing CAPTCHA or redirect guidance.' );
	}
}
$plugin = new ReflectionFunction( 'formward_shortcode' );
$file   = $plugin->getFileName();
$meta   = get_plugin_data( $file, false, false );
$readme = file_get_contents( dirname( $file ) . '/readme.txt' );
if ( ! preg_match( '/^Stable tag: (\S+)/m', $readme, $tag ) || $tag[1] !== $meta['Version'] ) {
	WP_CLI::error( 'The packaged readme and plugin header must agree on the version.' );
}
if ( ! preg_match( '/^== External services ==\s*(.*?)(?=^== |\z)/ms', $readme, $services ) ) {
	WP_CLI::error( 'Missing external services section.' );
}
foreach ( array( 'https://forms.formward.eu/f/', 'https://formward.eu/api/v1/forms', 'https://formward.eu/terms', 'https://formward.eu/privacy' ) as $url ) {
	if ( false === strpos( $services[1], $url ) ) {
		WP_CLI::error( 'Missing endpoint or policy link in the external services section.' );
	}
}
WP_CLI::success( 'Shortcode, settings guidance and packaged external service disclosures verified.' );
