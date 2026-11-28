<?php
/**
 * Fonctions utilitaires.
 */
defined( 'ABSPATH' ) || exit;

/** Langue courante : 'fr' ou 'ar'. */
function dro_lang() {
	if ( function_exists( 'pll_current_language' ) ) {
		$l = pll_current_language( 'slug' );
		if ( $l ) {
			return 'ar' === $l ? 'ar' : 'fr';
		}
	}
	return ( 0 === strpos( determine_locale(), 'ar' ) ) ? 'ar' : 'fr';
}

function dro_is_rtl() {
	return 'ar' === dro_lang();
}

/** Valeurs par défaut du Customizer (section Cabinet). */
function dro_defaults() {
	return array(
		'dro_tel'          => '05 37 29 28 28',
		'dro_whatsapp'     => '06 66 92 80 73',
		'dro_email'        => 'dr.elouattassi@gmail.com',
		'dro_adresse_fr'   => 'N° 692 (RDC), avenue des Forces Armées Royales, Hay El Menzeh, Rabat 10000',
		'dro_adresse_ar'   => 'رقم 692 (الطابق الأرضي)، شارع القوات المسلحة الملكية، حي المنزه، الرباط 10000',
		'dro_reperes_fr'   => 'Entre le magasin de jouets Youpi et le restaurant La Piccola Italia.',
		'dro_reperes_ar'   => 'بين متجر الألعاب Youpi ومطعم La Piccola Italia.',
		'dro_rdv_fr'       => 'Rendez-vous par téléphone ou WhatsApp.',
		'dro_rdv_ar'       => 'المواعيد عبر الهاتف أو واتساب.',
		'dro_urgence_fr'   => '',
		'dro_urgence_ar'   => '',
		'dro_h_1'          => '08:30-16:30',
		'dro_h_2'          => '08:30-16:30',
		'dro_h_3'          => '08:30-16:30',
		'dro_h_4'          => '08:30-16:30',
		'dro_h_5'          => '08:30-12:15,13:00-17:00',
		'dro_h_6'          => '08:30-12:00',
		'dro_h_7'          => '',
		'dro_rating'       => '4,8',
		'dro_reviews'      => '193',
		'dro_maps_url'     => 'https://maps.google.com/?cid=18026538574698520337',
		'dro_map_embed'    => 'https://maps.google.com/maps?q=Dr+Narjis+EL+OUATTASSI+-+Ophtalmologue+Rabat&ll=33.9780917,-6.8916227&z=17&output=embed',
		'dro_lat'          => '33.9780917',
		'dro_lng'          => '-6.8916227',
		'dro_facebook'     => 'https://www.facebook.com/drelouattassi',
		'dro_gtag'         => '',
	);
}

/**
 * Lit une option du Customizer. Si $bilingual, ajoute _fr ou _ar selon la langue.
 */
function dro_opt( $key, $bilingual = false ) {
	if ( $bilingual ) {
		$key .= '_' . dro_lang();
	}
	$d = dro_defaults();
	return get_theme_mod( $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

/** Enveloppe un fragment (horaires, numéros) pour qu'il ne s'inverse pas en arabe. */
function dro_ltr( $text ) {
	return '<span class="ltr" dir="ltr">' . esc_html( $text ) . '</span>';
}

/** Numéro au format international pour tel: et wa.me. */
function dro_intl( $number ) {
	$digits = preg_replace( '/\D+/', '', (string) $number );
	if ( 0 === strpos( $digits, '0' ) ) {
		$digits = '212' . substr( $digits, 1 );
	}
	return $digits;
}

function dro_tel_href() {
	return 'tel:+' . dro_intl( dro_opt( 'dro_tel' ) );
}

function dro_wa_href() {
	return 'https://wa.me/' . dro_intl( dro_opt( 'dro_whatsapp' ) );
}

/**
 * Plages horaires d'un jour (1 = lundi … 7 = dimanche) : [ ['08:30','16:30'], … ].
 */
function dro_hours( $day ) {
	$raw   = trim( (string) dro_opt( 'dro_h_' . (int) $day ) );
	$out   = array();
	if ( '' === $raw ) {
		return $out;
	}
	foreach ( explode( ',', $raw ) as $range ) {
		$p = array_map( 'trim', explode( '-', $range ) );
		if ( 2 === count( $p ) && preg_match( '/^\d{1,2}:\d{2}$/', $p[0] ) && preg_match( '/^\d{1,2}:\d{2}$/', $p[1] ) ) {
			$out[] = $p;
		}
	}
	return $out;
}

/** Plages d'un jour en HTML (enveloppées LTR). */
function dro_hours_html( $day ) {
	$ranges = dro_hours( $day );
	if ( ! $ranges ) {
		return esc_html( t( 'closed' ) );
	}
	$parts = array();
	foreach ( $ranges as $r ) {
		$parts[] = dro_ltr( $r[0] . ' – ' . $r[1] );
	}
	return implode( ' ' . esc_html( t( 'and' ) ) . ' ', $parts );
}

/**
 * Lignes du tableau des horaires, en regroupant les jours consécutifs identiques.
 */
function dro_hours_rows() {
	$rows = array();
	for ( $d = 1; $d <= 7; $d++ ) {
		$key = (string) dro_opt( 'dro_h_' . $d );
		$last = end( $rows );
		if ( $last && $last['key'] === $key ) {
			$rows[ key( $rows ) ]['to'] = $d;
		} else {
			$rows[] = array( 'from' => $d, 'to' => $d, 'key' => $key );
		}
	}
	foreach ( $rows as &$r ) {
		$label = t( 'day_' . $r['from'] );
		if ( $r['to'] > $r['from'] ) {
			$label .= ( $r['to'] - $r['from'] > 1 ? ' ' . t( 'to' ) . ' ' : ', ' ) . t( 'day_' . $r['to'] );
		}
		$r['label'] = $label;
		$r['html']  = dro_hours_html( $r['from'] );
		$r['open']  = (bool) dro_hours( $r['from'] );
	}
	return $rows;
}

/**
 * Statut d'ouverture actuel (fuseau du site).
 */
function dro_open_status() {
	$now  = current_datetime();
	$day  = (int) $now->format( 'N' );
	$hm   = $now->format( 'H:i' );
	$today = dro_hours( $day );
	foreach ( $today as $r ) {
		if ( $hm >= sprintf( '%05s', $r[0] ) && $hm < sprintf( '%05s', $r[1] ) ) {
			return array( 'open' => true, 'text' => sprintf( esc_html( t( 'open_until' ) ), dro_ltr( $r[1] ) ) );
		}
	}
	// Prochaine ouverture.
	for ( $i = 0; $i < 7; $i++ ) {
		$d      = ( ( $day - 1 + $i ) % 7 ) + 1;
		$ranges = dro_hours( $d );
		foreach ( $ranges as $r ) {
			if ( 0 === $i && $hm >= $r[0] ) {
				continue;
			}
			$when = 0 === $i ? t( 'today' ) : ( 1 === $i ? t( 'tomorrow' ) : mb_strtolower( t( 'day_' . $d ) ) );
			return array( 'open' => false, 'text' => sprintf( esc_html( t( 'opens_at' ) ), esc_html( $when ), dro_ltr( $r[0] ) ) );
		}
	}
	return array( 'open' => false, 'text' => esc_html( t( 'closed_now' ) ) );
}

/** Image d'une option du Customizer (ID de pièce jointe). */
function dro_img( $mod, $size, $alt_key, $attrs = array() ) {
	$id = (int) get_theme_mod( $mod );
	if ( ! $id ) {
		return '';
	}
	return wp_get_attachment_image( $id, $size, false, array_merge( array( 'alt' => t( $alt_key ), 'loading' => 'lazy', 'decoding' => 'async' ), $attrs ) );
}

/** URL de l'accueil dans la langue courante. */
function dro_home() {
	return function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
}

/** Icône SVG en ligne. */
function dro_icon( $name ) {
	$p = array(
		'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
		'wa'    => '<path d="M4 20l1.3-4A8 8 0 1 1 8 18.7z"/>',
		'menu'  => '<path d="M4 7h16M4 12h16M10 17h10"/>',
		'close' => '<path d="M6 6l12 12M18 6L6 18"/>',
		'pin'   => '<circle cx="12" cy="10" r="3"/><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/>',
	);
	return '<svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ( $p[ $name ] ?? '' ) . '</svg>';
}

/** Logo (œil) en SVG. */
function dro_logo_svg( $w = 48 ) {
	$h = round( $w * 30 / 52 );
	return '<svg class="logo-eye" width="' . (int) $w . '" height="' . (int) $h . '" viewBox="0 0 52 30" aria-hidden="true"><path d="M2 15C10 4 20 1 26 1s16 3 24 14C42 26 32 29 26 29S10 26 2 15Z" fill="none" stroke="#3CC8F0" stroke-width="3.2"/><circle cx="26" cy="15" r="7.5" fill="#2A3890"/><circle cx="23.5" cy="12.5" r="2" fill="#fff"/></svg>';
}

/**
 * Vidéo YouTube en clic-pour-charger (youtube-nocookie). Shortcode [dro_video id="…"].
 */
function dro_youtube( $id, $title = '' ) {
	$id = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $id );
	if ( ! $id ) {
		return '';
	}
	return sprintf(
		'<div class="yt" data-yt="%1$s"><img src="https://i.ytimg.com/vi/%1$s/hqdefault.jpg" alt="%2$s" loading="lazy"><button type="button" class="yt__play">%3$s</button></div>',
		esc_attr( $id ),
		esc_attr( $title ),
		esc_html( t( 'video_load' ) )
	);
}
add_shortcode( 'dro_video', function ( $atts ) {
	$a = shortcode_atts( array( 'id' => '', 'titre' => '' ), $atts );
	return dro_youtube( $a['id'], $a['titre'] );
} );
