<?php
/**
 * Einstellungsseite.
 *
 * @package ESEcom\Team
 */

namespace ESEcom\Team\Admin;

use ESEcom\Team\Post_Type;
use ESEcom\Team\Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Unterseite „Einstellungen“ über die Settings API.
 */
class Settings_Page {

	private const SLUG = 'esecom-team-settings';

	/**
	 * Hooks.
	 */
	public static function init(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ) );
		add_action( 'admin_init', array( self::class, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( self::class, 'assets' ) );
	}

	/**
	 * Menüpunkt.
	 */
	public static function menu(): void {
		add_submenu_page(
			'edit.php?post_type=' . Post_Type::NAME,
			__( 'Team-Einstellungen', 'esecom-team' ),
			__( 'Einstellungen', 'esecom-team' ),
			'manage_options',
			self::SLUG,
			array( self::class, 'render' )
		);
	}

	/**
	 * Farbwähler laden.
	 *
	 * @param string $hook Seiten-Hook.
	 */
	public static function assets( string $hook ): void {
		if ( ! str_ends_with( $hook, self::SLUG ) ) {
			return;
		}

		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );
		wp_add_inline_script( 'wp-color-picker', 'jQuery(function($){$(".esecom-team-color").wpColorPicker();});' );
	}

	/**
	 * Einstellungen und Felder registrieren.
	 */
	public static function register(): void {
		register_setting(
			'esecom_team',
			Settings::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( Settings::class, 'sanitize' ),
				'default'           => Settings::defaults(),
			)
		);

		add_settings_section( 'esecom_team_display', __( 'Darstellung', 'esecom-team' ), '__return_false', self::SLUG );
		add_settings_section( 'esecom_team_data', __( 'Daten', 'esecom-team' ), '__return_false', self::SLUG );

		$fields = array(
			'accent'        => array( __( 'Akzentfarbe', 'esecom-team' ), 'esecom_team_display', 'color', __( 'Für Links, Symbole und Filter. Kann je Block überschrieben werden.', 'esecom-team' ) ),
			'profile_pages' => array( __( 'Profilseiten', 'esecom-team' ), 'esecom_team_display', 'checkbox', __( 'Jeder Mitarbeiter bekommt eine eigene Seite, die Blöcke können darauf verlinken.', 'esecom-team' ) ),
			'slug'          => array( __( 'Adresse der Profilseiten', 'esecom-team' ), 'esecom_team_display', 'slug', '' ),
			'vcard'         => array( __( 'vCard-Download', 'esecom-team' ), 'esecom_team_display', 'checkbox', __( 'Besucher können Kontakte als .vcf speichern (Symbol in der Karte).', 'esecom-team' ) ),
			'delete_data'   => array( __( 'Beim Löschen des Plugins', 'esecom-team' ), 'esecom_team_data', 'checkbox', __( 'Alle Mitarbeiter, Abteilungen, Standorte und Einstellungen entfernen. Fotos in der Mediathek bleiben erhalten.', 'esecom-team' ) ),
		);

		foreach ( $fields as $key => $field ) {
			add_settings_field(
				'esecom_team_' . $key,
				$field[0],
				array( self::class, 'field' ),
				self::SLUG,
				$field[1],
				array(
					'key'         => $key,
					'type'        => $field[2],
					'description' => $field[3],
					'label_for'   => 'esecom-team-' . $key,
				)
			);
		}
	}

	/**
	 * Ein Feld ausgeben.
	 *
	 * @param array $args Argumente.
	 */
	public static function field( array $args ): void {
		$key   = $args['key'];
		$value = Settings::get( $key );
		$name  = Settings::OPTION . '[' . $key . ']';
		$id    = 'esecom-team-' . $key;

		switch ( $args['type'] ) {
			case 'checkbox':
				printf(
					'<label><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s> %4$s</label>',
					esc_attr( $id ),
					esc_attr( $name ),
					checked( (bool) $value, true, false ),
					esc_html( $args['description'] )
				);
				return;

			case 'color':
				printf( '<input type="text" class="esecom-team-color" id="%1$s" name="%2$s" value="%3$s" data-default-color="%4$s">', esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ), esc_attr( Settings::defaults()['accent'] ) );
				break;

			case 'slug':
				printf(
					'<code>%1$s</code><input type="text" class="regular-text code" id="%2$s" name="%3$s" value="%4$s"><code>/vorname-nachname/</code>',
					esc_html( trailingslashit( home_url() ) ),
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( (string) $value )
				);
				break;
		}

		if ( $args['description'] ) {
			printf( '<p class="description">%s</p>', esc_html( $args['description'] ) );
		}
	}

	/**
	 * Seite ausgeben.
	 */
	public static function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		echo '<div class="wrap">';
		printf( '<h1>%s</h1>', esc_html__( 'Team-Einstellungen', 'esecom-team' ) );
		echo '<form method="post" action="options.php">';
		settings_fields( 'esecom_team' );
		do_settings_sections( self::SLUG );
		submit_button();
		echo '</form></div>';
	}
}
