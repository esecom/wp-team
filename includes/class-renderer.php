<?php
/**
 * Gemeinsame Ausgabe für alle Blöcke und die Profilseite.
 *
 * Eine Mitarbeiter-Karte wird überall mit derselben Funktion erzeugt, damit
 * Designs, Bildformate und Kontaktzeilen an jeder Stelle gleich aussehen.
 *
 * @package ESEcom\Team
 */

namespace ESEcom\Team;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * HTML-Ausgabe.
 */
class Renderer {

	public const DESIGNS = array( 'card', 'minimal', 'horizontal', 'overlay', 'compact' );
	public const FORMATS = array( 'portrait', 'square', 'landscape', 'round', 'none' );

	/**
	 * Anzeige-Optionen mit Standardwerten (entsprechen den Block-Attributen).
	 *
	 * @return array<string, mixed>
	 */
	public static function defaults(): array {
		return array(
			'design'               => 'card',
			'imageFormat'          => 'portrait',
			'showPosition'         => true,
			'showDepartment'       => true,
			'showLocation'         => false,
			'showResponsibilities' => true,
			'showLanguages'        => false,
			'showPhone'            => true,
			'showMobile'           => true,
			'showEmail'            => true,
			'showSocial'           => true,
			'showVcard'            => false,
			'showProfileLink'      => false,
			'showBio'              => false,
			'nameTag'              => 'h3',
		);
	}

	/**
	 * Optionen bereinigen.
	 *
	 * @param array $attributes Block-Attribute.
	 * @return array<string, mixed>
	 */
	public static function options( array $attributes ): array {
		$o = array_merge( self::defaults(), array_intersect_key( $attributes, self::defaults() ) );

		$o['design']      = in_array( $o['design'], self::DESIGNS, true ) ? $o['design'] : 'card';
		$o['imageFormat'] = in_array( $o['imageFormat'], self::FORMATS, true ) ? $o['imageFormat'] : 'portrait';
		$o['nameTag']     = in_array( $o['nameTag'], array( 'h2', 'h3', 'h4', 'p' ), true ) ? $o['nameTag'] : 'h3';

		if ( ! Settings::get( 'vcard' ) ) {
			$o['showVcard'] = false;
		}
		if ( ! Settings::get( 'profile_pages' ) ) {
			$o['showProfileLink'] = false;
		}

		return $o;
	}

	/**
	 * CSS-Klassen für Design und Bildformat (für den Container).
	 *
	 * @param array $o Optionen.
	 */
	public static function modifier_classes( array $o ): string {
		return sprintf( 'esecom-team--design-%1$s esecom-team--image-%2$s', $o['design'], $o['imageFormat'] );
	}

	/**
	 * Eine Mitarbeiter-Karte.
	 *
	 * @param Member $member Mitarbeiter.
	 * @param array  $o      Optionen aus options().
	 */
	public static function card( Member $member, array $o ): string {
		$link = $o['showProfileLink'] ? $member->permalink() : '';
		$name = esc_html( $member->name() );
		$tag  = $o['nameTag'];

		if ( $link ) {
			$name = sprintf( '<a href="%s">%s</a>', esc_url( $link ), $name );
		}

		$html  = sprintf(
			'<article class="esecom-team-card" data-departments="%1$s" data-search="%2$s">',
			esc_attr( implode( ' ', wp_list_pluck( $member->terms( Post_Type::DEPARTMENT ), 'slug' ) ) ),
			esc_attr( mb_strtolower( $member->name() . ' ' . $member->get( 'position' ) . ' ' . $member->term_names( Post_Type::DEPARTMENT ) . ' ' . $member->get( 'responsibilities' ) ) )
		);
		$html .= self::media( $member, $o, $link );
		$html .= '<div class="esecom-team-card__body">';
		$html .= sprintf( '<%1$s class="esecom-team-card__name">%2$s</%1$s>', $tag, $name );

		if ( $o['showPosition'] && $member->get( 'position' ) ) {
			$html .= sprintf( '<p class="esecom-team-card__position">%s</p>', esc_html( $member->get( 'position' ) ) );
		}

		$meta = array();
		if ( $o['showDepartment'] && $member->term_names( Post_Type::DEPARTMENT ) ) {
			$meta[] = $member->term_names( Post_Type::DEPARTMENT );
		}
		if ( $o['showLocation'] && $member->term_names( Post_Type::LOCATION ) ) {
			$meta[] = $member->term_names( Post_Type::LOCATION );
		}
		if ( $meta ) {
			$html .= sprintf( '<p class="esecom-team-card__meta">%s</p>', esc_html( implode( ' · ', $meta ) ) );
		}

		if ( $o['showResponsibilities'] && $member->get( 'responsibilities' ) ) {
			$html .= sprintf( '<p class="esecom-team-card__text">%s</p>', nl2br( esc_html( $member->get( 'responsibilities' ) ) ) );
		}

		if ( $o['showLanguages'] && $member->get( 'languages' ) ) {
			$html .= sprintf(
				'<p class="esecom-team-card__languages">%1$s <span>%2$s</span></p>',
				self::icon( 'language' ),
				esc_html( $member->get( 'languages' ) )
			);
		}

		$html .= self::contact( $member, $o );

		if ( $o['showBio'] && '' !== trim( $member->bio() ) ) {
			$html .= sprintf( '<div class="esecom-team-card__bio">%s</div>', wpautop( wp_kses_post( $member->bio() ) ) );
		}

		$html .= self::actions( $member, $o, $link );
		$html .= '</div></article>';

		return $html;
	}

	/**
	 * Foto bzw. Platzhalter mit Initialen.
	 *
	 * @param Member $member Mitarbeiter.
	 * @param array  $o      Optionen.
	 * @param string $link   Profil-Link oder leer.
	 */
	private static function media( Member $member, array $o, string $link ): string {
		if ( 'none' === $o['imageFormat'] && 'compact' !== $o['design'] ) {
			return '';
		}

		$focus = array(
			'top'    => '50% 15%',
			'center' => '50% 50%',
			'bottom' => '50% 85%',
		);
		$pos   = $focus[ $member->get( 'image_focus' ) ] ?? $focus['top'];
		$image = '';

		if ( $member->image_id() ) {
			$image = wp_get_attachment_image(
				$member->image_id(),
				'compact' === $o['design'] ? 'thumbnail' : 'medium_large',
				false,
				array(
					'class'   => 'esecom-team-card__image',
					'alt'     => $member->name(),
					'style'   => 'object-position:' . $pos,
					'sizes'   => 'compact' === $o['design'] ? '64px' : '(max-width: 600px) 100vw, 400px',
					'loading' => 'lazy',
				)
			);
		}

		if ( '' === $image ) {
			$image = sprintf(
				'<span class="esecom-team-card__placeholder" aria-hidden="true">%s</span>',
				esc_html( $member->initials() )
			);
		}

		if ( $link ) {
			$image = sprintf( '<a href="%1$s" tabindex="-1" aria-hidden="true">%2$s</a>', esc_url( $link ), $image );
		}

		return '<div class="esecom-team-card__media">' . $image . '</div>';
	}

	/**
	 * Kontaktzeilen (Telefon, Mobil, E-Mail).
	 *
	 * @param Member $member Mitarbeiter.
	 * @param array  $o      Optionen.
	 */
	private static function contact( Member $member, array $o ): string {
		$items = array();

		foreach ( array(
			'phone'  => __( 'Phone', 'esecom-team' ),
			'mobile' => __( 'Mobile', 'esecom-team' ),
		) as $field => $label ) {
			$number = (string) $member->get( $field );
			if ( '' !== $number && $o[ 'show' . ucfirst( $field ) ] ) {
				$items[] = sprintf(
					'<li>%1$s<span class="screen-reader-text">%2$s: </span><a href="%3$s">%4$s</a></li>',
					self::icon( $field ),
					esc_html( $label ),
					esc_url( Member::tel_href( $number ), array( 'tel' ) ),
					esc_html( $number )
				);
			}
		}

		$email = (string) $member->get( 'email' );
		if ( '' !== $email && $o['showEmail'] ) {
			// Adresse gegen einfache Spam-Sammler verschleiern.
			$items[] = sprintf(
				'<li>%1$s<span class="screen-reader-text">%2$s: </span><a href="mailto:%3$s">%4$s</a></li>',
				self::icon( 'email' ),
				esc_html__( 'Email', 'esecom-team' ),
				esc_attr( antispambot( $email, 1 ) ),
				esc_html( antispambot( $email ) )
			);
		}

		return $items ? '<ul class="esecom-team-card__contact">' . implode( '', $items ) . '</ul>' : '';
	}

	/**
	 * Symbole für Netzwerke, vCard und Profil.
	 *
	 * @param Member $member Mitarbeiter.
	 * @param array  $o      Optionen.
	 * @param string $link   Profil-Link oder leer.
	 */
	private static function actions( Member $member, array $o, string $link ): string {
		$items = array();

		if ( $o['showSocial'] ) {
			foreach ( array(
				'linkedin' => 'LinkedIn',
				'xing'     => 'XING',
			) as $field => $label ) {
				$url = (string) $member->get( $field );
				if ( '' !== $url ) {
					$items[] = sprintf(
						'<a class="esecom-team-card__icon" href="%1$s" target="_blank" rel="noopener" title="%2$s">%3$s<span class="screen-reader-text">%4$s</span></a>',
						esc_url( $url ),
						/* translators: %s: Network name, e.g. LinkedIn. */
						esc_attr( sprintf( __( '%s profile', 'esecom-team' ), $label ) ),
						self::icon( $field ),
						/* translators: 1: Network name, 2: Person name. */
						esc_html( sprintf( __( '%1$s profile of %2$s', 'esecom-team' ), $label, $member->name() ) )
					);
				}
			}
		}

		if ( $o['showVcard'] ) {
			$items[] = sprintf(
				'<a class="esecom-team-card__icon" href="%1$s" title="%2$s" download>%3$s<span class="screen-reader-text">%4$s</span></a>',
				esc_url( Vcard::url( $member ) ),
				esc_attr__( 'Save contact (vCard)', 'esecom-team' ),
				self::icon( 'vcard' ),
				/* translators: %s: Person name. */
				esc_html( sprintf( __( 'Save contact of %s (vCard)', 'esecom-team' ), $member->name() ) )
			);
		}

		if ( $link ) {
			$items[] = sprintf(
				'<a class="esecom-team-card__more" href="%1$s">%2$s %3$s</a>',
				esc_url( $link ),
				esc_html__( 'Profile', 'esecom-team' ),
				self::icon( 'arrow' )
			);
		}

		return $items ? '<div class="esecom-team-card__actions">' . implode( '', $items ) . '</div>' : '';
	}

	/**
	 * Team-Übersicht (Raster, optional mit Filter, Suche und Gruppen).
	 *
	 * @param array $attributes Block-Attribute.
	 */
	public static function team( array $attributes ): string {
		$o       = self::options( $attributes );
		$depts   = array_map( 'intval', (array) ( $attributes['departments'] ?? array() ) );
		$extra   = array_map( 'intval', (array) ( $attributes['extraMembers'] ?? array() ) );
		$members = Post_Type::query(
			array(
				'departments' => $depts,
				'locations'   => array_map( 'intval', (array) ( $attributes['locations'] ?? array() ) ),
				'add_ids'     => $extra,
				'order_by'    => (string) ( $attributes['orderBy'] ?? 'manual' ),
				'limit'       => (int) ( $attributes['limit'] ?? 0 ),
			)
		);

		// Abteilungen zusätzlich gewählter Mitarbeiter gehören in Filter und Gruppen.
		if ( $depts && $extra ) {
			foreach ( $members as $member ) {
				if ( in_array( $member->id(), $extra, true ) ) {
					$depts = array_merge( $depts, wp_list_pluck( $member->terms( Post_Type::DEPARTMENT ), 'term_id' ) );
				}
			}
			$depts = array_values( array_unique( array_map( 'intval', $depts ) ) );
		}

		if ( ! $members ) {
			return self::notice( __( 'No staff members found. Add staff members under “Team” or change the block filters.', 'esecom-team' ) );
		}

		$html = '';

		$terms = self::terms_for( $members, $depts );
		if ( ! empty( $attributes['showFilter'] ) && count( $terms ) > 1 ) {
			$html .= self::filter_bar( $terms );
		}
		if ( ! empty( $attributes['showSearch'] ) ) {
			$html .= sprintf(
				'<div class="esecom-team__search"><label><span class="screen-reader-text">%1$s</span>%2$s<input type="search" placeholder="%3$s" data-esecom-team-search></label></div>',
				esc_html__( 'Search team', 'esecom-team' ),
				self::icon( 'search' ),
				esc_attr__( 'Name, position or department …', 'esecom-team' )
			);
		}

		if ( ! empty( $attributes['groupByDepartment'] ) && $terms ) {
			$tag      = in_array( $attributes['groupHeadingTag'] ?? 'h2', array( 'h2', 'h3', 'h4' ), true ) ? $attributes['groupHeadingTag'] ?? 'h2' : 'h2';
			$assigned = array();
			foreach ( $terms as $term ) {
				$group = array_filter(
					$members,
					static fn( Member $m ) => in_array( $term->term_id, wp_list_pluck( $m->terms( Post_Type::DEPARTMENT ), 'term_id' ), true )
				);
				if ( ! $group ) {
					continue;
				}
				$assigned = array_merge( $assigned, array_map( static fn( Member $m ) => $m->id(), $group ) );
				$html    .= sprintf(
					'<section class="esecom-team__group" data-group="%1$s"><%2$s class="esecom-team__group-title">%3$s</%2$s>%4$s</section>',
					esc_attr( $term->slug ),
					$tag,
					esc_html( $term->name ),
					self::grid( $group, $o, $attributes )
				);
			}

			$rest = array_filter( $members, static fn( Member $m ) => ! in_array( $m->id(), $assigned, true ) );
			if ( $rest ) {
				$html .= sprintf(
					'<section class="esecom-team__group"><%1$s class="esecom-team__group-title">%2$s</%1$s>%3$s</section>',
					$tag,
					esc_html__( 'Others', 'esecom-team' ),
					self::grid( $rest, $o, $attributes )
				);
			}
		} else {
			$html .= self::grid( $members, $o, $attributes );
		}

		$html .= sprintf( '<p class="esecom-team__empty" hidden>%s</p>', esc_html__( 'No matching staff members found.', 'esecom-team' ) );

		return $html;
	}

	/**
	 * Raster aus Karten.
	 *
	 * @param Member[] $members    Mitarbeiter.
	 * @param array    $o          Optionen.
	 * @param array    $attributes Block-Attribute.
	 */
	private static function grid( array $members, array $o, array $attributes ): string {
		$columns = max( 1, min( 6, (int) ( $attributes['columns'] ?? 3 ) ) );
		$html    = sprintf( '<div class="esecom-team__grid" style="--esecom-team-columns:%d">', 'compact' === $o['design'] ? 1 : $columns );
		foreach ( $members as $member ) {
			$html .= self::card( $member, $o );
		}

		return $html . '</div>';
	}

	/**
	 * Abteilungen, in denen die angezeigten Mitarbeiter sind (Reihenfolge wie im Backend).
	 *
	 * @param Member[] $members  Mitarbeiter.
	 * @param int[]    $selected Im Block gewählte Abteilungen.
	 * @return \WP_Term[]
	 */
	private static function terms_for( array $members, array $selected ): array {
		$used = array();
		foreach ( $members as $member ) {
			foreach ( $member->terms( Post_Type::DEPARTMENT ) as $term ) {
				$used[ $term->term_id ] = true;
			}
		}

		$terms = get_terms(
			array(
				'taxonomy'   => Post_Type::DEPARTMENT,
				'hide_empty' => true,
				'include'    => $selected ? $selected : array_keys( $used ),
				'orderby'    => 'name',
			)
		);

		return is_array( $terms ) && $used ? $terms : array();
	}

	/**
	 * Filter-Schaltflächen nach Abteilung.
	 *
	 * @param \WP_Term[] $terms Abteilungen.
	 */
	private static function filter_bar( array $terms ): string {
		$html = sprintf(
			'<div class="esecom-team__filter" role="group" aria-label="%1$s"><button type="button" class="is-active" aria-pressed="true" data-filter="">%2$s</button>',
			esc_attr__( 'Filter by department', 'esecom-team' ),
			esc_html__( 'All', 'esecom-team' )
		);
		foreach ( $terms as $term ) {
			$html .= sprintf(
				'<button type="button" aria-pressed="false" data-filter="%1$s">%2$s</button>',
				esc_attr( $term->slug ),
				esc_html( $term->name )
			);
		}

		return $html . '</div>';
	}

	/**
	 * Einzelner Mitarbeiter (Ansprechpartner-Box).
	 *
	 * @param array $attributes Block-Attribute.
	 */
	public static function single( array $attributes ): string {
		$member = Member::find( (int) ( $attributes['memberId'] ?? 0 ) );

		if ( ! $member ) {
			return self::notice( __( 'Please select a staff member in the block.', 'esecom-team' ) );
		}

		$o    = self::options( $attributes );
		$html = '';

		if ( ! empty( $attributes['heading'] ) ) {
			$html .= sprintf( '<p class="esecom-team__heading">%s</p>', esc_html( $attributes['heading'] ) );
		}

		return $html . self::card( $member, $o );
	}

	/**
	 * Hinweis nur für Redakteure (im Editor bzw. eingeloggt), Besucher sehen nichts.
	 *
	 * @param string $text Hinweis.
	 */
	private static function notice( string $text ): string {
		if ( ! current_user_can( 'edit_posts' ) ) {
			return '';
		}

		return sprintf( '<p class="esecom-team__notice">%s</p>', esc_html( $text ) );
	}

	/**
	 * Inline-SVG-Symbol.
	 *
	 * @param string $name Symbolname.
	 */
	public static function icon( string $name ): string {
		$paths = array(
			'phone'    => '<path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/>',
			'mobile'   => '<path d="M16 1H8a3 3 0 0 0-3 3v16a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V4a3 3 0 0 0-3-3zm1 17H7V4h10zm-5 4a1.25 1.25 0 1 1 0-2.5 1.25 1.25 0 0 1 0 2.5z"/>',
			'email'    => '<path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z"/>',
			'linkedin' => '<path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zM8.3 18.3V10H5.7v8.3zM7 8.8a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zm11.3 9.5v-4.6c0-2.4-1.3-3.6-3-3.6a2.6 2.6 0 0 0-2.4 1.3V10h-2.6v8.3h2.6v-4.4c0-1.2.2-2.3 1.7-2.3s1.5 1.4 1.5 2.4v4.3z"/>',
			'xing'     => '<path d="M5.6 6.5h3.1l1.8 3.2-2.5 4.4H4.9l2.5-4.4zm9.2-3.5H18l-5 8.9 3.2 5.9H13l-3.2-5.9z"/>',
			'vcard'    => '<path d="M20 3H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zM8.5 7a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM13 17H4v-.8C4 14.6 6.7 14 8.5 14s4.5.6 4.5 2.2zm7-2h-5v-2h5zm0-4h-5V9h5z"/>',
			'language' => '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm6.9 6h-2.9a15.7 15.7 0 0 0-1.4-3.6A8 8 0 0 1 18.9 8zM12 4a14 14 0 0 1 1.9 4h-3.8A14 14 0 0 1 12 4zM4.3 14a8.2 8.2 0 0 1 0-4h3.4a16.5 16.5 0 0 0 0 4zm.8 2h2.9a15.7 15.7 0 0 0 1.4 3.6A8 8 0 0 1 5.1 16zM8 8H5.1a8 8 0 0 1 4.3-3.6A15.7 15.7 0 0 0 8 8zm4 12a14 14 0 0 1-1.9-4h3.8A14 14 0 0 1 12 20zm2.3-6H9.7a14.7 14.7 0 0 1 0-4h4.6a14.7 14.7 0 0 1 0 4zm.3 5.6a15.7 15.7 0 0 0 1.4-3.6h2.9a8 8 0 0 1-4.3 3.6zM16.3 14a16.5 16.5 0 0 0 0-4h3.4a8.2 8.2 0 0 1 0 4z"/>',
			'search'   => '<path d="M15.5 14h-.8l-.3-.3A6.5 6.5 0 1 0 14 15.5l.3.3v.8l5 5 1.5-1.5zm-6 0a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9z"/>',
			'arrow'    => '<path d="M12 4l-1.4 1.4 5.6 5.6H4v2h12.2l-5.6 5.6L12 20l8-8z"/>',
		);

		if ( ! isset( $paths[ $name ] ) ) {
			return '';
		}

		return '<svg class="esecom-team-icon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false" fill="currentColor">' . $paths[ $name ] . '</svg>';
	}

	/**
	 * Erlaubtes HTML für die Ausgabe der Blöcke und der Profilkarte.
	 *
	 * Grundlage ist das Beitrags-HTML von WordPress, ergänzt um Symbole (SVG),
	 * Suchfeld, Filterknöpfe und die Bildattribute für responsive Fotos.
	 *
	 * @return array<string, array<string, bool>>
	 */
	public static function allowed_html(): array {
		static $allowed = null;
		if ( null !== $allowed ) {
			return $allowed;
		}

		$allowed = wp_kses_allowed_html( 'post' );
		$extra   = array(
			'svg'    => array(
				'viewbox'   => true,
				'width'     => true,
				'height'    => true,
				'fill'      => true,
				'focusable' => true,
				'xmlns'     => true,
			),
			'path'   => array(
				'd'    => true,
				'fill' => true,
			),
			'input'  => array(
				'type'        => true,
				'placeholder' => true,
				'name'        => true,
				'value'       => true,
			),
			'label'  => array( 'for' => true ),
			'button' => array( 'type' => true ),
			'img'    => array(
				'srcset'        => true,
				'sizes'         => true,
				'loading'       => true,
				'decoding'      => true,
				'fetchpriority' => true,
			),
			'a'      => array( 'download' => true ),
		);
		foreach ( $extra as $tag => $attributes ) {
			$allowed[ $tag ] = array_merge( $allowed[ $tag ] ?? array(), $attributes );
		}

		// Gemeinsame Attribute für alle Elemente (Filter, Suche, Barrierefreiheit).
		foreach ( $allowed as $tag => $attributes ) {
			$allowed[ $tag ] = array_merge(
				is_array( $attributes ) ? $attributes : array(),
				array(
					'class'            => true,
					'id'               => true,
					'style'            => true,
					'title'            => true,
					'role'             => true,
					'hidden'           => true,
					'tabindex'         => true,
					'data-*'           => true,
					'aria-hidden'      => true,
					'aria-label'       => true,
					'aria-labelledby'  => true,
					'aria-describedby' => true,
					'aria-pressed'     => true,
					'aria-expanded'    => true,
					'aria-controls'    => true,
					'aria-current'     => true,
					'aria-live'        => true,
				)
			);
		}

		return $allowed;
	}
}
