<?php
/**
 * Profilseite eines Mitarbeiters (wenn in den Einstellungen aktiv).
 *
 * @package ESEcom\Team
 */

namespace ESEcom\Team;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stellt die Karte über den Beschreibungstext der Profilseite.
 */
class Profile {

	/**
	 * Hooks.
	 */
	public static function init(): void {
		add_filter( 'the_content', array( self::class, 'content' ), 5 );
		add_action( 'wp_enqueue_scripts', array( self::class, 'assets' ) );
		add_filter( 'render_block', array( self::class, 'hide_theme_parts' ), 10, 2 );
		add_filter( 'post_thumbnail_html', array( self::class, 'hide_thumbnail' ), 10, 2 );
	}

	/**
	 * Teile des Theme-Templates, die auf einer Profilseite doppelt oder unpassend wären
	 * (Beitragsbild, Datum, Autor, Kommentare), ausblenden. Die Karte zeigt das Foto selbst.
	 *
	 * @param string $html  Ausgabe.
	 * @param array  $block Block.
	 */
	public static function hide_theme_parts( string $html, array $block ): string {
		if ( ! is_singular( Post_Type::NAME ) ) {
			return $html;
		}

		$hidden = array( 'core/post-featured-image', 'core/post-date', 'core/post-author', 'core/post-author-name', 'core/post-terms', 'core/comments', 'core/post-comments-form', 'core/post-navigation-link' );

		return in_array( $block['blockName'] ?? '', $hidden, true ) ? '' : $html;
	}

	/**
	 * Beitragsbild klassischer Themes auf der Profilseite ausblenden.
	 *
	 * @param string $html    Ausgabe.
	 * @param int    $post_id Beitrags-ID.
	 */
	public static function hide_thumbnail( string $html, $post_id ): string {
		return ( is_singular( Post_Type::NAME ) && (int) get_queried_object_id() === (int) $post_id ) ? '' : $html;
	}

	/**
	 * Stylesheet auf Profilseiten laden.
	 */
	public static function assets(): void {
		if ( is_singular( Post_Type::NAME ) ) {
			wp_enqueue_style( 'esecom-team' );
		}
	}

	/**
	 * Karte vor dem Beschreibungstext einfügen.
	 *
	 * @param string $content Inhalt.
	 */
	public static function content( string $content ): string {
		if ( ! is_singular( Post_Type::NAME ) || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}

		$member = Member::find( (int) get_the_ID() );
		if ( ! $member ) {
			return $content;
		}

		$options = Renderer::options(
			array(
				'design'          => 'horizontal',
				'imageFormat'     => 'portrait',
				'showLocation'    => true,
				'showLanguages'   => true,
				'showVcard'       => true,
				'showProfileLink' => false,
				'nameTag'         => 'p',
			)
		);

		$card = sprintf(
			'<div class="esecom-team esecom-team-profile %1$s">%2$s</div>',
			esc_attr( Renderer::modifier_classes( $options ) ),
			Renderer::card( $member, $options )
		);

		return wp_kses( $card, Renderer::allowed_html() ) . $content;
	}
}
