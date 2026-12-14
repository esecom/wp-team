# ESeCom Team – Staff Directory & Contact Persons

![Banner](.wordpress-org/banner-1544x500.png)

WordPress plugin by [ES eCommerce](https://es-ecommerce.de) to manage staff members and show them with two blocks:

- **Team Overview** – all or selected departments/locations, columns, sorting, filter buttons, search, grouping by department
- **Staff Member** – a single contact person, e.g. on contact or product pages

Five designs (card, minimal, side by side, overlay, compact list), five photo formats (portrait, square, landscape, round, none), optional profile pages and vCard download. German translation included.

## Development

```bash
npm install
npm run build        # builds the blocks into build/
npm run start        # watch mode
composer install
composer lint        # PHP_CodeSniffer with WordPress Coding Standards
npm run plugin-zip   # installable ZIP
```

Requires WordPress 6.5+ and PHP 8.1+. Source of the blocks lives in `src/`, shared PHP rendering in `includes/class-renderer.php`.
Assets for the WordPress.org plugin page are in `.wordpress-org/`.

## Support

Use the WordPress.org support forum or write to support@esecom.de.

## License

GPL-2.0-or-later © ES eCommerce
