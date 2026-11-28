<?php
/**
 * Customizer : section « Cabinet ».
 */
defined( 'ABSPATH' ) || exit;

add_action( 'customize_register', function ( WP_Customize_Manager $wp ) {
	$wp->add_section( 'dro_cabinet', array(
		'title'       => 'Cabinet',
		'priority'    => 30,
		'description' => 'Coordonnées : elles doivent correspondre exactement à la fiche Google Business.',
	) );
	$wp->add_section( 'dro_images', array(
		'title'    => 'Images de l\'accueil',
		'priority' => 31,
	) );

	$d = dro_defaults();
	$text = array(
		'dro_tel'        => 'Téléphone fixe',
		'dro_whatsapp'   => 'WhatsApp (mobile)',
		'dro_email'      => 'E-mail public',
		'dro_adresse_fr' => 'Adresse (FR)',
		'dro_adresse_ar' => 'Adresse (AR)',
		'dro_reperes_fr' => 'Repères pour venir (FR)',
		'dro_reperes_ar' => 'Repères pour venir (AR)',
		'dro_rdv_fr'     => 'Mode de rendez-vous (FR)',
		'dro_rdv_ar'     => 'Mode de rendez-vous (AR)',
		'dro_urgence_fr' => 'Message d\'urgence (FR, facultatif)',
		'dro_urgence_ar' => 'Message d\'urgence (AR, facultatif)',
		'dro_h_1'        => 'Horaires lundi (ex. 08:30-16:30 ; vide = fermé)',
		'dro_h_2'        => 'Horaires mardi',
		'dro_h_3'        => 'Horaires mercredi',
		'dro_h_4'        => 'Horaires jeudi',
		'dro_h_5'        => 'Horaires vendredi (ex. 08:30-12:15,13:00-17:00)',
		'dro_h_6'        => 'Horaires samedi',
		'dro_h_7'        => 'Horaires dimanche',
		'dro_rating'     => 'Note Google (ex. 4,8)',
		'dro_reviews'    => 'Nombre d\'avis Google',
		'dro_maps_url'   => 'Lien Google Maps (itinéraire)',
		'dro_map_embed'  => 'URL d\'intégration de la carte (chargée au clic)',
		'dro_lat'        => 'Latitude',
		'dro_lng'        => 'Longitude',
		'dro_facebook'   => 'Page Facebook',
		'dro_gtag'       => 'Balise Google (GTM-…, GT-… ou G-…), jamais chargée pour les connectés',
	);
	foreach ( $text as $id => $label ) {
		$is_url = in_array( $id, array( 'dro_maps_url', 'dro_map_embed', 'dro_facebook' ), true );
		$wp->add_setting( $id, array(
			'default'           => $d[ $id ] ?? '',
			'sanitize_callback' => $is_url ? 'esc_url_raw' : ( 'dro_email' === $id ? 'sanitize_email' : 'sanitize_text_field' ),
		) );
		$wp->add_control( $id, array(
			'label'   => $label,
			'section' => 'dro_cabinet',
			'type'    => $is_url ? 'url' : ( 'dro_email' === $id ? 'email' : 'text' ),
		) );
	}

	$images = array(
		'dro_img_facade'   => 'Façade (bandeau sous le hero)',
		'dro_img_enseigne' => 'Signalétique du centre (section La Docteure — pas de portrait)',
		'dro_img_accueil'  => 'Accueil',
		'dro_img_attente'  => 'Salle d\'attente',
		'dro_img_equip'    => 'Équipement (section consultation)',
	);
	foreach ( $images as $id => $label ) {
		$wp->add_setting( $id, array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
		$wp->add_control( new WP_Customize_Media_Control( $wp, $id, array(
			'label'     => $label,
			'section'   => 'dro_images',
			'mime_type' => 'image',
		) ) );
	}
} );
