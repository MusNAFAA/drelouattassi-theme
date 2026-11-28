<?php
/**
 * Contenus personnalisés : les soins (spécialités et pathologies).
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'dro_soin', array(
		'labels'        => array(
			'name'          => 'Soins',
			'singular_name' => 'Soin',
			'add_new_item'  => 'Ajouter un soin',
			'edit_item'     => 'Modifier le soin',
			'all_items'     => 'Tous les soins',
		),
		'public'        => true,
		'has_archive'   => 'soins',
		'rewrite'       => array( 'slug' => 'soins', 'with_front' => false ),
		'menu_icon'     => 'dashicons-visibility',
		'menu_position' => 5,
		'show_in_rest'  => true,
		'rest_base'     => 'soins',
		// custom-fields est indispensable pour que l'API REST enregistre les métas.
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'custom-fields', 'revisions' ),
		'hierarchical'  => false,
	) );
} );

/** Archive des soins : tri par ordre puis titre, sans pagination. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && $q->is_post_type_archive( 'dro_soin' ) ) {
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
		$q->set( 'posts_per_page', -1 );
	}
} );

/** Soins pour la page d'accueil. */
function dro_get_soins( $limit = -1, $exclude = 0 ) {
	return get_posts( array(
		'post_type'      => 'dro_soin',
		'posts_per_page' => $limit,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'post__not_in'   => $exclude ? array( $exclude ) : array(),
		'no_found_rows'  => true,
	) );
}
