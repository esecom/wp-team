<?php
/**
 * Deinstallation: Daten nur entfernen, wenn in den Einstellungen gewünscht.
 *
 * @package ESEcom\Team
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$esecom_team_settings = get_option( 'esecom_team_settings', array() );

if ( ! empty( $esecom_team_settings['delete_data'] ) ) {
	// Das Plugin ist bei der Deinstallation nicht geladen: Taxonomien kurz bekannt machen.
	register_taxonomy( 'esecom_team_department', 'esecom_team_member' );
	register_taxonomy( 'esecom_team_location', 'esecom_team_member' );

	$esecom_team_ids = get_posts(
		array(
			'post_type'      => 'esecom_team_member',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	foreach ( $esecom_team_ids as $esecom_team_id ) {
		wp_delete_post( $esecom_team_id, true );
	}

	foreach ( array( 'esecom_team_department', 'esecom_team_location' ) as $esecom_team_taxonomy ) {
		$esecom_team_terms = get_terms(
			array(
				'taxonomy'   => $esecom_team_taxonomy,
				'hide_empty' => false,
				'fields'     => 'ids',
			)
		);
		if ( is_array( $esecom_team_terms ) ) {
			foreach ( $esecom_team_terms as $esecom_team_term ) {
				wp_delete_term( $esecom_team_term, $esecom_team_taxonomy );
			}
		}
	}

	delete_option( 'esecom_team_settings' );
}

delete_option( 'esecom_team_flush_rewrite' );
