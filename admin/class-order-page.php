<?php
/**
 * Reihenfolge der Mitarbeiter per Drag & Drop.
 *
 * @package ESEcom\Team
 */

namespace ESEcom\Team\Admin;

use ESEcom\Team\Member;
use ESEcom\Team\Post_Type;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Unterseite „Reihenfolge“.
 */
class Order_Page {

	private const SLUG   = 'esecom-team-order';
	private const ACTION = 'esecom_team_save_order';

	/**
	 * Hooks.
	 */
	public static function init(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( self::class, 'assets' ) );
		add_action( 'wp_ajax_' . self::ACTION, array( self::class, 'save' ) );
	}

	/**
	 * Menüpunkt.
	 */
	public static function menu(): void {
		add_submenu_page(
			'edit.php?post_type=' . Post_Type::NAME,
			__( 'Reihenfolge', 'esecom-team' ),
			__( 'Reihenfolge', 'esecom-team' ),
			'edit_others_posts',
			self::SLUG,
			array( self::class, 'render' )
		);
	}

	/**
	 * Skript nur auf dieser Seite.
	 *
	 * @param string $hook Seiten-Hook.
	 */
	public static function assets( string $hook ): void {
		if ( ! str_ends_with( $hook, self::SLUG ) ) {
			return;
		}

		wp_enqueue_script( 'esecom-team-order', ESECOM_TEAM_URL . 'assets/js/order.js', array( 'jquery', 'jquery-ui-sortable' ), ESECOM_TEAM_VERSION, true );
		wp_localize_script(
			'esecom-team-order',
			'esecomTeamOrder',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'action'  => self::ACTION,
				'nonce'   => wp_create_nonce( self::ACTION ),
				'saving'  => __( 'Wird gespeichert …', 'esecom-team' ),
				'saved'   => __( 'Reihenfolge gespeichert.', 'esecom-team' ),
				'error'   => __( 'Speichern fehlgeschlagen. Bitte Seite neu laden.', 'esecom-team' ),
			)
		);
	}

	/**
	 * Seite ausgeben.
	 */
	public static function render(): void {
		$members = Post_Type::query( array( 'include_hidden' => true ) );

		echo '<div class="wrap esecom-team-order">';
		printf( '<h1>%s</h1>', esc_html__( 'Reihenfolge der Mitarbeiter', 'esecom-team' ) );
		printf(
			'<p class="description">%s</p>',
			esc_html__( 'Mitarbeiter mit der Maus an die gewünschte Stelle ziehen. Die Reihenfolge wird sofort gespeichert und gilt für alle Blöcke mit der Sortierung „Eigene Reihenfolge“.', 'esecom-team' )
		);
		echo '<p class="esecom-team-order__status" role="status" aria-live="polite"></p>';

		if ( ! $members ) {
			printf( '<p>%s</p>', esc_html__( 'Noch keine veröffentlichten Mitarbeiter.', 'esecom-team' ) );
			echo '</div>';
			return;
		}

		echo '<ul class="esecom-team-order__list">';
		foreach ( $members as $member ) {
			printf(
				'<li data-id="%1$d"><span class="dashicons dashicons-menu" aria-hidden="true"></span>%2$s<span class="esecom-team-order__name">%3$s</span><span class="esecom-team-order__meta">%4$s</span></li>',
				(int) $member->id(),
				$member->image_id()
					? wp_get_attachment_image( $member->image_id(), array( 40, 40 ), false, array( 'class' => 'esecom-team-admin-photo' ) )
					: sprintf( '<span class="esecom-team-admin-photo esecom-team-admin-photo--empty">%s</span>', esc_html( $member->initials() ) ),
				esc_html( $member->name() ),
				esc_html( implode( ' · ', array_filter( array( (string) $member->get( 'position' ), $member->term_names( Post_Type::DEPARTMENT ) ) ) ) )
			);
		}
		echo '</ul></div>';
	}

	/**
	 * Neue Reihenfolge speichern (AJAX).
	 */
	public static function save(): void {
		check_ajax_referer( self::ACTION, 'nonce' );

		if ( ! current_user_can( 'edit_others_posts' ) ) {
			wp_send_json_error( null, 403 );
		}

		$ids = isset( $_POST['ids'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['ids'] ) ) : array();

		global $wpdb;
		foreach ( $ids as $position => $id ) {
			if ( get_post_type( $id ) !== Post_Type::NAME || ! current_user_can( 'edit_post', $id ) ) {
				continue;
			}
			$wpdb->update( $wpdb->posts, array( 'menu_order' => $position ), array( 'ID' => $id ), array( '%d' ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( $id );
		}

		wp_send_json_success();
	}
}
