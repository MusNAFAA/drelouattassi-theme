<?php
/**
 * Thème Dr El Ouattassi — chargeur des modules.
 */
defined( 'ABSPATH' ) || exit;

define( 'DRO_DIR', get_template_directory() );
define( 'DRO_URI', get_template_directory_uri() );
define( 'DRO_VER', (string) filemtime( DRO_DIR . '/style.css' ) );

foreach ( array( 'i18n', 'helpers', 'setup', 'cpt', 'meta', 'customizer', 'security', 'polylang', 'schema' ) as $dro_module ) {
	require_once DRO_DIR . '/inc/' . $dro_module . '.php';
}
