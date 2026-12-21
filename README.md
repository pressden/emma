# Emma

Emma is a block-based parent theme for WordPress. It's built for full-site editing: settings and styles live in `theme.json`, templates and parts are block markup, and child themes extend it through `theme.json`, patterns and templates rather than PHP overrides.

## Requirements

WordPress 7.2 or later, PHP 8.4 or later.

`Update URI` in `style.css` points at this repository, so WordPress never offers a wordpress.org theme that happens to share the `emma` slug as an update.

## Structure

- `theme.json`: global settings and styles (palette, type scale, spacing presets, layout sizes).
- `templates/`, `parts/`: block templates and template parts. Most are one-line delegates to a pattern.
- `patterns/`: the markup behind the templates (`hidden-*`, not shown in the inserter) and insertable patterns.
- `styles/`: style variations: alternative color palettes in `styles/colors/`, block styles (callout, card title, emphasis quote, eyebrow, link lists, pills…) in `styles/blocks/`.
- `assets/images/`: neutral grayscale placeholder images used by patterns. A child replaces them by shipping files with the same names.
- `assets/icons/`: SVG icons, registered as the "Emma" set for the Icon block and used by block styles as CSS masks.
- `inc/`: PHP for enqueues, block bindings, icons, navigation and CSS lazy loading.
- `css/`: SCSS sources and the compiled `theme.css`.

Site behavior that isn't presentation (emoji removal, excluding Yoast noindex posts from search) lives in the companion plugin, [Emma Essentials](https://github.com/pressden/emma-essentials).

## Child themes

A child theme needs a `style.css` with `Template: emma` and, usually, a `theme.json` with only the settings it changes. To replace a parent pattern, including the ones behind templates, add a pattern with the same slug (for example `emma/hidden-404`) to the child's `patterns/` folder.

### Design tokens

Templates, patterns and CSS only use these presets, so a child that redefines them restyles the whole theme:

- **Colors:** `primary`, `secondary` and `accent`, each with a pale `-support` tint; `highlight` for links and emphasis on dark backgrounds; `white`, `gray-200` to `gray-800` and `black`. The defaults pass WCAG AA for their intended pairings (white on `primary`, `secondary` and `accent`; `secondary` and `accent` text on white and `gray-200`; `highlight` on `primary`).
- **Fonts:** `body`, `heading` and `ui` (navigation, buttons, small caps headings). Emma ships system font stacks only, so it loads no font files.
- **Font sizes:** `tiny`, `small`, `normal`, `big`, `medium`, `large`, `huge` and `giant`.

Emma's H3 and H4 are small capitals in the `ui` font, for section labels. For card and list titles, use the `Card title` style on a Heading or Post Title block: the heading font, bold, at the `big` size. The archive grid's cards use it.

The Details block (Read more / read less) shows its summary as a bold `secondary` link with a chevron that turns when open. Quotes get a thin rule on the left. The `Emphasis` style on the Quote block makes a pull quote: larger heading type in `secondary`.

A preset list in a child `theme.json` replaces the parent's list as a whole: define every slug when overriding `palette` or `fontFamilies`. Only the child's fonts are loaded. Fonts can also be installed and assigned in the Site Editor's font library, with no code.

Alternative palettes live in `styles/colors/` and appear under Styles → Colors in the Site Editor. A child can replace one by shipping a file with the same name.

Block styles in `styles/blocks/` and icons in `assets/icons/` work the same way: a child file with the same name replaces the parent's.

Two list styles cover lists of links: `Links` adds a chevron after each link (related links, resources), and `Menu` drops the chevrons and uses the `ui` font for section menus in a sidebar. In a `Menu` list, a bold link marks the current page. `Pills` works on a plain list of links as well as the Tag Cloud and Post Terms blocks, for tags written by hand.

Page side margins use core root padding (`styles.spacing.padding` with `useRootPaddingAwareAlignments`): full-width blocks reach the screen edges and their content keeps the margin. A child changes the margin in its own `theme.json`, and patterns that need it on full-width columns or flex rows use `var(--wp--style--root--padding-left)` and `-right`, so they follow.

A group with a background color gets default inner padding (`spacing-50` top and bottom, `spacing-60` on the sides), so its text keeps clear of the color's edges. Padding set on the block wins, so set it to 0 for edge-to-edge content such as image cards. Full-width groups keep root padding on the sides, and groups with a block style keep the style's own padding.

### Child theme CSS

Change what you can in `theme.json` and through the `--emma-*` custom properties described below. For anything else, a child loads its own stylesheet: Emma always loads its compiled `css/theme.css`, but WordPress and Emma don't load a child's `style.css`. Add this to the child's `functions.php`:

```php
/**
 * Load the child's stylesheet after Emma's.
 */
function my_theme_enqueue_styles() {
	wp_enqueue_style( 'my-theme', get_stylesheet_uri(), array( 'emma' ), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'my_theme_enqueue_styles', 20 );

/**
 * Show the same styles in the block and site editors.
 */
function my_theme_editor_styles() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'my_theme_editor_styles', 20 );
```

There is no build step: updates to Emma's CSS reach the child without a rebuild. The priority of 20 matters, because a child's `functions.php` runs before Emma's.

To leave out Emma's stylesheet and supply those styles yourself, call `wp_dequeue_style( 'emma' )` in the first function and change `array( 'emma' )` to `array()`; as long as the child's stylesheet depends on `emma`, WordPress loads it anyway. In the editor, call `remove_editor_styles()` before `add_editor_style()`.

### Header and breakpoint

The default header has one menu and a search toggle. `Header with utility bar and split navigation` (in the header part's pattern list) adds a utility menu with a call to action and a second menu behind a divider, and sticks to the top of the screen. Any header becomes sticky by setting its outer group's position to sticky.

The `Sitewide Alerts` bar at the top of the header ships hidden. To post an alert, show it from the List View in the Site Editor, edit its text, and hide it again when the alert is over.

`settings.viewport` in `theme.json` holds the breakpoints: `mobile` (600px) and `tablet` (1100px). Navigation menus collapse into the overlay toggle up to `tablet`, and the block visibility controls (hide on mobile/tablet) use the same values, so a child changes both in one place. The split header hides its second menu up to `tablet`; its overlay shows both menus.

Menu text is styled in `theme.json`, not on the blocks, so a child changes the font, size, weight or case of its header and footer menus under `styles.blocks.core/navigation`. Footer headings use the `Eyebrow` style, which a child restyles under `styles.blocks.core/heading.variations.eyebrow`. The header's backgrounds reach the screen edges, and its content lines up with wide blocks through `settings.layout.wideSize`.

When a header menu has more or longer items than fit, a child theme can tighten it with two custom properties on `:root`: `--emma-menu-gap` is the space between items (`spacing-60` by default), and `--emma-menu-wrap: nowrap` keeps each item on one line. If the items still don't fit, raise the `tablet` breakpoint so the overlay takes over sooner. Block spacing set on a menu in the Site Editor wins over `--emma-menu-gap`, and a header saved there before this property existed keeps its own spacing.

Desktop dropdowns are 200px wide, core's default, and longer items wrap. A child theme widens them with `--emma-dropdown-width` on `:root`: a length such as `18rem`, or `max-content` to fit the longest item on one line. Set it on one Navigation block's class to change only that menu.

### Overlay menu

The overlay is a side panel, full width on phones, and submenus slide in as panels of their own: tapping a parent opens a panel with a Back button, the parent's own link, then its children, to any depth. This is the `Slide-in Panels` style on the Navigation block inside the overlay, and it needs no JavaScript beyond core's. Remove the style to get core's dropdowns back.

There are two overlays, both editable in the Site Editor: `Navigation Overlay` for the default header and `Navigation Overlay with two menus` for the split header. Its two menus sit flush, so they read as one; to set them apart, raise the block spacing of the `Menus` group around them. The first menu in an overlay follows the header menu that opens it until you choose one. Choose the split overlay's second menu yourself, or it shows the site's newest menu.

A child theme changes the panels with custom properties on `:root`: `--emma-panels-width`, `-background`, `-color`, `-divider`, `-current` (the current page's mark), `-backdrop`, `-row` (row height), `-top` (height of the bar with the close button) and `-speed`. The overlay's own background comes from its pattern.

## Pages

`page.html` shows the title, the featured image (when set), then the content. For pages that open with their own heading or hero, pick `Page without title` in the page's Template setting.

The `Page with sidebar` pattern (`patterns/page-sidebar.php`) puts a section menu beside the page's title and text; use it with `Page without title`. It is a core Grid with per-screen settings: four columns with the text centered in the middle two, three on tablets, one on phones.

A static front page uses `Page without title` unless it has a template picked, or a `page-{slug}` or `page-{id}` template exists for it (`inc/templates.php`).

## Archives and search

The blog and archive templates share one post list (`patterns/hidden-post-list.php`): date, title, excerpt and a read-more link, split by thin rules. Next to the title, the Categories block with the Filters style links to each category archive and marks the current one; each site's own categories become its filters. An `All` link to the blog leads the list (`inc/category-filters.php`; shown on the front end, not in the editor preview). `Archive grid` is an alternative layout with image cards: pick it from the template's pattern list in the Site Editor, or load it from a child template with `<!-- wp:pattern {"slug":"emma/template-archive-grid"} /-->`. Search puts the button under the field (the Stacked style on the Search block).

A linked Card title makes its whole card clickable (`css/components/_cards.scss`): the title's link stretches over the card, so screen readers still hear one link. A card is a query-loop post, a grid item or a column. Other links and buttons in a card stay clickable; use one linked Card title per card. Clicks in the editor are unchanged.

The `Timeline` style on a Group (`css/components/_timeline.scss`) turns each block inside it into one entry, in reading order. Phones show one column with the line on the left; wider screens alternate entries either side of a center line, each starting halfway down the one before, with a dot on the line and a pointer in the entry's background color. The `Timeline` pattern ships four entries (ruled callout, eyebrow, text, Read more, optional round photo); entries can hold any blocks. A child theme can restyle it through `--emma-timeline-line`, `--emma-timeline-dot`, `--emma-timeline-dot-size`, `--emma-timeline-gap` and `--emma-timeline-offset`. Up to 60 entries stagger; beyond that they still alternate.

## Authors

Author details come from each user's profile (name, biography, Gravatar) through the core Avatar and Post Author blocks, so there are no extra fields. The single post template shows a byline under the title and an author card after the content; `author.html` opens with the author's photo, name and biography. Patterns: `Author card`, `Author card, centered` (for grids and query loops) and `Author byline`. One author per post: several authors per post needs a plugin.

## Accordions

Emma styles the core Accordion block and no longer supports the emma-faq plugin's block. Every accordion gets thin rules between items, the h3 heading style and a chevron that turns up when an item is open; the Panel style adds a gray background and border. Patterns: `Questions and answers` and `Accordion panel`.

## Development

Requires PHP, Composer and Node.

```sh
composer install   # PHP coding standards (WPCS + PHPCompatibility)
npm install        # Sass and the WordPress CSS linter
```

| Command | What it does |
| --- | --- |
| `npm run build` | Compile SCSS to CSS. Commit the compiled files. |
| `npm run watch` | Rebuild CSS on change. |
| `composer lint` | Check PHP against the WordPress coding standards. |
| `composer lint:fix` | Fix what can be fixed automatically. |
| `npm run lint` | Check SCSS against the WordPress standards. |
| `npm run format` | Format SCSS. |

Work happens on `test`; changes go in through pull requests against it, then get promoted to `prod`.

## License

GPLv2 or later. See [LICENSE](LICENSE).
