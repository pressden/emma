<?php
/**
 * Title: Accordion panel
 * Slug: emma/accordion-panel
 * Categories: text
 * Viewport width: 1000
 * Description: Topics on a gray panel that open to show a short text and a list of links. The first one starts open.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:accordion {"className":"is-style-panel"} -->
<div role="group" class="wp-block-accordion is-style-panel"><!-- wp:accordion-item {"openByDefault":true} -->
<div class="wp-block-accordion-item is-open"><!-- wp:accordion-heading {"openByDefault":true} -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php echo esc_attr_x( 'First topic', 'Accordion item title placeholder', 'emma' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'A short answer in one or two sentences, with a link for anyone who needs the details.', 'Accordion answer placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-links"} -->
<ul class="wp-block-list is-style-links"><!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Learn more', 'Accordion link placeholder', 'emma' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'How to apply', 'Accordion link placeholder', 'emma' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php echo esc_attr_x( 'Second topic', 'Accordion item title placeholder', 'emma' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'A short answer in one or two sentences, with a link for anyone who needs the details.', 'Accordion answer placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-links"} -->
<ul class="wp-block-list is-style-links"><!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Learn more', 'Accordion link placeholder', 'emma' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'How to apply', 'Accordion link placeholder', 'emma' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->

<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php echo esc_attr_x( 'Third topic', 'Accordion item title placeholder', 'emma' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'A short answer in one or two sentences, with a link for anyone who needs the details.', 'Accordion answer placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-links"} -->
<ul class="wp-block-list is-style-links"><!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Learn more', 'Accordion link placeholder', 'emma' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'How to apply', 'Accordion link placeholder', 'emma' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item --></div>
<!-- /wp:accordion -->
