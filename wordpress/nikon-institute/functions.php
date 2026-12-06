<?php
/**
 * Nikon Institute theme — bilingual (English / Arabic) institutional site.
 *
 * Language model: English pages live at the site root, Arabic pages live under
 * the /ar/ page. Every page stores its language (_ni_lang), a stable key (_ni_key)
 * and the ID of its translation (_ni_pair).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NI_VERSION', '3.7.0' );
define( 'NI_DIR', get_template_directory() );
define( 'NI_URI', get_template_directory_uri() );

require_once NI_DIR . '/inc/importer.php';
require_once NI_DIR . '/inc/forms.php';
require_once NI_DIR . '/inc/admin.php';
require_once NI_DIR . '/inc/sections.php';
require_once NI_DIR . '/inc/mega.php';
require_once NI_DIR . '/inc/home-v2.php';

/* -------------------------------------------------------------------------
 * Setup
 * ---------------------------------------------------------------------- */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo' );
	register_nav_menus( array(
		'primary_en' => 'Primary menu (English)',
		'primary_ar' => 'Primary menu (Arabic)',
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'ni-site', NI_URI . '/assets/css/site.css', array(), NI_VERSION );
	wp_enqueue_style( 'ni-theme', NI_URI . '/assets/css/theme.css', array( 'ni-site' ), NI_VERSION );
	if ( is_front_page() || ( is_page() && (int) get_option( 'ni_home_ar' ) === get_queried_object_id() ) ) {
		wp_enqueue_style( 'ni-home', NI_URI . '/assets/css/home.css', array( 'ni-theme' ), NI_VERSION );
	}
	wp_enqueue_script( 'ni-site', NI_URI . '/assets/js/site.js', array(), NI_VERSION, true );
} );

/* -------------------------------------------------------------------------
 * Helpers
 * ---------------------------------------------------------------------- */
function ni_asset( $path ) {
	$path = ltrim( $path, '/' );
	$url  = NI_URI . '/assets/' . $path;
	// Brand marks change with rebrands: version them so browsers drop cached logos.
	if ( preg_match( '#^img/(nikon-|site-icon|favicon|apple-touch)#', $path ) ) {
		$url .= '?v=' . NI_VERSION;
	}
	return $url;
}

function ni_json( $file ) {
	static $cache = array();
	if ( ! isset( $cache[ $file ] ) ) {
		$cache[ $file ] = json_decode( file_get_contents( NI_DIR . '/data/' . $file ), true );
	}
	return $cache[ $file ];
}

/** Current language: 'en' or 'ar'. */
function ni_lang( $post_id = null ) {
	static $current = null;
	if ( null === $post_id && null !== $current ) {
		return $current;
	}
	$lang = 'en';
	$id   = $post_id ? $post_id : ( is_singular() ? get_queried_object_id() : 0 );
	if ( $id ) {
		$meta = get_post_meta( $id, '_ni_lang', true );
		if ( $meta ) {
			$lang = $meta;
		} else {
			$home_ar = (int) get_option( 'ni_home_ar' );
			if ( $home_ar && ( $id === $home_ar || in_array( $home_ar, get_post_ancestors( $id ), true ) ) ) {
				$lang = 'ar';
			}
		}
	} elseif ( isset( $_GET['lang'] ) && 'ar' === $_GET['lang'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		$lang = 'ar';
	}
	if ( null === $post_id ) {
		$current = $lang;
	}
	return $lang;
}

function ni_is_rtl() {
	return 'ar' === ni_lang();
}

/** Translated UI string. */
function ni_t( $key ) {
	$s = ni_json( 'strings.json' );
	$l = ni_lang();
	return isset( $s[ $l ][ $key ] ) ? $s[ $l ][ $key ] : ( isset( $s['en'][ $key ] ) ? $s['en'][ $key ] : $key );
}

/** URL of a page by key, in the current (or given) language. */
function ni_url( $key, $lang = null ) {
	$lang = $lang ? $lang : ni_lang();
	if ( 'home' === $key ) {
		$id = (int) get_option( 'ar' === $lang ? 'ni_home_ar' : 'ni_home_en' );
		if ( 'en' === $lang || ! $id ) {
			return home_url( '/' );
		}
		return get_permalink( $id );
	}
	$map = get_option( 'ni_pages', array() );
	// Core Programmes has no overview page any more: the section opens on its first programme.
	if ( 'grp_menuPrograms' === $key && ! empty( $map[ $lang ]['rnd'] ) ) {
		$ov = empty( $map[ $lang ][ $key ] ) ? 0 : (int) $map[ $lang ][ $key ];
		if ( ! $ov || 'publish' !== get_post_status( $ov ) ) {
			return get_permalink( $map[ $lang ]['rnd'] );
		}
	}
	if ( ! empty( $map[ $lang ][ $key ] ) ) {
		return get_permalink( $map[ $lang ][ $key ] );
	}
	return '#';
}

/** Link to the same page in the other language. */
function ni_lang_switch_url( $target ) {
	if ( is_singular() ) {
		$id = get_queried_object_id();
		if ( ni_lang( $id ) === $target ) {
			return get_permalink( $id );
		}
		$pair = (int) get_post_meta( $id, '_ni_pair', true );
		if ( $pair && 'publish' === get_post_status( $pair ) ) {
			return get_permalink( $pair );
		}
	}
	return ni_url( 'home', $target );
}

function ni_part( $name ) {
	$file = NI_DIR . '/parts/' . $name . '-' . ni_lang() . '.php';
	if ( file_exists( $file ) ) {
		include $file;
	}
}

/** Fallback when no menu is assigned: list top-level pages of the language. */
function ni_fallback_menu() {
	$parent = 'ar' === ni_lang() ? (int) get_option( 'ni_home_ar' ) : 0;
	echo '<ul class="ni-menu">';
	wp_list_pages( array(
		'title_li'    => '',
		'parent'      => $parent,
		'depth'       => 2,
		'sort_column' => 'menu_order',
		'exclude'     => implode( ',', array_filter( array( (int) get_option( 'ni_home_en' ), $parent ? 0 : (int) get_option( 'ni_home_ar' ) ) ) ),
	) );
	echo '</ul>';
}

/* <html> lang/dir follow the page language, not the site locale. */
add_filter( 'language_attributes', function () {
	return ni_is_rtl() ? 'lang="ar" dir="rtl"' : 'lang="en" dir="ltr"';
} );

add_filter( 'body_class', function ( $classes ) {
	$classes[] = 'ni-lang-' . ni_lang();
	return $classes;
} );

/* Hide the donate/contact/etc. legacy pages from tabs — handled in page.php. */

/* Keep the Arabic home page rendering the home template. */
add_filter( 'template_include', function ( $template ) {
	if ( is_page() && (int) get_option( 'ni_home_ar' ) === get_queried_object_id() ) {
		return NI_DIR . '/front-page.php';
	}
	return $template;
} );

/* -------------------------------------------------------------------------
 * [ni_news] — latest news posts in the current language
 * ---------------------------------------------------------------------- */
add_shortcode( 'ni_news', function ( $atts ) {
	$atts = shortcode_atts( array( 'count' => 10 ), $atts );
	$q    = new WP_Query( array(
		'post_type'      => 'post',
		'posts_per_page' => (int) $atts['count'],
		'category__in'     => array_values( array_filter( array( (int) get_cat_ID( 'News' ), ( ( $pr = get_category_by_slug( 'press-release' ) ) ? (int) $pr->term_id : 0 ) ) ) ),
		'category__not_in' => ni_article_cat_ids(),
		'meta_query'     => 'ar' === ni_lang() // phpcs:ignore WordPress.DB.SlowDBQuery
			? array( array( 'key' => '_ni_lang', 'value' => 'ar' ) )
			: array( array( 'key' => '_ni_lang', 'value' => 'en' ) ),
	) );
	$arrow = ni_is_rtl() ? '←' : '→';
	if ( ! $q->have_posts() ) {
		return ni_empty_state( 'News from NIKON Institute will be published here.', 'ستُنشر هنا أخبار معهد نيكون.' );
	}
	ob_start();
	echo '<div class="ni-news-list">';
	while ( $q->have_posts() ) {
		$q->the_post();
		printf(
			'<a class="ni-news-item" href="%s"><span class="ni-news-date">%s</span><span class="ni-news-title">%s</span><span class="ni-news-arrow">%s</span></a>',
			esc_url( get_permalink() ),
			esc_html( get_the_date() ),
			esc_html( get_the_title() ),
			esc_html( $arrow )
		);
	}
	echo '</div>';
	wp_reset_postdata();
	return ob_get_clean();
} );

/* Arabic dates for Arabic content. */
add_filter( 'get_the_date', function ( $date, $format, $post ) {
	if ( 'ar' === ni_lang( $post->ID ) && function_exists( 'date_i18n' ) ) {
		$months = array( 'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر' );
		$ts     = get_post_timestamp( $post );
		return gmdate( 'j', $ts ) . ' ' . $months[ (int) gmdate( 'n', $ts ) - 1 ] . ' ' . gmdate( 'Y', $ts );
	}
	return $date;
}, 10, 3 );

/* Language box on posts (news). */
add_action( 'add_meta_boxes_post', function () {
	add_meta_box( 'ni_lang', 'Language', function ( $post ) {
		$l = get_post_meta( $post->ID, '_ni_lang', true );
		wp_nonce_field( 'ni_lang_box', 'ni_lang_nonce' );
		echo '<select name="ni_lang_choice" style="width:100%"><option value="en"' . selected( 'ar' !== $l, true, false ) . '>English</option><option value="ar"' . selected( 'ar', $l, false ) . '>العربية (Arabic)</option></select>';
	}, 'post', 'side', 'high' );
} );
add_action( 'save_post_post', function ( $id ) {
	if ( isset( $_POST['ni_lang_choice'], $_POST['ni_lang_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ni_lang_nonce'] ) ), 'ni_lang_box' ) ) {
		update_post_meta( $id, '_ni_lang', 'ar' === $_POST['ni_lang_choice'] ? 'ar' : 'en' );
	}
} );

/* 301 redirects from old URLs (option ni_redirects: path => [key, lang]). */
add_action( 'template_redirect', function () {
	$map = get_option( 'ni_redirects' );
	if ( ! $map || ! isset( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	$path = trim( strtolower( (string) wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) ), '/' );
	if ( isset( $map[ $path ] ) ) {
		$url = ni_url( $map[ $path ][0], $map[ $path ][1] );
		if ( $url && '#' !== $url && trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' ) !== $path ) {
			wp_safe_redirect( $url, 301 );
			exit;
		}
	}
}, 0 );

/*
 * Elementor Pro: this theme draws its own header and footer, so claim the
 * header/footer locations and never print Elementor's site-wide templates.
 */
add_action( 'elementor/theme/register_locations', function ( $manager ) {
	$manager->register_location( 'header' );
	$manager->register_location( 'footer' );
	$manager->register_location( 'single' );
	$manager->register_location( 'archive' );
} );

/* Browser-tab icon: theme default when no Site Icon is set in Customizer. */
add_action( 'wp_head', function () {
	if ( has_site_icon() ) {
		return;
	}
	echo '<link rel="icon" href="' . esc_url( ni_asset( 'img/favicon.ico' ) ) . '" sizes="any">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( ni_asset( 'img/favicon-32.png' ) ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( ni_asset( 'img/apple-touch-icon.png' ) ) . '">' . "\n";
}, 2 );

/**
 * 301 redirects for retired URLs (old website pages and renamed sections, Dec 2026).
 * Runs early (before WordPress guesses a redirect); every mapped path is a retired URL.
 */
add_action( 'parse_request', function () {
	if ( is_admin() || wp_doing_ajax() ) {
		return;
	}
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$ar   = 0 === strpos( $path, 'ar/' );
	$key  = $ar ? substr( $path, 3 ) : $path;
	$map  = array(
		'our-programs'                          => 'grp_menuPrograms',
		'chairmans-massage1'                    => 'grp_menuAbout',
		'our-commitment-to-sdg'                 => 'sdg',
		'our-work-approach-and-model'           => 'approach',
		'our-core-objectives'                   => 'objectives',
		'about-us'                              => 'grp_menuAbout',
		'our-thematic-areas'                    => 'thematic',
		'nikon-institute-strategic-pillars'     => 'grp_menuAbout',
		'knowledge-corner/historical-photos'    => 'archives',
		'who-we-are/board-of-directors'         => 'govern',
		'knowledge-corner/articles'             => 'publications',
		'knowledge-corner/papers'               => 'papers',
		'knowledge-corner/reports'              => 'resReports',
		'knowledge-corner/books'                => 'books',
		'knowledge-corner'                      => 'grp_menuKnow',
		'donate-old'                            => 'donatePage',
		'contact-us'                            => 'contact',
		'nikon-in-the-news'                     => 'newsItems',
		'who-we-are'                            => 'whoWeAre',
		'the-profile'                           => 'whoWeAre',
		'about/core-objectives'                 => 'objectives',
		'about/strategic-pillars'               => 'grp_menuAbout',
		'about/chairmans-message'               => 'grp_menuAbout',
		'programs/our-programs'                 => 'grp_menuPrograms',
		'programs/research-development'         => 'rnd',
		'programs/community-development'        => 'community',
		'programs/governance'                   => 'governance',
		'programs/climate-resilience'           => 'climate',
		'programs/economic-empowerment'         => 'economic',
		'programs/peacebuilding'                => 'peace',
		'training/capacity-building'            => 'conferences',
		'training/workshops'                    => 'workshops',
		'training/fellowships'                  => 'trainCal',
		'training/e-learning'                   => 'grp_menuTraining',
		'knowledge/publications'                => 'publications',
		'knowledge/studies'                     => 'papers',
		'knowledge/knowledge-sharing'           => 'archives',
		'partnerships/development-partners'     => 'devPartners',
		'programs'                              => 'rnd',
	);
	if ( isset( $map[ $key ] ) ) {
		$to = ni_url( $map[ $key ], $ar ? 'ar' : 'en' );
		if ( $to && '#' !== $to ) {
			wp_safe_redirect( $to, 301 );
			exit;
		}
	}
}, 0 );
