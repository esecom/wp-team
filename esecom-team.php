<?php
/**
 * Plugin Name:       ESeCom Team – Staff Directory & Contact Persons
 * Plugin URI:        https://github.com/esecom/wp-team
 * Description:       Manage your team as staff members with photo, position, department and contact details, and show them with blocks for team overviews and single contact persons.
 * Version:           1.0.1
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            ES eCommerce
 * Author URI:        https://es-ecommerce.de
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       esecom-team
 * Domain Path:       /languages
 *
 * Copyright (C) 2026 ES eCommerce – https://es-ecommerce.de
 * Contact / support: support@esecom.de
 *
 * @package ESEcom\Team
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ESECOM_TEAM_VERSION', '1.0.1' );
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
