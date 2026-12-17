=== ESeCom Team – Staff Directory & Contact Persons ===
Contributors: esecom
Tags: team, staff, employees, contact person, block
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Manage your staff with photo, position, department and contact details. Show them with blocks: team overview with filter and single contact person.

== Description ==

ESeCom Team adds a clean staff directory to WordPress. Staff members are maintained in a simple form – no page builder knowledge needed – and displayed with two blocks: a **Team Overview** and a single **Staff Member** (for example as "Your contact person" on a product or contact page).

= Staff members =

* Salutation, academic title, first and last name, position
* Responsibilities / short info, spoken languages
* Phone, mobile, email, LinkedIn and XING
* Photo with adjustable focus (top, center, bottom), so heads are never cut off
* Optional detailed description for a profile page
* Departments and locations – a person can belong to several
* Hide a person from team overviews while still using them as a single contact person
* Drag & drop order (Team → Order)

= Team Overview block =

* Show all staff members or only selected departments and locations
* Add individual staff members to that selection, e.g. all of sales plus the managing director for a project page
* 1 to 6 columns, automatically fewer on small screens
* Sort by custom order, last name or first name
* Department filter buttons and a live search field
* Group by department with headings

= Staff Member block =

* Pick any staff member with a searchable dropdown
* Optional small heading such as "Your contact person"
* Optionally include the detailed description

= Designs for both blocks =

* 5 designs: card, minimal, side by side, overlay and compact list
* 5 photo formats: portrait, square, landscape, round or no photo
* Toggle every detail on or off per block
* Accent color globally and per block, plus the usual block color, spacing and typography settings

= More =

* Optional profile page for each staff member (address configurable, e.g. /team/jane-doe/)
* Optional vCard download ("save contact")
* Email addresses are protected against simple spam bots
* Initials placeholder for staff members without a photo
* Works with block themes and classic themes, no external services, no tracking
* German translation included

== Installation ==

1. Install the plugin via Plugins → Add New, or upload the ZIP file, and activate it.
2. Create departments (and locations, if needed) under Team.
3. Add your staff members under Team → Add new staff member.
4. Insert the block "Team Overview" or "Staff Member" on any page (category "ES eCommerce").
5. Optional: adjust accent color, profile pages and vCard download under Team → Settings.

== Frequently Asked Questions ==

= Does it work with my theme? =

Yes. The blocks bring their own styles and inherit fonts and colors from your theme. They work with block themes and with classic themes that support the block editor.

= Is there a shortcode? =

No. The plugin is built for the block editor and offers two blocks. Page builders that can render blocks can use them as well.

= How do I change the order of the staff members? =

Go to Team → Order and drag the staff members into position. The order is saved immediately and used by all blocks set to "Custom order". Alternatively, sort a block by last or first name.

= What happens to my data when I delete the plugin? =

By default nothing is deleted. If you want a clean removal, enable "When deleting the plugin" under Team → Settings first. Photos in the media library are always kept.

= Can I use it on a multilingual site? =

All texts are translatable. The staff member post type and taxonomies are public in the REST API, so multilingual plugins such as WPML or Polylang can translate the entries like other content.

= Are email addresses visible to spam bots? =

Email addresses are encoded with WordPress' antispambot() function. This stops simple harvesters, but no technique can protect an address that is shown on a public website completely.

== Screenshots ==

1. Team overview in the card design with department filter and search.
2. Design overview: minimal with round photos, side by side, overlay and compact list.
3. Contact person block on a contact page.
4. Block settings in the editor with design and photo format pickers.
5. Edit screen of a staff member.
6. Drag & drop order of the staff members.

== Source code ==

The editor scripts in the build/ folder are compiled. The human-readable source is included in the src/ folder and available at https://github.com/esecom/wp-team.

To build it yourself, run `npm install && npm run build` in the plugin folder.

== Changelog ==

= 1.1.1 =
* Security: Block output is now escaped with wp_kses() right before it is printed, email addresses are escaped after antispambot().

= 1.1.0 =
* New: Team Overview option "Swipe sideways on phones" – on narrow screens the cards sit side by side and can be swiped.
* Fix: Names on overlay cards line up at the same height; theme paragraph spacing (e.g. Kadence) no longer adds space to hidden details.
* Tweak: Softer gradient on overlay cards, so more of the photo shows.

= 1.0.1 =
* Fix: Names now use the card's text colour instead of the theme's heading colour (e.g. dark names on dark overlay cards with Kadence).
* Fix: The search field no longer shows a second border when the theme styles search inputs (e.g. Kadence).

= 1.0.0 =
* First release.

== Copyright ==

Copyright (C) 2026 ES eCommerce – https://es-ecommerce.de
Support: support@esecom.de
