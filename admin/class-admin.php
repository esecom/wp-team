<?php
/**
 * Mitarbeiterliste im Backend: Spalten, Sortierung, Filter, Assets.
 *
 * @package ESEcom\Team
 */

namespace ESEcom\Team\Admin;

use ESEcom\Team\Member;
use ESEcom\Team\Post_Type;
use WP_Query;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Listenansicht und Admin-Assets.
 */
class Admin {

	/**
	 * Hooks.
	 */
	public static function init(): void {
		add_filter( 'manage_' . Post_Type::NAME . '_posts_columns', array( self::class, 'columns' ) );
		add_action( 'manage_' . Post_Type::NAME . '_posts_custom_column', array( self::class, 'column' ), 10, 2 );
		add_filter( 'manage_edit-' . Post_Type::NAME . '_sortable_columns', array( self::class, 'sortable' ) );
		add_action( 'pre_get_posts', array( self::class, 'sort' ) );
		add_action( 'restrict_manage_posts', array( self::class, 'filters' ) );
		add_action( 'admin_enqueue_scripts', array( self::class, 'assets' ) );
		add_filter( 'enter_title_here', array( self::class, 'title_placeholder' ), 10, 2 );
		add_filter( 'post_updated_messages', array( self::class, 'messages' ) );
	}

	/**
	 * Admin-Styles nur auf den Team-Seiten laden.
	 */
	public static function assets(): void {
		$screen = get_current_screen();
		if ( ! $screen || Post_Type::NAME !== $screen->post_type ) {
			return;
		}

		wp_enqueue_style( 'esecom-team-admin', ESECOM_TEAM_URL . 'assets/css/admin.css', array(), ESECOM_TEAM_VERSION );
	}

	/**
	 * Spalten der Liste.
	 *
	 * @param array $columns Spalten.
	 */
	public static function columns( array $columns ): array {
		$new = array(
			'cb'                   => $columns['cb'],
			'esecom_team_photo'    => '<span class="screen-reader-text">' . esc_html__( 'Foto', 'esecom-team' ) . '</span>',
			'title'                => __( 'Name', 'esecom-team' ),
			'esecom_team_position' => __( 'Position', 'esecom-team' ),
		);

		foreach ( $columns as $key => $label ) {
			if ( str_starts_with( $key, 'taxonomy-' ) ) {
				$new[ $key ] = $label;
			}
		}

		$new['esecom_team_contact'] = __( 'Kontakt', 'esecom-team' );
		$new['date']                = $columns['date'];

		return $new;
	}

	/**
	 * Spalteninhalt.
	 *
	 * @param string $column  Spalte.
	 * @param int    $post_id Beitrags-ID.
	 */
	public static function column( string $column, int $post_id ): void {
		$member = new Member( get_post( $post_id ) );

		switch ( $column ) {
			case 'esecom_team_photo':
				if ( $member->image_id() ) {
					echo wp_get_attachment_image( $member->image_id(), array( 48, 48 ), false, array( 'class' => 'esecom-team-admin-photo' ) );
				} else {
					printf( '<span class="esecom-team-admin-photo esecom-team-admin-photo--empty">%s</span>', esc_html( $member->initials() ) );
				}
				break;

			case 'esecom_team_position':
				echo esc_html( (string) $member->get( 'position' ) );
				if ( $member->get( 'hidden' ) ) {
					printf( '<br><span class="esecom-team-admin-badge">%s</span>', esc_html__( 'in Übersichten ausgeblendet', 'esecom-team' ) );
				}
				break;

			case 'esecom_team_contact':
				foreach ( array( 'phone', 'mobile' ) as $field ) {
					if ( $member->get( $field ) ) {
						printf( '%s<br>', esc_html( (string) $member->get( $field ) ) );
					}
				}
				if ( $member->get( 'email' ) ) {
					printf( '<a href="mailto:%1$s">%1$s</a>', esc_html( (string) $member->get( 'email' ) ) );
				}
				break;
		}
	}

	/**
	 * Sortierbare Spalten.
	 *
	 * @param array $columns Spalten.
	 */
	public static function sortable( array $columns ): array {
		$columns['title']                = 'esecom_last_name';
		$columns['esecom_team_position'] = 'esecom_position';

		return $columns;
	}

	/**
	 * Sortierung der Liste (Standard: eigene Reihenfolge).
	 *
	 * @param WP_Query $query Abfrage.
	 */
	public static function sort( WP_Query $query ): void {
		if ( ! is_admin() || ! $query->is_main_query() || Post_Type::NAME !== $query->get( 'post_type' ) ) {
			return;
		}

		$orderby = $query->get( 'orderby' );
		$map     = array(
			'esecom_last_name' => 'last_name',
			'esecom_position'  => 'position',
		);

		if ( isset( $map[ $orderby ] ) ) {
			$query->set( 'meta_key', Member::meta_key( $map[ $orderby ] ) ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			$query->set( 'orderby', 'meta_value' );
		} elseif ( ! $orderby ) {
			$query->set(
				'orderby',
				array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				)
			);
		}
	}

	/**
	 * Filter nach Abteilung und Standort über der Liste.
	 *
	 * @param string $post_type Inhaltstyp.
	 */
	public static function filters( string $post_type ): void {
		if ( Post_Type::NAME !== $post_type ) {
			return;
		}

		foreach ( array( Post_Type::DEPARTMENT, Post_Type::LOCATION ) as $taxonomy ) {
			$tax = get_taxonomy( $taxonomy );
			if ( ! $tax || ! wp_count_terms( array( 'taxonomy' => $taxonomy ) ) ) {
				continue;
			}

			wp_dropdown_categories(
				array(
					'taxonomy'        => $taxonomy,
					'name'            => $taxonomy,
					'value_field'     => 'slug',
					'show_option_all' => $tax->labels->all_items,
					'selected'        => sanitize_title( wp_unslash( $_GET[ $taxonomy ] ?? '' ) ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					'hierarchical'    => true,
					'hide_empty'      => false,
				)
			);
		}
	}

	/**
	 * Platzhalter (falls ein Theme den Titel doch zeigt).
	 *
	 * @param string   $text Text.
	 * @param \WP_Post $post Beitrag.
	 */
	public static function title_placeholder( string $text, $post ): string {
		return Post_Type::NAME === $post->post_type ? __( 'Name', 'esecom-team' ) : $text;
	}

	/**
	 * Meldungen nach dem Speichern.
	 *
	 * @param array $messages Meldungen.
	 */
	public static function messages( array $messages ): array {
		$saved                          = __( 'Mitarbeiter gespeichert.', 'esecom-team' );
		$messages[ Post_Type::NAME ]    = array_fill( 1, 10, $saved );
		$messages[ Post_Type::NAME ][6] = __( 'Mitarbeiter veröffentlicht.', 'esecom-team' );

		return $messages;
	}
}
