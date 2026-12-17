<?php
/**
 * Ausgabe des Blocks „Team-Übersicht“.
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
$esecom_team_slider  = ! empty( $attributes['mobileSlider'] ) && 'compact' !== $esecom_team_options['design'] ? ' esecom-team--slider' : '';

echo wp_kses(
	sprintf(
		'<div %1$s>%2$s</div>',
		get_block_wrapper_attributes(
			array(
				'class' => 'esecom-team ' . Renderer::modifier_classes( $esecom_team_options ) . $esecom_team_slider,
				'style' => $esecom_team_accent ? '--esecom-team-accent:' . $esecom_team_accent : '',
			)
		),
		Renderer::team( $attributes )
	),
	Renderer::allowed_html()
);
