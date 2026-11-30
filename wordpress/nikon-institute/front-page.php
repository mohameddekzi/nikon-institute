<?php
/**
 * Home page (English front page and the Arabic /ar/ page) — Somali coast concept.
 * The previous home (parts/home-{lang}.php) stays available via the
 * `ni_home_legacy` option for rollback.
 */
get_header();
echo '<main id="main">';
if ( get_option( 'ni_home_legacy' ) ) {
	ni_part( 'home' );
} else {
	echo ni_home_v2(); // phpcs:ignore WordPress.Security.EscapeOutput
}
echo '</main>';
get_footer();
