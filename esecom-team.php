<?php
/**
 * Plugin Name:       [ESeCom] Team
 * Plugin URI:        https://es-ecommerce.de
 * Description:       Mitarbeiter und Team verwalten: eigener Inhaltstyp mit Foto, Position, Abteilung und Kontaktdaten sowie Blöcke für die Team-Übersicht und einzelne Ansprechpartner.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            Pascal
 * Author URI:        https://es-ecommerce.de
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       esecom-team
 * Domain Path:       /languages
 *
 * Copyright (C) 2026 ES eCommerce – https://es-ecommerce.de
 * Kontakt / Support: support@esecom.de
 *
 * @package ESEcom\Team
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ESECOM_TEAM_VERSION', '1.0.0' );
define( 'ESECOM_TEAM_FILE', __FILE__ );
define( 'ESECOM_TEAM_DIR', plugin_dir_path( __FILE__ ) );
define( 'ESECOM_TEAM_URL', plugin_dir_url( __FILE__ ) );

require_once ESECOM_TEAM_DIR . 'includes/class-settings.php';
require_once ESECOM_TEAM_DIR . 'includes/class-member.php';
require_once ESECOM_TEAM_DIR . 'includes/class-post-type.php';
require_once ESECOM_TEAM_DIR . 'includes/class-renderer.php';
require_once ESECOM_TEAM_DIR . 'includes/class-blocks.php';
require_once ESECOM_TEAM_DIR . 'includes/class-vcard.php';
require_once ESECOM_TEAM_DIR . 'includes/class-profile.php';
require_once ESECOM_TEAM_DIR . 'admin/class-admin.php';
require_once ESECOM_TEAM_DIR . 'admin/class-meta-box.php';
require_once ESECOM_TEAM_DIR . 'admin/class-order-page.php';
require_once ESECOM_TEAM_DIR . 'admin/class-settings-page.php';

add_action(
	'plugins_loaded',
	static function () {
		load_plugin_textdomain( 'esecom-team', false, dirname( plugin_basename( ESECOM_TEAM_FILE ) ) . '/languages' );

		\ESEcom\Team\Post_Type::init();
		\ESEcom\Team\Blocks::init();
		\ESEcom\Team\Vcard::init();
		\ESEcom\Team\Profile::init();

		if ( is_admin() ) {
			\ESEcom\Team\Admin\Admin::init();
			\ESEcom\Team\Admin\Meta_Box::init();
			\ESEcom\Team\Admin\Order_Page::init();
			\ESEcom\Team\Admin\Settings_Page::init();
		}
	}
);

register_activation_hook(
	__FILE__,
	static function () {
		\ESEcom\Team\Post_Type::register();
		flush_rewrite_rules();
	}
);

register_deactivation_hook(
	__FILE__,
	static function () {
		flush_rewrite_rules();
	}
);
