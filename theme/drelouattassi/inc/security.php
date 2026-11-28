<?php
/**
 * Durcissement côté WordPress.
 */
defined( 'ABSPATH' ) || exit;

// XML-RPC coupé, générateur masqué.
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array' );
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
add_filter( 'wp_headers', function ( $h ) {
	unset( $h['X-Pingback'] );
	return $h;
} );

// Commentaires désactivés partout.
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 10 );
add_action( 'init', function () {
	foreach ( get_post_types() as $pt ) {
		if ( post_type_supports( $pt, 'comments' ) ) {
			remove_post_type_support( $pt, 'comments' );
			remove_post_type_support( $pt, 'trackbacks' );
		}
	}
} );
add_action( 'admin_menu', function () {
	remove_menu_page( 'edit-comments.php' );
} );
add_action( 'wp_before_admin_bar_render', function () {
	global $wp_admin_bar;
	$wp_admin_bar->remove_menu( 'comments' );
} );

// Énumération des auteurs : redirection vers l'accueil AVANT la redirection canonique
// de WordPress (sinon /?author=1 révèle l'identifiant dans l'en-tête Location).
add_filter( 'redirect_canonical', function ( $redirect, $requested ) {
	if ( isset( $_GET['author'] ) || false !== strpos( (string) $redirect, '/author/' ) ) {
		return false;
	}
	return $redirect;
}, 1, 2 );
add_action( 'template_redirect', function () {
	if ( ! is_admin() && ( isset( $_GET['author'] ) || is_author() ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 0 );
// Pas de lien auteur dans le flux oEmbed ni ailleurs.
add_filter( 'author_link', function () {
	return home_url( '/' );
} );
add_filter( 'oembed_response_data', function ( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
} );

// API des comptes masquée aux visiteurs.
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		foreach ( array_keys( $endpoints ) as $route ) {
			if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
				unset( $endpoints[ $route ] );
			}
		}
	}
	return $endpoints;
} );
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );

// Erreurs de connexion neutres.
add_filter( 'login_errors', function () {
	return 'Identifiants incorrects.';
} );

// En-têtes de sécurité.
add_action( 'send_headers', function () {
	if ( headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), interest-cohort=()' );
	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=31536000' );
	}
} );

// Pas de sitemap pour les taxonomies inutiles.
add_filter( 'wp_sitemaps_taxonomies', function ( $tax ) {
	unset( $tax['post_tag'], $tax['category'], $tax['post_format'] );
	return $tax;
} );
