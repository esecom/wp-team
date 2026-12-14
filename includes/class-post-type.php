<?php
/**
 * Inhaltstyp „Mitarbeiter“ und Taxonomien „Abteilung“ und „Standort“.
 *
 * @package ESEcom\Team
 */

namespace ESEcom\Team;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registrierung und Abfragen.
 */
class Post_Type {

	public const NAME       = 'esecom_team_member';
	public const DEPARTMENT = 'esecom_team_department';
	public const LOCATION   = 'esecom_team_location';

	/**
	 * Hooks.
	 */
	public static function init(): void {
		add_action( 'init', array( self::class, 'register' ) );
		add_action( 'init', array( self::class, 'maybe_flush' ), 99 );
		add_filter( 'use_block_editor_for_post_type', array( self::class, 'classic_editor' ), 10, 2 );
		add_action( 'rest_after_insert_' . self::NAME, array( self::class, 'sync_title_after_rest' ) );
	}

	/**
	 * Nach dem Speichern über die REST-API Titel und Adresse aus den Namensfeldern bilden.
	 *
	 * @param \WP_Post $post Beitrag.
	 */
	public static function sync_title_after_rest( \WP_Post $post ): void {
		self::sync_title( (int) $post->ID );
	}

	/**
	 * Beitragstitel und Adresse aus Titel, Vor- und Nachname setzen.
	 *
	 * @param int $post_id Beitrags-ID.
	 */
	public static function sync_title( int $post_id ): void {
		$post   = get_post( $post_id );
		$member = $post ? new Member( $post ) : null;
		if ( ! $member || ! $member->get( 'last_name' ) ) {
			return;
		}

		$title = implode( ' ', array_filter( array( (string) $member->get( 'title' ), (string) $member->get( 'first_name' ), (string) $member->get( 'last_name' ) ) ) );
		$data  = array();

		if ( $title !== $post->post_title ) {
			$data['post_title'] = $title;
		}
		// Adresse nur bilden, solange sie noch nicht sinnvoll gesetzt ist (z. B. nur die ID).
		if ( '' === $post->post_name || is_numeric( $post->post_name ) ) {
			$data['post_name'] = wp_unique_post_slug(
				sanitize_title( $member->get( 'first_name' ) . ' ' . $member->get( 'last_name' ) ),
				$post_id,
				$post->post_status,
				$post->post_type,
				0
			);
		}

		if ( $data ) {
			$data['ID'] = $post_id;
			wp_update_post( wp_slash( $data ) );
		}
	}

	/**
	 * Inhaltstyp, Taxonomien und Meta-Felder registrieren.
	 */
	public static function register(): void {
		$profiles = (bool) Settings::get( 'profile_pages' );

		register_post_type(
			self::NAME,
			array(
				'labels'              => array(
					'name'                  => __( 'Staff members', 'esecom-team' ),
					'singular_name'         => __( 'Staff member', 'esecom-team' ),
					'menu_name'             => __( 'Team', 'esecom-team' ),
					'all_items'             => __( 'All staff members', 'esecom-team' ),
					'add_new'               => __( 'Add new', 'esecom-team' ),
					'add_new_item'          => __( 'Add new staff member', 'esecom-team' ),
					'edit_item'             => __( 'Edit staff member', 'esecom-team' ),
					'new_item'              => __( 'New staff member', 'esecom-team' ),
					'view_item'             => __( 'View profile', 'esecom-team' ),
					'search_items'          => __( 'Search staff members', 'esecom-team' ),
					'not_found'             => __( 'No staff members found.', 'esecom-team' ),
					'not_found_in_trash'    => __( 'No staff members found in trash.', 'esecom-team' ),
					'featured_image'        => __( 'Photo', 'esecom-team' ),
					'set_featured_image'    => __( 'Set photo', 'esecom-team' ),
					'remove_featured_image' => __( 'Remove photo', 'esecom-team' ),
					'use_featured_image'    => __( 'Use as photo', 'esecom-team' ),
					'item_published'        => __( 'Staff member published.', 'esecom-team' ),
					'item_updated'          => __( 'Staff member updated.', 'esecom-team' ),
				),
				'public'              => $profiles,
				'publicly_queryable'  => $profiles,
				'exclude_from_search' => ! $profiles,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => $profiles,
				'show_in_rest'        => true,
				'menu_icon'           => 'dashicons-groups',
				'menu_position'       => 21,
				'supports'            => array( 'editor', 'thumbnail', 'page-attributes', 'custom-fields' ),
				'has_archive'         => false,
				'rewrite'             => $profiles ? array(
					'slug'       => (string) Settings::get( 'slug' ),
					'with_front' => false,
				) : false,
				'capability_type'     => 'post',
			)
		);

		$taxonomies = array(
			self::DEPARTMENT => array(
				'name'     => __( 'Departments', 'esecom-team' ),
				'singular' => __( 'Department', 'esecom-team' ),
				'add'      => __( 'Add new department', 'esecom-team' ),
				'all'      => __( 'All departments', 'esecom-team' ),
				'edit'     => __( 'Edit department', 'esecom-team' ),
				'search'   => __( 'Search departments', 'esecom-team' ),
			),
			self::LOCATION   => array(
				'name'     => __( 'Locations', 'esecom-team' ),
				'singular' => __( 'Location', 'esecom-team' ),
				'add'      => __( 'Add new location', 'esecom-team' ),
				'all'      => __( 'All locations', 'esecom-team' ),
				'edit'     => __( 'Edit location', 'esecom-team' ),
				'search'   => __( 'Search locations', 'esecom-team' ),
			),
		);

		foreach ( $taxonomies as $taxonomy => $label ) {
			register_taxonomy(
				$taxonomy,
				self::NAME,
				array(
					'labels'            => array(
						'name'          => $label['name'],
						'singular_name' => $label['singular'],
						'menu_name'     => $label['name'],
						'all_items'     => $label['all'],
						'add_new_item'  => $label['add'],
						'edit_item'     => $label['edit'],
						'search_items'  => $label['search'],
						'not_found'     => __( 'Nothing created yet.', 'esecom-team' ),
					),
					'hierarchical'      => true,
					'public'            => false,
					'show_ui'           => true,
					'show_admin_column' => true,
					'show_in_rest'      => true,
					'rewrite'           => false,
				)
			);
		}

		foreach ( Member::fields() as $field => $def ) {
			register_post_meta(
				self::NAME,
				Member::meta_key( $field ),
				array(
					'type'              => 'checkbox' === $def['type'] ? 'boolean' : 'string',
					'single'            => true,
					'show_in_rest'      => true,
					'sanitize_callback' => static fn( $value ) => Member::sanitize_value( $def['type'], $value, $def ),
					'auth_callback'     => static fn() => current_user_can( 'edit_posts' ),
				)
			);
		}
	}

	/**
	 * Permalinks nach Änderung der Einstellungen neu aufbauen.
	 */
	public static function maybe_flush(): void {
		if ( get_option( 'esecom_team_flush_rewrite' ) ) {
			delete_option( 'esecom_team_flush_rewrite' );
			flush_rewrite_rules();
		}
	}

	/**
	 * Mitarbeiter werden in einer übersichtlichen Formularmaske gepflegt, nicht im Block-Editor.
	 *
	 * @param bool   $use_block_editor Block-Editor verwenden.
	 * @param string $post_type Inhaltstyp.
	 */
	public static function classic_editor( bool $use_block_editor, string $post_type ): bool {
		return self::NAME === $post_type ? false : $use_block_editor;
	}

	/**
	 * Mitarbeiter abfragen.
	 *
	 * Mit `add_ids` kommen einzelne Mitarbeiter zur Auswahl nach Abteilung/Standort
	 * hinzu (z. B. „alle aus dem Vertrieb + die Geschäftsführerin“). Ausdrücklich
	 * gewählte Mitarbeiter werden auch angezeigt, wenn sie in Listen ausgeblendet sind.
	 *
	 * @param array{departments?: int[], locations?: int[], order_by?: string, limit?: int, include_hidden?: bool, ids?: int[], add_ids?: int[]} $args Filter.
	 * @return Member[]
	 */
	public static function query( array $args = array() ): array {
		$query = array(
			'post_type'              => self::NAME,
			'post_status'            => 'publish',
			'posts_per_page'         => ! empty( $args['limit'] ) ? (int) $args['limit'] : -1,
			'no_found_rows'          => true,
			'update_post_term_cache' => true,
			'meta_query'             => array(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			'tax_query'              => array(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		);

		if ( ! empty( $args['ids'] ) ) {
			$query['post__in'] = array_map( 'intval', $args['ids'] );
		}

		if ( empty( $args['include_hidden'] ) ) {
			$query['meta_query'][] = array(
				'relation' => 'OR',
				array(
					'key'     => Member::meta_key( 'hidden' ),
					'compare' => 'NOT EXISTS',
				),
				array(
					'key'     => Member::meta_key( 'hidden' ),
					'value'   => '1',
					'compare' => '!=',
				),
			);
		}

		foreach ( array(
			'departments' => self::DEPARTMENT,
			'locations'   => self::LOCATION,
		) as $key => $taxonomy ) {
			if ( ! empty( $args[ $key ] ) ) {
				$query['tax_query'][] = array(
					'taxonomy' => $taxonomy,
					'field'    => 'term_id',
					'terms'    => array_map( 'intval', $args[ $key ] ),
				);
			}
		}

		$add_ids = array_filter( array_map( 'intval', (array) ( $args['add_ids'] ?? array() ) ) );
		if ( $add_ids ) {
			$matched             = get_posts(
				array_merge(
					$query,
					array(
						'fields'         => 'ids',
						'posts_per_page' => -1,
					)
				)
			);
			$query['post__in']   = array_values( array_unique( array_merge( array_map( 'intval', $matched ), $add_ids ) ) );
			$query['tax_query']  = array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			$query['meta_query'] = array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		}

		switch ( $args['order_by'] ?? 'manual' ) {
			case 'last_name':
			case 'first_name':
				$query['meta_query']['sort'] = array(
					'key'     => Member::meta_key( $args['order_by'] ),
					'compare' => 'EXISTS',
				);
				$query['orderby']            = array(
					'sort'  => 'ASC',
					'title' => 'ASC',
				);
				break;
			default:
				$query['orderby'] = array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				);
		}

		$posts = get_posts( $query );

		return array_map( static fn( $post ) => new Member( $post ), $posts );
	}
}
