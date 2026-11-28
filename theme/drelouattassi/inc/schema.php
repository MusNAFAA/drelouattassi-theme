<?php
/**
 * Données structurées schema.org (Physician / Ophthalmology).
 */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', function () {
	if ( ! is_front_page() ) {
		return;
	}
	$days  = array( 1 => 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' );
	$hours = array();
	foreach ( $days as $n => $name ) {
		foreach ( dro_hours( $n ) as $r ) {
			$hours[] = array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => $name,
				'opens'     => $r[0],
				'closes'    => $r[1],
			);
		}
	}
	$data = array(
		'@context'                  => 'https://schema.org',
		'@type'                     => 'Physician',
		'@id'                       => home_url( '/#physician' ),
		'name'                      => 'Dr Narjis El Ouattassi',
		'alternateName'             => 'الدكتورة نرجس الوطاسي',
		'medicalSpecialty'          => 'Ophthalmology',
		'url'                       => dro_home(),
		'telephone'                 => '+' . dro_intl( dro_opt( 'dro_tel' ) ),
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'N° 692 (RDC), Avenue des Forces Armées Royales, Hay El Menzeh',
			'addressLocality' => 'Rabat',
			'postalCode'      => '10000',
			'addressCountry'  => 'MA',
		),
		'geo'                       => array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => (float) dro_opt( 'dro_lat' ),
			'longitude' => (float) dro_opt( 'dro_lng' ),
		),
		'openingHoursSpecification' => $hours,
		'hasMap'                    => dro_opt( 'dro_maps_url' ),
		'sameAs'                    => array_values( array_filter( array( dro_opt( 'dro_facebook' ) ) ) ),
		'availableLanguage'         => array( 'fr', 'ar' ),
	);
	$portrait = (int) get_theme_mod( 'dro_img_portrait' );
	if ( $portrait ) {
		$data['image'] = wp_get_attachment_image_url( $portrait, 'large' );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
} );
