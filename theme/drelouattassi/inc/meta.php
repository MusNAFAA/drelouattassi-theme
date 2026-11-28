<?php
/**
 * Métas des soins (_dro_*), exposées dans l'API REST.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	$text = array(
		'_dro_resume' => 'Résumé en une ligne (liste de l\'accueil)',
		'_dro_avant'  => 'Avant (préparation)',
		'_dro_jour_j' => 'Le jour J',
		'_dro_apres'  => 'Après (suites, précautions)',
	);
	foreach ( $text as $key => $desc ) {
		register_post_meta( 'dro_soin', $key, array(
			'type'              => 'string',
			'description'       => $desc,
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_textarea_field',
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
		) );
	}
} );

/** Boîte de saisie simple dans l'éditeur classique / bloc. */
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'dro_soin_meta', 'Fiche du soin', 'dro_soin_metabox', 'dro_soin', 'normal', 'high' );
} );

function dro_soin_metabox( $post ) {
	wp_nonce_field( 'dro_soin_meta', 'dro_soin_nonce' );
	$fields = array(
		'_dro_resume' => array( 'Résumé (une ligne, affiché sur l\'accueil)', 1 ),
		'_dro_avant'  => array( 'Avant — une étape par ligne (facultatif)', 4 ),
		'_dro_jour_j' => array( 'Le jour J — une étape par ligne (facultatif)', 4 ),
		'_dro_apres'  => array( 'Après — une étape par ligne (facultatif)', 4 ),
	);
	foreach ( $fields as $key => $f ) {
		printf(
			'<p><label for="%1$s"><strong>%2$s</strong></label><br><textarea id="%1$s" name="%1$s" rows="%3$d" style="width:100%%">%4$s</textarea></p>',
			esc_attr( $key ),
			esc_html( $f[0] ),
			(int) $f[1],
			esc_textarea( get_post_meta( $post->ID, $key, true ) )
		);
	}
}

add_action( 'save_post_dro_soin', function ( $post_id ) {
	if ( ! isset( $_POST['dro_soin_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['dro_soin_nonce'] ), 'dro_soin_meta' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( '_dro_resume', '_dro_avant', '_dro_jour_j', '_dro_apres' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
} );

/** Lignes d'une méta multi-lignes. */
function dro_meta_lines( $post_id, $key ) {
	$raw = (string) get_post_meta( $post_id, $key, true );
	return array_values( array_filter( array_map( 'trim', explode( "\n", $raw ) ) ) );
}
