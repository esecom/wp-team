<?php
/**
 * Ausgabe des Blocks „Mitarbeiter“.
 *
 * @package ESEcom\Team
 *
 * @var array $attributes Block-Attribute.
 */

use ESEcom\Team\Renderer;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$esecom_team_options = Renderer::options( $attributes );
$esecom_team_accent  = sanitize_hex_color( $attributes['accentColor'] ?? '' );
$esecom_team_html    = Renderer::single( $attributes );

if ( '' === $esecom_team_html ) {
	return;
}

echo wp_kses(
	sprintf(
		'<div %1$s>%2$s</div>',
		get_block_wrapper_attributes(
			array(
				'class' => 'esecom-team ' . Renderer::modifier_classes( $esecom_team_options ),
				'style' => $esecom_team_accent ? '--esecom-team-accent:' . $esecom_team_accent : '',
			)
		),
		$esecom_team_html
	),
	Renderer::allowed_html()
);
