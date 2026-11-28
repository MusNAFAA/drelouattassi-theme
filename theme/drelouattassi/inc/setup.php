<?php
/**
 * Supports du thème, styles, scripts, balise Google.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_image_size( 'dro-wide', 1600, 900, true );
	add_image_size( 'dro-card', 800, 600, true );
	add_image_size( 'dro-portrait', 800, 1000, true );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'dro', get_stylesheet_uri(), array(), DRO_VER );
	wp_enqueue_script( 'dro', DRO_URI . '/assets/js/main.js', array(), DRO_VER, array( 'strategy' => 'defer', 'in_footer' => true ) );
	// Pas de styles de blocs inutiles sur un thème classique.
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
}, 20 );

/** Préchargement des polices utilisées au-dessus de la ligne de flottaison. */
add_action( 'wp_head', function () {
	$file = dro_is_rtl() ? 'readex-pro-arabic-wght-normal.woff2' : 'readex-pro-latin-wght-normal.woff2';
	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( DRO_URI . '/assets/fonts/' . $file ) );
	echo '<meta name="theme-color" content="#14205A">' . "\n";
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( DRO_URI . '/assets/favicon.svg' ) );
}, 1 );

/** Retire les emojis et les liens inutiles du <head>. */
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
} );

/**
 * Balise Google (GTM-, GT- ou G-), jamais chargée pour les utilisateurs connectés.
 */
function dro_gtag_id() {
	$id = strtoupper( trim( (string) dro_opt( 'dro_gtag' ) ) );
	return preg_match( '/^(GTM|GT|G)-[A-Z0-9]+$/', $id ) ? $id : '';
}

add_action( 'wp_head', function () {
	$id = dro_gtag_id();
	if ( ! $id || is_user_logged_in() ) {
		return;
	}
	if ( 0 === strpos( $id, 'GTM-' ) ) {
		printf( "<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','%s');</script>\n", esc_js( $id ) );
		return;
	}
	printf( '<script async src="https://www.googletagmanager.com/gtag/js?id=%s"></script>' . "\n", esc_attr( $id ) );
	printf( "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','%s');</script>\n", esc_js( $id ) );
}, 2 );

add_action( 'wp_body_open', function () {
	$id = dro_gtag_id();
	if ( $id && 0 === strpos( $id, 'GTM-' ) && ! is_user_logged_in() ) {
		printf( '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=%s" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>', esc_attr( $id ) );
	}
} );

/** Ajoute la langue et la direction au <html>. */
add_filter( 'language_attributes', function ( $output ) {
	if ( dro_is_rtl() && false === strpos( $output, 'dir=' ) ) {
		$output .= ' dir="rtl"';
	}
	return $output;
} );

/** Classe body selon la langue. */
add_filter( 'body_class', function ( $c ) {
	$c[] = 'lang-' . dro_lang();
	return $c;
} );

/** Titre : « Dr Narjis El Ouattassi — Ophtalmologue, Rabat » sur l'accueil. */
add_filter( 'document_title_parts', function ( $parts ) {
	if ( is_front_page() ) {
		return array( 'title' => t( 'doctor' ), 'tagline' => t( 'tagline' ) );
	}
	if ( is_post_type_archive( 'dro_soin' ) ) {
		$parts['title'] = t( 'soins_title' );
	}
	$parts['site'] = t( 'doctor' );
	unset( $parts['tagline'] );
	return $parts;
} );
add_filter( 'document_title_separator', function () {
	return '—';
} );

/** Méta description de base. */
add_action( 'wp_head', function () {
	if ( is_front_page() ) {
		$desc = 'ar' === dro_lang()
			? 'طبيبة العيون للكبار والأطفال في حي المنزه بالرباط: الساد، الزرق، الشبكية، النظارات والعدسات، فحص رخصة السياقة.'
			: 'Ophtalmologue adultes et enfants à Hay El Menzeh, Rabat : cataracte, glaucome, rétine, lunettes et lentilles, visite médicale du permis.';
	} elseif ( is_singular() && has_excerpt() ) {
		$desc = get_the_excerpt();
	} else {
		return;
	}
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( $desc ) ) );
}, 3 );
