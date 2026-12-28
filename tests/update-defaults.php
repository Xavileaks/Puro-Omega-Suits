<?php
/** Local-only regression checks; HTTP is mocked and settings/cron/cache are restored. */
if ( PHP_SAPI !== 'cli' || empty( $argv[1] ) ) { exit( "Supply an isolated WordPress directory.\n" ); }
require rtrim( $argv[1], '/\\' ) . '/wp-load.php';
if ( 'local' !== wp_get_environment_type() || is_multisite() ) { exit( "Local single-site environment required.\n" ); }
function defaults_check( $ok, $label ) { if ( ! $ok ) { throw new RuntimeException( $label ); } echo "PASS: $label\n"; }
$original_settings = get_option( 'posu_settings' ); $original_cron = get_option( 'cron' );
$cache_options = array();
foreach ( array( 'posu_github_latest_release', 'posu_github_ten_minute_update_lock', 'posu_github_five_minute_update_lock', 'update_plugins' ) as $key ) {
    foreach ( array( '_site_transient_', '_site_transient_timeout_' ) as $prefix ) { $cache_options[ $prefix . $key ] = get_option( $prefix . $key ); }
}
$requests = 0;
$http = function ( $pre, $args, $url ) use ( &$requests ) {
    if ( 'https://api.github.com/repos/' . POSU_GITHUB_REPOSITORY . '/releases/latest' !== $url ) { return $pre; }
    ++$requests;
    return array( 'response' => array( 'code' => 200 ), 'headers' => array(), 'body' => wp_json_encode( array( 'tag_name' => 'v99.0.0', 'assets' => array( array( 'name' => POSU_GITHUB_RELEASE_ASSET, 'browser_download_url' => 'https://github.com/' . POSU_GITHUB_REPOSITORY . '/releases/download/v99.0.0/' . POSU_GITHUB_RELEASE_ASSET ) ) ) ) );
};
$legacy_schedule = function ( $schedules ) { $schedules['posu_ten_minutes'] = array( 'interval' => 600, 'display' => 'Legacy QA' ); return $schedules; };
add_filter( 'pre_http_request', $http, 10, 3 );
try {
    defaults_check( posu_get_default_settings()['styles']['scrollbar_width'] === '', 'new scrollbar width is unset' );
    delete_option( 'posu_settings' );
    defaults_check( posu_get_settings()['styles']['scrollbar_width'] === '' && posu_sanitize_settings( array() )['styles']['scrollbar_width'] === '', 'fresh settings and missing submitted width stay unset' );
    foreach ( array( 0, 10, 17 ) as $width ) {
        $settings = posu_get_default_settings(); $settings['styles']['scrollbar_width'] = $width; update_option( 'posu_settings', $settings );
        defaults_check( posu_get_settings()['styles']['scrollbar_width'] === $width && posu_sanitize_settings( $settings )['styles']['scrollbar_width'] === $width, "saved width $width remains unchanged" );
    }
    defaults_check( POSU_GITHUB_UPDATE_INTERVAL === 300 && wp_get_schedules()['posu_five_minutes']['interval'] === 300, 'five-minute cron interval registered' );
    posu_github_unschedule_update_checks();
    add_filter( 'cron_schedules', $legacy_schedule );
    wp_schedule_event( time() + 600, 'posu_ten_minutes', 'posu_github_ten_minute_update_check' );
    wp_schedule_event( time() + 3600, 'hourly', 'posu_defaults_qa_unrelated' );
    $unrelated = wp_next_scheduled( 'posu_defaults_qa_unrelated' );
    set_site_transient( 'posu_github_latest_release', array( 'version' => 'old' ), 600 );
    set_site_transient( 'posu_github_ten_minute_update_lock', 1, 600 );
    posu_github_schedule_update_checks();
    $event = wp_get_scheduled_event( POSU_GITHUB_UPDATE_CRON_HOOK );
    defaults_check( false === wp_next_scheduled( 'posu_github_ten_minute_update_check' ) && $event && $event->interval === 300 && $event->schedule === 'posu_five_minutes' && $event->timestamp <= time() + 300, 'existing ten-minute cron migrates to a five-minute event' );
    defaults_check( false === get_site_transient( 'posu_github_latest_release' ) && false === get_site_transient( 'posu_github_ten_minute_update_lock' ), 'migration invalidates the old ten-minute cache and lock' );
    posu_github_schedule_update_checks();
    defaults_check( wp_next_scheduled( POSU_GITHUB_UPDATE_CRON_HOOK ) === $event->timestamp && wp_next_scheduled( 'posu_defaults_qa_unrelated' ) === $unrelated, 'repeated init preserves next check and unrelated cron events' );
    wp_clear_scheduled_hook( POSU_GITHUB_UPDATE_CRON_HOOK );
    wp_schedule_event( time() + 3600, 'hourly', POSU_GITHUB_UPDATE_CRON_HOOK );
    posu_github_schedule_update_checks();
    defaults_check( wp_get_scheduled_event( POSU_GITHUB_UPDATE_CRON_HOOK )->interval === 300, 'mismatched stored interval is repaired' );
    posu_github_get_latest_release(); posu_github_get_latest_release();
    defaults_check( $requests === 1 && abs( get_option( '_site_transient_timeout_posu_github_latest_release' ) - time() - 300 ) <= 2, 'release cache lasts five minutes and avoids duplicate HTTP requests' );
    delete_site_transient( 'posu_github_five_minute_update_lock' );
    posu_github_refresh_update_transient(); posu_github_refresh_update_transient();
    defaults_check( $requests === 1 && abs( get_option( '_site_transient_timeout_posu_github_five_minute_update_lock' ) - time() - 300 ) <= 2, 'admin refresh lock also lasts five minutes' );
    wp_schedule_event( time() + 600, 'posu_ten_minutes', 'posu_github_ten_minute_update_check' );
    posu_github_unschedule_update_checks();
    defaults_check( false === wp_next_scheduled( POSU_GITHUB_UPDATE_CRON_HOOK ) && false === wp_next_scheduled( 'posu_github_ten_minute_update_check' ) && wp_next_scheduled( 'posu_defaults_qa_unrelated' ) === $unrelated, 'deactivation clears both suite schedules, not unrelated events' );
} finally {
    remove_filter( 'pre_http_request', $http, 10 ); remove_filter( 'cron_schedules', $legacy_schedule );
    if ( false === $original_settings ) { delete_option( 'posu_settings' ); } else { update_option( 'posu_settings', $original_settings ); }
    update_option( 'cron', $original_cron );
    foreach ( $cache_options as $key => $value ) { if ( false === $value ) { delete_option( $key ); } else { update_option( $key, $value ); } }
}
