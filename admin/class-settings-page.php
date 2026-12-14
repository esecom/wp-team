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
			__( 'Team settings', 'esecom-team' ),
			__( 'Settings', 'esecom-team' ),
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

		add_settings_section( 'esecom_team_display', __( 'Appearance', 'esecom-team' ), '__return_false', self::SLUG );
		add_settings_section( 'esecom_team_data', __( 'Data', 'esecom-team' ), '__return_false', self::SLUG );

		$fields = array(
			'accent'        => array( __( 'Accent color', 'esecom-team' ), 'esecom_team_display', 'color', __( 'Used for links, icons and filters. Can be overridden per block.', 'esecom-team' ) ),
			'profile_pages' => array( __( 'Profile pages', 'esecom-team' ), 'esecom_team_display', 'checkbox', __( 'Each staff member gets their own page that the blocks can link to.', 'esecom-team' ) ),
			'slug'          => array( __( 'Profile page address', 'esecom-team' ), 'esecom_team_display', 'slug', '' ),
			'vcard'         => array( __( 'vCard download', 'esecom-team' ), 'esecom_team_display', 'checkbox', __( 'Visitors can save contacts as a .vcf file (icon in the card).', 'esecom-team' ) ),
			'delete_data'   => array( __( 'When deleting the plugin', 'esecom-team' ), 'esecom_team_data', 'checkbox', __( 'Remove all staff members, departments, locations and settings. Photos in the media library are kept.', 'esecom-team' ) ),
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
		printf( '<h1>%s</h1>', esc_html__( 'Team settings', 'esecom-team' ) );
		echo '<form method="post" action="options.php">';
		settings_fields( 'esecom_team' );
		do_settings_sections( self::SLUG );
		submit_button();
		echo '</form></div>';
	}
}
