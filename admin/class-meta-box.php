<?php
/**
 * Pflegemaske für Mitarbeiterdaten.
 *
 * @package ESEcom\Team
 */

namespace ESEcom\Team\Admin;

use ESEcom\Team\Member;
use ESEcom\Team\Post_Type;
use WP_Post;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Formular über dem Editor und Speichern der Felder.
 */
class Meta_Box {

	private const NONCE = 'esecom_team_member_nonce';

	/**
	 * Hooks.
	 */
	public static function init(): void {
		add_action( 'edit_form_after_title', array( self::class, 'render' ) );
		add_action( 'edit_form_after_editor', array( self::class, 'editor_hint' ) );
		add_action( 'add_meta_boxes_' . Post_Type::NAME, array( self::class, 'clean_up_boxes' ) );
		add_filter( 'wp_insert_post_data', array( self::class, 'set_title' ), 10, 2 );
		add_action( 'save_post_' . Post_Type::NAME, array( self::class, 'save' ), 10, 2 );
	}

	/**
	 * Nicht benötigte Standard-Boxen entfernen, Foto-Box nach oben.
	 */
	public static function clean_up_boxes(): void {
		remove_meta_box( 'postcustom', Post_Type::NAME, 'normal' );
		remove_meta_box( 'slugdiv', Post_Type::NAME, 'normal' );
		remove_meta_box( 'postimagediv', Post_Type::NAME, 'side' );
		add_meta_box( 'postimagediv', __( 'Foto', 'esecom-team' ), 'post_thumbnail_meta_box', Post_Type::NAME, 'side', 'high' );
	}

	/**
	 * Formular ausgeben.
	 *
	 * @param WP_Post $post Beitrag.
	 */
	public static function render( WP_Post $post ): void {
		if ( Post_Type::NAME !== $post->post_type ) {
			return;
		}

		wp_nonce_field( 'esecom_team_save_' . $post->ID, self::NONCE );

		echo '<div class="esecom-team-form">';
		foreach ( Member::field_groups() as $group_key => $group ) {
			printf( '<fieldset class="esecom-team-form__group esecom-team-form__group--%1$s"><legend>%2$s</legend><div class="esecom-team-form__grid">', esc_attr( $group_key ), esc_html( $group['label'] ) );
			foreach ( $group['fields'] as $field => $def ) {
				self::field( $post, $field, $def );
			}
			echo '</div></fieldset>';
		}
		echo '</div>';

		printf( '<h2 class="esecom-team-form__editor-title">%s</h2>', esc_html__( 'Ausführliche Beschreibung', 'esecom-team' ) );
	}

	/**
	 * Hinweis unter dem Editor.
	 *
	 * @param WP_Post $post Beitrag.
	 */
	public static function editor_hint( WP_Post $post ): void {
		if ( Post_Type::NAME !== $post->post_type ) {
			return;
		}

		printf(
			'<p class="description esecom-team-form__hint">%s</p>',
			esc_html__( 'Optional. Erscheint auf der Profilseite und im Mitarbeiter-Block, wenn dort „Ausführliche Beschreibung“ eingeschaltet ist.', 'esecom-team' )
		);
	}

	/**
	 * Ein Eingabefeld.
	 *
	 * @param WP_Post $post  Beitrag.
	 * @param string  $field Feldname.
	 * @param array   $def   Definition.
	 */
	private static function field( WP_Post $post, string $field, array $def ): void {
		$id       = 'esecom-team-' . str_replace( '_', '-', $field );
		$name     = 'esecom_team[' . $field . ']';
		$value    = get_post_meta( $post->ID, Member::meta_key( $field ), true );
		$value    = ( '' === $value && isset( $def['default'] ) ) ? $def['default'] : $value;
		$required = ! empty( $def['required'] );

		printf( '<div class="esecom-team-form__field esecom-team-form__field--%s">', esc_attr( $def['width'] ?? 'full' ) );

		if ( 'checkbox' === $def['type'] ) {
			printf(
				'<label class="esecom-team-form__check"><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s> %4$s</label>',
				esc_attr( $id ),
				esc_attr( $name ),
				checked( (bool) $value, true, false ),
				esc_html( $def['label'] )
			);
		} else {
			printf(
				'<label for="%1$s">%2$s%3$s</label>',
				esc_attr( $id ),
				esc_html( $def['label'] ),
				$required ? ' <span class="required" aria-hidden="true">*</span>' : ''
			);

			if ( 'select' === $def['type'] ) {
				printf( '<select id="%1$s" name="%2$s">', esc_attr( $id ), esc_attr( $name ) );
				foreach ( $def['options'] as $option => $label ) {
					printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $option ), selected( (string) $value, (string) $option, false ), esc_html( $label ) );
				}
				echo '</select>';
			} elseif ( 'textarea' === $def['type'] ) {
				printf(
					'<textarea id="%1$s" name="%2$s" rows="3" placeholder="%3$s">%4$s</textarea>',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( $def['placeholder'] ?? '' ),
					esc_textarea( (string) $value )
				);
			} else {
				printf(
					'<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" placeholder="%5$s" %6$s>',
					esc_attr( $def['type'] ),
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( (string) $value ),
					esc_attr( $def['placeholder'] ?? '' ),
					$required ? 'required' : ''
				);
			}
		}

		if ( ! empty( $def['description'] ) ) {
			printf( '<p class="description">%s</p>', esc_html( $def['description'] ) );
		}

		echo '</div>';
	}

	/**
	 * Gesendete und geprüfte Formulardaten oder null.
	 *
	 * @param int $post_id Beitrags-ID.
	 * @return array<string, mixed>|null
	 */
	private static function submitted( int $post_id ): ?array {
		if ( ! isset( $_POST[ self::NONCE ], $_POST['esecom_team'] ) ) {
			return null;
		}
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE ] ) ), 'esecom_team_save_' . $post_id ) ) {
			return null;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return null;
		}

		$raw = wp_unslash( $_POST['esecom_team'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- wird je Feld in Member::sanitize_value() bereinigt.

		return is_array( $raw ) ? $raw : null;
	}

	/**
	 * Beitragstitel aus Titel, Vor- und Nachname bilden.
	 *
	 * @param array $data    Beitragsdaten.
	 * @param array $postarr Rohdaten.
	 */
	public static function set_title( array $data, array $postarr ): array {
		if ( Post_Type::NAME !== $data['post_type'] || empty( $postarr['ID'] ) ) {
			return $data;
		}

		$raw = self::submitted( (int) $postarr['ID'] );
		if ( null === $raw ) {
			return $data;
		}

		$parts = array_filter(
			array_map(
				static fn( $key ) => sanitize_text_field( (string) ( $raw[ $key ] ?? '' ) ),
				array( 'title', 'first_name', 'last_name' )
			)
		);

		$data['post_title'] = $parts ? implode( ' ', $parts ) : __( '(ohne Namen)', 'esecom-team' );

		return $data;
	}

	/**
	 * Felder speichern.
	 *
	 * @param int     $post_id Beitrags-ID.
	 * @param WP_Post $post    Beitrag.
	 */
	public static function save( int $post_id, WP_Post $post ): void {
		if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) || Post_Type::NAME !== $post->post_type ) {
			return;
		}

		$raw = self::submitted( $post_id );
		if ( null === $raw ) {
			return;
		}

		foreach ( Member::fields() as $field => $def ) {
			$value = Member::sanitize_value( $def['type'], $raw[ $field ] ?? '', $def );
			$key   = Member::meta_key( $field );

			if ( '' === $value || false === $value ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, true === $value ? '1' : $value );
			}
		}

		// Adresse der Profilseite aus dem Namen bilden (Titel setzt bereits set_title()).
		remove_action( 'save_post_' . Post_Type::NAME, array( self::class, 'save' ) );
		Post_Type::sync_title( $post_id );
		add_action( 'save_post_' . Post_Type::NAME, array( self::class, 'save' ), 10, 2 );
	}
}
