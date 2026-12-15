<?php
/**
 * Design sections: programme cards, donate experience, books library,
 * email chooser. All bilingual (en / ar).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Pick the string for the current language. */
function ni_l( $en, $ar ) {
	return 'ar' === ni_lang() ? $ar : $en;
}

/** Image URL for an attachment ID (falls back to empty). */
function ni_img( $id, $size = 'large' ) {
	$u = $id ? wp_get_attachment_image_url( (int) $id, $size ) : '';
	return $u ? $u : '';
}

/* -------------------------------------------------------------------------
 * Programmes
 * ---------------------------------------------------------------------- */
function ni_programs_data() {
	$p = array(
		array( 'rnd', 'rnd', 'coast-central-headland.webp', 'Coastal and Marine Research', 'البحوث الساحلية والبحرية',
			'Scientific knowledge on Somalia’s coastline, marine ecosystems and coastal resources.',
			'معرفة علمية بساحل الصومال ونظمه البيئية البحرية وموارده الساحلية.' ),
		array( 'economic', 'economic', 'blue-economy-port-sunset.webp', 'Blue Economy Development', 'تنمية الاقتصاد الأزرق',
			'Fisheries, aquaculture, investment and maritime industries that create jobs on the coast.',
			'المصايد والاستزراع المائي والاستثمار والصناعات البحرية التي تخلق فرص العمل على الساحل.' ),
		array( 'community', 'community', 'coast-mogadishu-shoreline-boats.webp', 'Coastal Community Development', 'تنمية المجتمعات الساحلية',
			'Inclusive livelihoods, youth skills and women’s enterprise in coastal communities.',
			'سبل عيش شاملة ومهارات الشباب ومشاريع النساء في المجتمعات الساحلية.' ),
		array( 'governance', 'governance', 'coast-central-port-peninsula.webp', 'Maritime Governance', 'الحوكمة البحرية',
			'Policy research, regulation and stronger maritime institutions.',
			'بحوث السياسات والتنظيم ومؤسسات بحرية أقوى.' ),
		array( 'climate', 'climate', 'coast-northeast-mountain-beach.webp', 'Climate Resilience and Environmental Sustainability', 'الصمود المناخي والاستدامة البيئية',
			'Adaptation, ecosystem conservation and protection of the marine environment.',
			'التكيّف وحفظ النظم البيئية وحماية البيئة البحرية.' ),
		array( 'heritage', 'heritage', 'coast-mogadishu-old-port.webp', 'Maritime History and Heritage', 'التاريخ والتراث البحري',
			'Somalia’s maritime past, coastal heritage and Indian Ocean connections.',
			'الماضي البحري للصومال وتراثه الساحلي وصلاته عبر المحيط الهندي.' ),
		array( 'peace', 'peace', 'hero-slide-sunset.webp', 'Regional Cooperation and Peacebuilding', 'التعاون الإقليمي وبناء السلام',
			'Indian Ocean cooperation, maritime dialogue and regional integration.',
			'التعاون في المحيط الهندي والحوار البحري والتكامل الإقليمي.' ),
		array( 'rei', 'rei', 'knowledge-global-data-map.webp', 'Research, Education and Innovation', 'البحث والتعليم والابتكار',
			'Applied research, professional education and innovation for human capital.',
			'البحث التطبيقي والتعليم المهني والابتكار لتنمية رأس المال البشري.' ),
	);
	$out = array();
	foreach ( $p as $row ) {
		$out[] = array(
			'id'    => $row[0],
			'key'   => $row[1],
			'img'   => $row[2],
			'title' => ni_l( $row[3], $row[4] ),
			'text'  => ni_l( $row[5], $row[6] ),
		);
	}
	return $out;
}

function ni_program_cards() {
	$more  = ni_l( 'Learn more', 'اقرأ المزيد' );
	$arrow = ni_is_rtl() ? '←' : '→';
	$html  = '<div class="ni-pgrid">';
	foreach ( ni_programs_data() as $i => $p ) {
		$img   = ni_coast_img( $p['img'] );
		$html .= sprintf(
			'<a class="ni-pcard" href="%1$s">%2$s<span class="ni-pcard__shade"></span><span class="ni-pcard__body"><span class="ni-pcard__num">%3$s</span><span class="ni-pcard__title">%4$s</span><span class="ni-pcard__text">%5$s</span><span class="ni-pcard__more">%6$s %7$s</span></span></a>',
			esc_url( ni_url( $p['key'] ) ),
			$img ? '<img class="ni-pcard__img" src="' . esc_url( $img ) . '" alt="" loading="lazy" decoding="async">' : '',
			esc_html( sprintf( '%02d', $i + 1 ) ),
			esc_html( $p['title'] ),
			esc_html( $p['text'] ),
			esc_html( $more ),
			esc_html( $arrow )
		);
	}
	return $html . '</div>';
}

/** Home page programmes section. */
function ni_programs_section() {
	ob_start();
	?>
	<section class="ni-programs" data-screen-label="Programs" id="programs">
		<div class="ni-programs__rings"><div></div><div></div></div>
		<div class="ni-programs__in">
			<div class="ni-programs__head">
				<div>
					<div class="ni-eyebrow ni-eyebrow--light"><span></span><?php echo esc_html( ni_l( 'Our programs', 'برامجنا' ) ); ?></div>
					<h2 class="ni-programs__title"><?php echo esc_html( ni_l( 'Connecting evidence with action.', 'نربط الأدلة بالعمل.' ) ); ?></h2>
					<p class="ni-programs__lead"><?php echo esc_html( ni_l( 'Eight programme areas that generate knowledge, strengthen institutions and drive sustainable development across Somalia and the Horn of Africa.', 'ثمانية مجالات برامجية تولّد المعرفة وتقوّي المؤسسات وتدفع التنمية المستدامة في الصومال والقرن الأفريقي.' ) ); ?></p>
				</div>
				<a class="ni-btn-outline" href="<?php echo esc_url( ni_url( 'grp_menuPrograms' ) ); ?>"><?php echo esc_html( ni_l( 'View all programs', 'عرض جميع البرامج' ) ); ?> <span><?php echo ni_is_rtl() ? '←' : '→'; ?></span></a>
			</div>
			<?php echo ni_program_cards(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

add_shortcode( 'ni_programs', function () {
	return '<div class="ni-programs-page">' . ni_program_cards() . '</div>';
} );

/* -------------------------------------------------------------------------
 * Donate
 * ---------------------------------------------------------------------- */
function ni_banks() {
	return array(
		array( 'Premier Bank', 'بنك بريمير', 695, '020612833001' ),
		array( 'Dahabshil Bank', 'بنك دهبشيل', 696, '301019603101' ),
	);
}

add_shortcode( 'ni_donate', function () {
	$amounts = array( 25, 50, 100, 250, 500 );
	$purpose = array( ni_l( 'Where it is needed most', 'حيث تشتد الحاجة' ) );
	foreach ( ni_programs_data() as $p ) {
		$purpose[] = $p['title'];
	}
	$t = array(
		'once'    => ni_l( 'One-time', 'مرة واحدة' ),
		'monthly' => ni_l( 'Monthly', 'شهريًا' ),
		'other'   => ni_l( 'Other', 'مبلغ آخر' ),
		'direct'  => ni_l( 'Direct my gift to', 'وجّه تبرعي إلى' ),
		'donate'  => ni_l( 'Donate', 'تبرّع بـ' ),
		'month'   => ni_l( '/ month', '/ شهريًا' ),
		'secure'  => ni_l( 'Gifts are made by bank transfer to the Institute’s accounts below.', 'تُقدَّم التبرعات بالتحويل المصرفي إلى حسابات المعهد أدناه.' ),
	);
	$arrow = ni_is_rtl() ? '←' : '→';
	ob_start();
	?>
	<div class="ni-give" data-month="<?php echo esc_attr( $t['month'] ); ?>" data-donate="<?php echo esc_attr( $t['donate'] ); ?>" data-once="<?php echo esc_attr( $t['once'] ); ?>" data-monthly="<?php echo esc_attr( $t['monthly'] ); ?>">
		<div class="ni-give__intro">
			<p class="ni-give__lead"><?php echo esc_html( ni_l( 'Every contribution counts. Your gift turns evidence into opportunity, resilience and lasting change for communities across Somalia.', 'كل مساهمة لها قيمتها. عطاؤك يحوّل الأدلة إلى فرص وصمود وتغيير دائم للمجتمعات في جميع أنحاء الصومال.' ) ); ?></p>
			<?php $ph = ni_img( 1669, 'large' ); ?>
			<?php if ( $ph ) : ?><img class="ni-give__photo" src="<?php echo esc_url( $ph ); ?>" alt="<?php echo esc_attr( ni_l( 'Students studying in a classroom in Mogadishu', 'طالبات يدرسن في أحد فصول مقديشو' ) ); ?>" loading="lazy"><?php endif; ?>
		</div>
		<div class="ni-give__card">
			<div class="ni-give__freq" role="radiogroup" aria-label="<?php echo esc_attr( ni_l( 'Gift frequency', 'تكرار التبرع' ) ); ?>">
				<button type="button" class="is-on" role="radio" aria-checked="true" data-freq="once"><?php echo esc_html( $t['once'] ); ?></button>
				<button type="button" role="radio" aria-checked="false" data-freq="monthly"><?php echo esc_html( $t['monthly'] ); ?></button>
			</div>
			<div class="ni-give__amounts" role="radiogroup" aria-label="<?php echo esc_attr( ni_l( 'Amount', 'المبلغ' ) ); ?>">
				<?php foreach ( $amounts as $a ) : ?>
					<button type="button" role="radio" data-amt="<?php echo (int) $a; ?>" class="<?php echo 100 === $a ? 'is-on' : ''; ?>" aria-checked="<?php echo 100 === $a ? 'true' : 'false'; ?>">$<?php echo (int) $a; ?></button>
				<?php endforeach; ?>
				<label class="ni-give__other"><span>$</span><input type="number" min="1" step="1" inputmode="numeric" placeholder="<?php echo esc_attr( $t['other'] ); ?>" aria-label="<?php echo esc_attr( $t['other'] ); ?>"></label>
			</div>
			<div class="ni-give__label"><?php echo esc_html( $t['direct'] ); ?></div>
			<select class="ni-give__purpose" aria-label="<?php echo esc_attr( $t['direct'] ); ?>">
				<?php foreach ( $purpose as $o ) : ?><option><?php echo esc_html( $o ); ?></option><?php endforeach; ?>
			</select>
			<button type="button" class="ni-give__go"><span class="ni-give__go-txt"><?php echo esc_html( $t['donate'] ); ?> $100</span> <span aria-hidden="true"><?php echo esc_html( $arrow ); ?></span></button>
			<p class="ni-give__note"><?php echo esc_html( $t['secure'] ); ?></p>
		</div>
	</div>

	<div class="ni-banks" id="ni-banks">
		<div class="ni-banks__head">
			<div class="ni-eyebrow"><span></span><?php echo esc_html( ni_l( 'Bank transfer', 'التحويل المصرفي' ) ); ?></div>
			<h2 class="ni-banks__title"><?php echo esc_html( ni_l( 'Complete your gift', 'أكمل تبرعك' ) ); ?></h2>
			<p class="ni-banks__summary"><?php echo esc_html( ni_l( 'Your gift:', 'تبرعك:' ) ); ?> <strong class="ni-banks__sum">$100 · <?php echo esc_html( $t['once'] ); ?> · <?php echo esc_html( $purpose[0] ); ?></strong></p>
		</div>
		<div class="ni-banks__grid">
			<?php foreach ( ni_banks() as $b ) : ?>
				<?php $logo = ni_img( $b[2], 'full' ); ?>
				<div class="ni-bank">
					<div class="ni-bank__logo"><?php if ( $logo ) : ?><img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( $b[0] ); ?>"><?php else : ?><strong><?php echo esc_html( $b[0] ); ?></strong><?php endif; ?></div>
					<div class="ni-bank__name"><?php echo esc_html( ni_l( $b[0], $b[1] ) ); ?></div>
					<dl class="ni-bank__dl">
						<div><dt><?php echo esc_html( ni_l( 'Account name', 'اسم الحساب' ) ); ?></dt><dd>Nikon Institute</dd></div>
						<div><dt><?php echo esc_html( ni_l( 'Account number', 'رقم الحساب' ) ); ?></dt><dd><span dir="ltr" class="ni-bank__no"><?php echo esc_html( $b[3] ); ?></span> <button type="button" class="ni-copy" data-copy="<?php echo esc_attr( $b[3] ); ?>" data-done="<?php echo esc_attr( ni_l( 'Copied', 'تم النسخ' ) ); ?>"><?php echo esc_html( ni_l( 'Copy', 'نسخ' ) ); ?></button></dd></div>
					</dl>
				</div>
			<?php endforeach; ?>
		</div>
		<p class="ni-banks__after"><?php echo esc_html( ni_l( 'After your transfer, tell us about your gift below so we can thank you and send a receipt.', 'بعد التحويل، أخبرنا عن تبرعك أدناه لنشكرك ونرسل لك إيصالًا.' ) ); ?></p>
		<?php echo do_shortcode( '[ni_form type="donation"]' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</div>
	<?php
	return ob_get_clean();
} );

/* -------------------------------------------------------------------------
 * Books (CPT "ni_book" registered via Custom Post Type UI, fields via ACF)
 * ---------------------------------------------------------------------- */
function ni_book_pdf( $id ) {
	$f = function_exists( 'get_field' ) ? get_field( 'book_pdf', $id ) : get_post_meta( $id, 'book_pdf', true );
	if ( is_array( $f ) ) {
		return $f['url'] ?? '';
	}
	if ( is_numeric( $f ) ) {
		return wp_get_attachment_url( (int) $f );
	}
	return is_string( $f ) ? $f : '';
}

/** Empty state used when a listing has nothing published yet. */
function ni_empty_state( $en, $ar ) {
	return '<div class="ni-empty"><i class="ph ph-hourglass-medium" aria-hidden="true"></i><div><strong>' . esc_html( ni_l( 'Coming soon', 'قريبًا' ) ) . '</strong><p>' . esc_html( ni_l( $en, $ar ) ) . '</p></div></div>';
}

add_shortcode( 'ni_books', function () {
	$books = get_posts( array( 'post_type' => 'ni_book', 'numberposts' => -1, 'post_status' => 'publish', 'orderby' => 'menu_order date', 'order' => 'DESC' ) );
	$ar    = ni_is_rtl();
	if ( ! $books ) {
		return ni_empty_state( 'Our first books and long-form studies will be published here.', 'ستُنشر هنا أولى كتبنا ودراساتنا المطوّلة.' );
	}
	ob_start();
	echo '<div class="ni-books">';
	foreach ( $books as $b ) {
		$pdf    = ni_book_pdf( $b->ID );
		$pg_dir = get_post_meta( $b->ID, 'book_pages_dir', true );
		$pg_n   = (int) get_post_meta( $b->ID, 'book_pages', true );
		$pg_att = ( $pg_dir && $pg_n ) ? ' data-pages="' . esc_url( $pg_dir ) . '" data-count="' . $pg_n . '"' : '';
		$cover  = get_the_post_thumbnail_url( $b, 'large' );
		$author = get_post_meta( $b->ID, 'book_author', true );
		$year   = get_post_meta( $b->ID, 'book_year', true );
		$pages  = get_post_meta( $b->ID, 'book_pages', true );
		$meta   = array_filter( array( $author, $year, $pages ? $pages . ' ' . ( $ar ? 'صفحة' : 'pages' ) : '' ) );
		?>
		<article class="ni-book">
			<button type="button" class="ni-book__cover" <?php echo $pdf ? 'data-pdf="' . esc_url( $pdf ) . '" data-title="' . esc_attr( get_the_title( $b ) ) . '"' . $pg_att : 'disabled'; // phpcs:ignore ?> aria-label="<?php echo esc_attr( ( $ar ? 'معاينة: ' : 'Preview: ' ) . get_the_title( $b ) ); ?>">
				<?php if ( $cover ) : ?>
					<img src="<?php echo esc_url( $cover ); ?>" alt="" loading="lazy">
				<?php else : ?>
					<span class="ni-book__blank"><span class="ni-book__blank-mark">NIKON</span><span class="ni-book__blank-title"><?php echo esc_html( get_the_title( $b ) ); ?></span></span>
				<?php endif; ?>
				<span class="ni-book__spine"></span>
			</button>
			<div class="ni-book__body">
				<h3 class="ni-book__title"><?php echo esc_html( get_the_title( $b ) ); ?></h3>
				<?php if ( $meta ) : ?><div class="ni-book__meta"><?php echo esc_html( implode( ' · ', $meta ) ); ?></div><?php endif; ?>
				<?php if ( has_excerpt( $b ) ) : ?><p class="ni-book__text"><?php echo esc_html( get_the_excerpt( $b ) ); ?></p><?php endif; ?>
				<div class="ni-book__actions">
					<?php if ( $pdf ) : ?>
						<button type="button" class="ni-book__btn" data-pdf="<?php echo esc_url( $pdf ); ?>" data-title="<?php echo esc_attr( get_the_title( $b ) ); ?>"<?php echo $pg_att; // phpcs:ignore ?>><?php echo esc_html( $ar ? 'معاينة الكتاب' : 'Preview book' ); ?></button>
						<a class="ni-book__link" href="<?php echo esc_url( $pdf ); ?>" download><?php echo esc_html( $ar ? 'تحميل PDF' : 'Download PDF' ); ?></a>
					<?php else : ?>
						<span class="ni-book__soon"><?php echo esc_html( $ar ? 'المعاينة قريبًا' : 'Preview coming soon' ); ?></span>
					<?php endif; ?>
				</div>
			</div>
		</article>
		<?php
	}
	if ( ! $books ) {
		?>
		<article class="ni-book ni-book--empty">
			<div class="ni-book__cover" aria-hidden="true"><span class="ni-book__blank"><span class="ni-book__blank-mark">NIKON</span><span class="ni-book__blank-title"><?php echo esc_html( $ar ? 'إصدارات قادمة' : 'Forthcoming titles' ); ?></span></span><span class="ni-book__spine"></span></div>
			<div class="ni-book__body">
				<h3 class="ni-book__title"><?php echo esc_html( $ar ? 'كتب المعهد قيد الإعداد' : 'Our first books are on the way' ); ?></h3>
				<p class="ni-book__text"><?php echo esc_html( $ar ? 'ستُنشر هنا كتب المعهد ودراساته المطوّلة، مع إمكانية معاينة كل كتاب مباشرة في المتصفح أو تحميله.' : 'Books and long-form studies from the Institute will appear here. Each title can be previewed right in your browser or downloaded as a PDF.' ); ?></p>
			</div>
		</article>
		<?php
	}
	echo '</div>';
	echo ni_viewer_markup(); // phpcs:ignore
	return ob_get_clean();
} );

/** The shared PDF reader dialog, printed once per page. */
function ni_viewer_markup() {
	static $done = false;
	if ( $done ) {
		return '';
	}
	$done = true;
	$ar   = ni_is_rtl();
	ob_start();
	?>
	<div class="ni-viewer" hidden>
		<div class="ni-viewer__bar">
			<strong class="ni-viewer__title"></strong>
			<a class="ni-viewer__dl" href="#" download><?php echo esc_html( $ar ? 'تحميل' : 'Download' ); ?></a>
			<button type="button" class="ni-viewer__close" aria-label="<?php echo esc_attr( $ar ? 'إغلاق' : 'Close' ); ?>">×</button>
		</div>
		<iframe class="ni-viewer__frame" title="PDF" src="about:blank"></iframe>
	</div>
	<?php
	return ob_get_clean();
}

/** [ni_reports set="nec"] — official reports kept as PDFs, opened in the reader. Data: option ni_reports[set]. */
add_shortcode( 'ni_reports', function ( $atts ) {
	$atts  = shortcode_atts( array( 'set' => 'nec' ), $atts );
	$all   = get_option( 'ni_reports', array() );
	$items = isset( $all[ $atts['set'] ] ) ? $all[ $atts['set'] ] : array();
	$ar    = ni_is_rtl();
	if ( ! $items ) {
		return ni_empty_state( 'Reports will be published here.', 'ستُنشر التقارير هنا.' );
	}
	ob_start();
	echo '<div class="ni-docs">';
	foreach ( $items as $i => $d ) {
		$title = $d['title'];
		$att   = 'data-pdf="' . esc_url( $d['pdf'] ) . '" data-title="' . esc_attr( $title ) . '"' . ( ! empty( $d['dir'] ) ? ' data-pages="' . esc_url( $d['dir'] ) . '" data-count="' . (int) $d['pages'] . '"' : '' );
		$meta  = array_filter( array( $d['author'], $ar ? $d['date_ar'] : $d['date'], $d['pages'] ? $d['pages'] . ( $ar ? ' صفحة' : ' pages' ) : '' ) );
		?>
		<article class="ni-doc">
			<button type="button" class="ni-doc__cover" <?php echo $att; // phpcs:ignore ?> aria-label="<?php echo esc_attr( ( $ar ? 'فتح: ' : 'Open: ' ) . $title ); ?>">
				<img src="<?php echo esc_url( $d['cover'] ); ?>" alt="" loading="lazy" width="765" height="990">
				<span class="ni-doc__open"><i class="ph ph-book-open-text" aria-hidden="true"></i><?php echo esc_html( $ar ? 'افتح المستند' : 'Open document' ); ?></span>
			</button>
			<div class="ni-doc__body"<?php echo $ar ? ' dir="rtl"' : ''; ?>>
				<span class="ni-doc__tag"><?php echo esc_html( $ar ? ( $d['type_ar'] . ' · بالإنجليزية' ) : $d['type'] ); ?></span>
				<h3 class="ni-doc__title" dir="ltr" lang="en"><?php echo esc_html( $title ); ?></h3>
				<div class="ni-doc__meta" dir="ltr"><?php echo esc_html( implode( ' · ', $meta ) ); ?></div>
				<p class="ni-doc__text"><?php echo esc_html( $ar ? $d['summary_ar'] : $d['summary'] ); ?></p>
				<div class="ni-doc__actions">
					<button type="button" class="ni-doc__btn" <?php echo $att; // phpcs:ignore ?>><i class="ph ph-file-pdf" aria-hidden="true"></i><?php echo esc_html( $ar ? 'افتح PDF' : 'Open PDF' ); ?></button>
					<a class="ni-doc__link" href="<?php echo esc_url( $d['pdf'] ); ?>" download><i class="ph ph-download-simple" aria-hidden="true"></i><?php echo esc_html( $ar ? 'تحميل' : 'Download' ); ?></a>
				</div>
			</div>
		</article>
		<?php
	}
	echo '</div>';
	echo ni_viewer_markup(); // phpcs:ignore
	return ob_get_clean();
} );

/* -------------------------------------------------------------------------
 * Email chooser: every mailto link opens a small "write to us" box.
 * ---------------------------------------------------------------------- */
add_action( 'wp_footer', function () {
	$ar = ni_is_rtl();
	?>
	<div class="ni-mailbox" hidden role="dialog" aria-modal="true" aria-labelledby="ni-mailbox-title">
		<div class="ni-mailbox__card">
			<button type="button" class="ni-mailbox__x" aria-label="<?php echo esc_attr( $ar ? 'إغلاق' : 'Close' ); ?>">×</button>
			<div class="ni-eyebrow"><span></span><?php echo esc_html( $ar ? 'راسلنا' : 'Write to us' ); ?></div>
			<h3 id="ni-mailbox-title" class="ni-mailbox__addr" dir="ltr">info@nikoninstitute.org</h3>
			<div class="ni-mailbox__opts">
				<a class="ni-mailbox__opt" data-kind="gmail" target="_blank" rel="noopener" href="#"><i class="ph ph-google-logo"></i><?php echo esc_html( $ar ? 'الكتابة عبر Gmail' : 'Write in Gmail' ); ?></a>
				<a class="ni-mailbox__opt" data-kind="outlook" target="_blank" rel="noopener" href="#"><i class="ph ph-microsoft-outlook-logo"></i><?php echo esc_html( $ar ? 'الكتابة عبر Outlook' : 'Write in Outlook' ); ?></a>
				<a class="ni-mailbox__opt" data-kind="mailto" href="#"><i class="ph ph-envelope-simple"></i><?php echo esc_html( $ar ? 'تطبيق البريد على جهازك' : 'Your email app' ); ?></a>
				<button type="button" class="ni-mailbox__opt" data-kind="copy" data-done="<?php echo esc_attr( $ar ? 'تم نسخ العنوان' : 'Address copied' ); ?>"><i class="ph ph-copy"></i><span><?php echo esc_html( $ar ? 'نسخ العنوان' : 'Copy address' ); ?></span></button>
				<a class="ni-mailbox__opt ni-mailbox__opt--main" href="<?php echo esc_url( ni_url( 'contact' ) ); ?>#ni-form-contact"><i class="ph ph-paper-plane-tilt"></i><?php echo esc_html( $ar ? 'أرسل رسالة من الموقع' : 'Send a message from this site' ); ?></a>
			</div>
		</div>
	</div>
	<?php
} );

/** Is this post a long-form article (category "articles")? */
function ni_is_article( $id = null ) {
	return has_category( array( 'articles', 'policy-briefs', 'working-papers', 'research-reports' ), $id ? $id : get_the_ID() );
}

/** Knowledge section a publication belongs to: [ ni_pages key, EN label, AR label ]. */
function ni_pub_section( $id = null ) {
	$id = $id ? $id : get_the_ID();
	if ( has_category( 'policy-briefs', $id ) ) {
		return array( 'briefs', 'Policy Briefs', 'موجزات السياسات' );
	}
	if ( has_category( 'working-papers', $id ) ) {
		return array( 'papers', 'Working Papers', 'أوراق العمل' );
	}
	if ( has_category( 'research-reports', $id ) ) {
		return array( 'resReports', 'Research Reports', 'التقارير البحثية' );
	}
	return array( 'marhub', 'Research Articles', 'المقالات البحثية' );
}

/** Reading-time + author initials helpers for articles. */
function ni_read_minutes( $id ) {
	$m = (int) get_post_meta( $id, '_ni_minutes', true );
	return $m ? $m : max( 1, (int) round( str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $id ) ) ) / 220 ) );
}

/** PDF preview for a post that carries a full document: [ url, pages-dir url, page count ] or null. */
function ni_post_pdf( $id ) {
	$url = get_post_meta( $id, '_ni_pdf', true );
	return $url ? array( $url, get_post_meta( $id, '_ni_pdf_pages_dir', true ), (int) get_post_meta( $id, '_ni_pdf_pages', true ) ) : null;
}

/** Inline document reader: PDF frame on desktop, page images on phones. */
function ni_pdf_preview( $id ) {
	$pdf = ni_post_pdf( $id );
	if ( ! $pdf ) {
		return '';
	}
	list( $url, $dir, $n ) = $pdf;
	$ar  = ni_is_rtl();
	$doc = 'ar' === get_post_meta( $id, '_ni_lang', true ) || ! $ar;
	ob_start();
	?>
	<section class="ni-pdfprev" id="read-document" aria-label="<?php echo esc_attr( $ar ? 'معاينة المستند' : 'Document preview' ); ?>">
		<div class="ni-pdfprev__bar">
			<span class="ni-pdfprev__label"><i class="ph ph-file-pdf" aria-hidden="true"></i><span><strong><?php echo esc_html( $ar ? 'المستند الكامل' : 'Full document' ); ?></strong><?php echo esc_html( $n ? ( $ar ? sprintf( 'PDF · %d صفحات', $n ) : sprintf( 'PDF · %d pages', $n ) ) : 'PDF' ); ?></span></span>
			<span class="ni-pdfprev__acts">
				<a class="ni-pdfprev__btn ni-pdfprev__btn--ghost" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><i class="ph ph-arrows-out" aria-hidden="true"></i><?php echo esc_html( $ar ? 'فتح بملء الشاشة' : 'Open full screen' ); ?></a>
				<a class="ni-pdfprev__btn" href="<?php echo esc_url( $url ); ?>" download><i class="ph ph-download-simple" aria-hidden="true"></i><?php echo esc_html( $ar ? 'تحميل PDF' : 'Download PDF' ); ?></a>
			</span>
		</div>
		<div class="ni-pdfprev__frame"><iframe src="<?php echo esc_url( $url ); ?>#view=FitH&amp;navpanes=0" title="<?php echo esc_attr( get_the_title( $id ) ); ?>" loading="lazy"></iframe></div>
		<?php if ( $dir && $n ) : ?>
		<div class="ni-pdfprev__pages"<?php echo $doc ? '' : ' dir="ltr"'; ?>>
			<?php for ( $i = 1; $i <= $n; $i++ ) : ?>
				<figure><img src="<?php echo esc_url( sprintf( '%s/p-%02d.jpg', untrailingslashit( $dir ), $i ) ); ?>" alt="<?php echo esc_attr( ( $ar ? 'صفحة ' : 'Page ' ) . $i ); ?>" loading="lazy" width="909" height="1286"><figcaption><?php echo (int) $i; ?> / <?php echo (int) $n; ?></figcaption></figure>
			<?php endfor; ?>
		</div>
		<?php endif; ?>
	</section>
	<?php
	return ob_get_clean();
}
function ni_initials( $name ) {
	$p = preg_split( '/\s+/', trim( preg_replace( '/^(Dr|Prof|Mr|Mrs|Ms|Eng)\.?\s+/i', '', $name ) ) );
	return strtoupper( mb_substr( $p[0], 0, 1 ) . ( count( $p ) > 1 ? mb_substr( end( $p ), 0, 1 ) : '' ) );
}

/** [ni_articles] — long-form research articles, listed on NIKON MARHUB. */
add_shortcode( 'ni_articles', function ( $atts ) {
	$atts  = shortcode_atts( array( 'limit' => 12, 'cat' => 'articles', 'tag_en' => 'Article', 'tag_ar' => 'مقال' ), $atts );
	$ar    = ni_is_rtl();
	$all   = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'category_name' => sanitize_title( $atts['cat'] ), 'numberposts' => 60, 'orderby' => array( 'date' => 'DESC', 'ID' => 'DESC' ) ) );
	$seen  = array();
	$posts = array();
	foreach ( $all as $p ) {
		$lang = get_post_meta( $p->ID, '_ni_lang', true ) === 'ar' ? 'ar' : 'en';
		if ( ! $ar && 'ar' === $lang ) {
			continue;
		}
		if ( $ar && 'en' === $lang ) {
			// Show an English article in Arabic only when it has no Arabic version.
			$pair = (int) get_post_meta( $p->ID, '_ni_pair', true );
			if ( $pair && 'publish' === get_post_status( $pair ) ) {
				continue;
			}
		}
		$k = strtolower( preg_replace( '/[^a-z0-9\p{Arabic}]+/iu', '', get_the_title( $p ) ) );
		if ( isset( $seen[ $k ] ) ) {
			continue;
		}
		$seen[ $k ] = 1;
		$p->ni_en   = $ar && 'en' === $lang;
		$posts[]    = $p;
		if ( count( $posts ) >= (int) $atts['limit'] ) {
			break;
		}
	}
	ob_start();
	if ( ! $posts ) {
		echo ni_empty_state( 'New publications and reports will appear here as they are released.', 'ستظهر هنا المنشورات والتقارير الجديدة فور صدورها.' ); // phpcs:ignore
		return ob_get_clean();
	}
	echo '<div class="ni-arts">';
	foreach ( $posts as $i => $p ) {
		$en     = ! $ar || $p->ni_en;
		$author = get_post_meta( $p->ID, '_ni_author', true );
		$thumb  = ni_post_photo( $p );
		$mins   = ni_read_minutes( $p->ID );
		$arrow  = $en ? '→' : '←';
		?>
		<a class="ni-art ni-art--lead" href="<?php echo esc_url( get_permalink( $p ) ); ?>"<?php echo ( $ar && $en ) ? ' dir="ltr" lang="en"' : ''; ?>>
			<span class="ni-art__media">
				<?php if ( $thumb ) : ?><img src="<?php echo esc_url( $thumb ); ?>" alt="" loading="lazy"><?php else : ?><span class="ni-art__blank">NIKON</span><?php endif; ?>
				<span class="ni-art__tag"><?php echo esc_html( $en ? ( $ar ? $atts['tag_en'] . ' · English' : $atts['tag_en'] ) : $atts['tag_ar'] ); ?></span>
			</span>
			<span class="ni-art__body">
				<?php $pdfn = ni_post_pdf( $p->ID ); ?>
				<span class="ni-art__meta"><?php echo esc_html( get_the_date( '', $p ) ); ?> · <?php echo esc_html( $pdfn ? ( $en ? sprintf( 'PDF · %d pages', $pdfn[2] ) : sprintf( 'PDF · %d صفحات', $pdfn[2] ) ) : ( $en ? sprintf( '%d min read', $mins ) : sprintf( '%d دقائق للقراءة', $mins ) ) ); ?></span>
				<span class="ni-art__title"><?php echo esc_html( get_the_title( $p ) ); ?></span>
				<?php $sum = ni_post_summary( $p, 32 ); ?>
				<?php if ( $sum ) : ?><span class="ni-art__text"><?php echo esc_html( $sum ); ?></span><?php endif; ?>
				<span class="ni-art__foot">
					<?php if ( $author ) : ?><span class="ni-art__by"><span class="ni-avatar ni-avatar--sm"><?php echo esc_html( ni_initials( $author ) ); ?></span><?php echo esc_html( $author ); ?></span><?php endif; ?>
					<span class="ni-art__more"><?php echo esc_html( $pdfn ? ( $en ? 'Preview PDF' : 'معاينة PDF' ) : ( $en ? ( 'articles' === $atts['cat'] ? 'Read article' : 'Read report' ) : ( 'articles' === $atts['cat'] ? 'اقرأ المقال' : 'اقرأ التقرير' ) ) ); ?> <?php echo esc_html( $arrow ); ?></span>
				</span>
			</span>
		</a>
		<?php
	}
	echo '</div>';
	return ob_get_clean();
} );

/** Category IDs that count as news on the site (News, Events, Press release). */
function ni_news_cat_ids() {
	$ids = array();
	foreach ( array( 'news', 'events', 'press-release' ) as $slug ) {
		$t = get_category_by_slug( $slug );
		if ( $t ) {
			$ids[] = (int) $t->term_id;
		}
	}
	return $ids;
}
function ni_article_cat_ids() {
	$t = get_category_by_slug( 'articles' );
	return $t ? array( (int) $t->term_id ) : array();
}

/** Latest news posts (no articles) in the current language. */
/** Posts for the current language; Arabic falls back to English items that have no Arabic translation yet. */
function ni_lang_meta_query() {
	if ( 'ar' !== ni_lang() ) {
		return array( array( 'key' => '_ni_lang', 'value' => 'en' ) );
	}
	return array(
		'relation' => 'OR',
		array( 'key' => '_ni_lang', 'value' => 'ar' ),
		array(
			'relation' => 'AND',
			array( 'key' => '_ni_lang', 'value' => 'en' ),
			array( 'key' => '_ni_pair', 'compare' => 'NOT EXISTS' ),
		),
	);
}

function ni_latest_news( $count ) {
	return get_posts( array(
		'post_type'        => 'post',
		'post_status'      => 'publish',
		'numberposts'      => $count,
		'category__in'     => ni_news_cat_ids(),
		'category__not_in' => ni_article_cat_ids(),
		'meta_query'       => ni_lang_meta_query(), // phpcs:ignore
	) );
}

/** Thumbnail URL of a post, falling back to its language pair's. */
function ni_post_photo( $p, $size = 'large' ) {
	$u = get_the_post_thumbnail_url( $p, $size );
	if ( ! $u ) {
		$pair = (int) get_post_meta( $p->ID, '_ni_pair', true );
		if ( $pair ) {
			$u = get_the_post_thumbnail_url( $pair, $size );
		}
	}
	return $u;
}

function ni_post_summary( $p, $words = 26 ) {
	return has_excerpt( $p ) ? get_the_excerpt( $p ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $p->post_content ) ), $words, '…' );
}

/** Home page "News & events" section. */
function ni_home_news() {
	$ar    = ni_is_rtl();
	$arrow = $ar ? '←' : '→';
	$news  = ni_latest_news( 3 );
	if ( ! $news ) {
		return '';
	}
	$all   = ni_url( 'newsItems' );
	ob_start();
	?>
	<section class="ni-hnews" data-screen-label="News and events">
		<div class="ni-hnews__in">
			<div class="ni-hnews__head">
				<div>
					<div class="ni-pubhead__eyebrow"><?php echo esc_html( ni_l( 'Latest', 'الأحدث' ) ); ?></div>
					<h2><?php echo esc_html( ni_l( 'News & events', 'الأخبار والفعاليات' ) ); ?></h2>
				</div>
				<a class="ni-hnews__all" href="<?php echo esc_url( $all ); ?>"><?php echo esc_html( ni_l( 'View all', 'عرض الكل' ) ); ?> <span><?php echo esc_html( $arrow ); ?></span></a>
			</div>
			<div class="ni-hnews__grid">
				<?php if ( $news ) : $lead = array_shift( $news ); $ph = ni_post_photo( $lead ); ?>
					<article class="ni-hnews__lead">
						<a class="ni-hnews__img" href="<?php echo esc_url( get_permalink( $lead ) ); ?>" tabindex="-1" aria-hidden="true"><?php if ( $ph ) : ?><img src="<?php echo esc_url( $ph ); ?>" alt="" loading="lazy"><?php endif; ?></a>
						<div class="ni-hnews__date"><?php echo esc_html( get_the_date( '', $lead ) ); ?></div>
						<h3><a href="<?php echo esc_url( get_permalink( $lead ) ); ?>"><?php echo esc_html( get_the_title( $lead ) ); ?></a></h3>
						<p><?php echo esc_html( ni_post_summary( $lead ) ); ?></p>
						<a class="ni-hnews__more" href="<?php echo esc_url( get_permalink( $lead ) ); ?>"><?php echo esc_html( ni_l( 'Read more', 'اقرأ المزيد' ) ); ?> <span><?php echo esc_html( $arrow ); ?></span></a>
					</article>
				<?php endif; ?>
				<div class="ni-hnews__side">
					<?php foreach ( $news as $p ) : $ph = ni_post_photo( $p, 'medium_large' ); ?>
						<a class="ni-hnews__item" href="<?php echo esc_url( get_permalink( $p ) ); ?>">
							<span class="ni-hnews__thumb"><?php if ( $ph ) : ?><img src="<?php echo esc_url( $ph ); ?>" alt="" loading="lazy"><?php endif; ?></span>
							<span><span class="ni-hnews__date"><?php echo esc_html( get_the_date( '', $p ) ); ?></span><span class="ni-hnews__title"><?php echo esc_html( get_the_title( $p ) ); ?></span></span>
						</a>
					<?php endforeach; ?>
					<div class="ni-hnews__hub">
						<div class="ni-hnews__hubtitle"><i class="ph ph-broadcast"></i> <?php echo esc_html( ni_l( 'Media Center', 'المركز الإعلامي' ) ); ?></div>
						<?php
						foreach ( array(
							array( 'newsItems', ni_l( 'News', 'الأخبار' ), 'ph-newspaper' ),
							array( 'events', ni_l( 'Events', 'الفعاليات' ), 'ph-calendar-dots' ),
							array( 'stories', ni_l( 'Success stories', 'قصص النجاح' ), 'ph-star' ),
							array( 'media', ni_l( 'Media & gallery', 'الإعلام ومعرض الصور' ), 'ph-images' ),
						) as $l ) :
							?>
							<a href="<?php echo esc_url( ni_url( $l[0] ) ); ?>"><span><i class="ph <?php echo esc_attr( $l[2] ); ?>"></i><?php echo esc_html( $l[1] ); ?></span><span><?php echo esc_html( $arrow ); ?></span></a>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

/** [ni_heritage] — archive black & white photographs of learning in Somalia. */
add_shortcode( 'ni_heritage', function () {
	$ids = (array) get_option( 'ni_heritage_ids', array() );
	$ids = array_values( array_filter( array_map( 'intval', $ids ) ) );
	if ( ! $ids ) {
		return '';
	}
	ob_start();
	?>
	<section class="ni-heritage">
		<div class="ni-pubhead">
			<div><div class="ni-pubhead__eyebrow"><?php echo esc_html( ni_l( 'From our archive', 'من أرشيفنا' ) ); ?></div><h2><?php echo esc_html( ni_l( 'A legacy of learning', 'إرث من التعلّم' ) ); ?></h2></div>
			<p><?php echo esc_html( ni_l( 'Classrooms, English lessons and community gatherings from Somalia’s past remind us why education and skills sit at the heart of our work today.', 'فصول دراسية ودروس في اللغة الإنجليزية ولقاءات مجتمعية من ماضي الصومال، تذكّرنا لماذا يقع التعليم وبناء المهارات في صميم عملنا اليوم.' ) ); ?></p>
		</div>
		<div class="ni-heritage__grid">
			<?php foreach ( $ids as $i => $id ) : $full = wp_get_attachment_image_url( $id, 'full' ); ?>
				<a class="ni-heritage__ph ni-heritage__ph--<?php echo (int) $i + 1; ?>" href="<?php echo esc_url( $full ); ?>" data-ni-lightbox>
					<?php echo wp_get_attachment_image( $id, 'large', false, array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
				</a>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
} );

/* ------------------------------------------------------------------
 * Key international & regional days — a hand-made "desk calendar".
 * [ni_days] on News; ni_days_html( 'home' ) on the home page.
 * ------------------------------------------------------------------ */
function ni_days_data() {
	return array(
		array( 'coast-rocky-shore-watchtower', 'June', 'يونيو', '8', '8', false, 'World Oceans Day', 'اليوم العالمي للمحيطات',
			'A global occasion dedicated to celebrating the importance of oceans and encouraging their protection.',
			'مناسبة عالمية للاحتفاء بأهمية المحيطات والتشجيع على حمايتها.',
			'Promote ocean conservation, sustainable fisheries, marine biodiversity and Somalia’s blue economy potential.',
			'تعزيز صون المحيطات والصيد المستدام والتنوع البيولوجي البحري وإمكانات الاقتصاد الأزرق في الصومال.' ),
		array( 'coast-northeast-mountain-beach', 'July', 'يوليو', '25', '25', false, 'African Day of Seas and Oceans', 'اليوم الأفريقي للبحار والمحيطات',
			'Celebrates Africa’s maritime resources and highlights the importance of protecting seas and oceans.',
			'يحتفي بالموارد البحرية لأفريقيا ويُبرز أهمية حماية البحار والمحيطات.',
			'Open discussion on maritime governance, regional cooperation, ocean-based trade and sustainable blue economy development.',
			'فتح النقاش حول الحوكمة البحرية والتعاون الإقليمي والتجارة القائمة على المحيطات وتنمية الاقتصاد الأزرق المستدام.' ),
		array( 'coast-bari-murcanyo', 'August', 'أغسطس', '1', '1', false, 'Marine Protected Areas Day', 'يوم المناطق البحرية المحمية',
			'Raises awareness about the importance of protecting marine ecosystems and biodiversity.',
			'يرفع الوعي بأهمية حماية النظم البيئية البحرية والتنوع البيولوجي.',
			'Promote marine conservation, sustainable coastal management and the development of marine protected areas in Somalia.',
			'تعزيز صون البيئة البحرية والإدارة الساحلية المستدامة وتطوير المناطق البحرية المحمية في الصومال.' ),
		array( 'coast-mogadishu-lido-beach', 'September', 'سبتمبر', 'Third Saturday', 'السبت الثالث', true, 'International Coastal Cleanup Day', 'اليوم الدولي لتنظيف السواحل',
			'Encourages individuals, communities and organisations to work together to keep beaches and coastal environments clean.',
			'يشجّع الأفراد والمجتمعات والمؤسسات على العمل معًا للحفاظ على نظافة الشواطئ والبيئات الساحلية.',
			'Organise community cleanups, environmental awareness campaigns and activities addressing marine pollution.',
			'تنظيم حملات تنظيف مجتمعية وحملات توعية بيئية وأنشطة لمعالجة التلوث البحري.' ),
		array( 'blue-economy-port-sunset', 'September', 'سبتمبر', 'Last Thursday', 'الخميس الأخير', true, 'World Maritime Day', 'اليوم البحري العالمي',
			'Highlights the importance of safe, secure and environmentally responsible maritime transport.',
			'يُبرز أهمية النقل البحري الآمن والمأمون والمسؤول بيئيًا.',
			'Raise discussion on maritime safety, port development, shipping, maritime security and protection of the marine environment.',
			'إثارة النقاش حول السلامة البحرية وتطوير الموانئ والشحن والأمن البحري وحماية البيئة البحرية.' ),
		array( 'coast-mogadishu-shoreline-boats', 'September', 'سبتمبر', 'Dates vary', 'تختلف المواعيد', true, 'Africa Blue Economy Week', 'أسبوع الاقتصاد الأزرق الأفريقي',
			'A regional platform bringing together governments, researchers, businesses and development partners to explore opportunities in Africa’s blue economy.',
			'منصة إقليمية تجمع الحكومات والباحثين وقطاع الأعمال وشركاء التنمية لاستكشاف فرص الاقتصاد الأزرق في أفريقيا.',
			'Share research, promote partnerships and contribute to discussions on sustainable fisheries, investment and marine resource management.',
			'مشاركة البحوث وتعزيز الشراكات والإسهام في النقاشات حول الصيد المستدام والاستثمار وإدارة الموارد البحرية.' ),
	);
}

function ni_days_html( $variant = 'full' ) {
	$ar    = ni_is_rtl();
	$home  = ( 'home' === $variant );
	$arrow = $ar ? '←' : '→';
	$days  = ni_days_data();
	$swash = '<svg class="ni-alm__swash" viewBox="0 0 320 22" preserveAspectRatio="none" aria-hidden="true"><path d="M4 15c48-9 96-12 150-8 44 3 86 7 162-6" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"/><path d="M40 19c60-5 130-6 210-2" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" opacity=".55"/></svg>';
	$months = array(
		array( 'June', 'يونيو', array( 1 ), '8' ),
		array( 'July', 'يوليو', array( 2 ), '25' ),
		array( 'August', 'أغسطس', array( 3 ), '1' ),
		array( 'September', 'سبتمبر', array( 4, 5, 6 ), '' ),
	);
	ob_start();
	?>
	<section class="ni-alm<?php echo $home ? ' ni-alm--home' : ''; ?>" id="<?php echo $home ? 'days' : 'remarkable-days'; ?>" aria-labelledby="ni-alm-title-<?php echo esc_attr( $variant ); ?>">
		<div class="ni-alm__in">
			<header class="ni-alm__head">
				<div class="ni-alm__titles">
					<span class="ni-alm__eyebrow"><?php echo esc_html( ni_l( 'Our calendar of remarkable days', 'تقويمنا للأيام البارزة' ) ); ?></span>
					<h2 class="ni-alm__title" id="ni-alm-title-<?php echo esc_attr( $variant ); ?>"><?php echo esc_html( ni_l( 'Key International and', 'أبرز الأيام الدولية' ) ); ?> <span class="ni-alm__hl"><?php echo esc_html( ni_l( 'Regional Days', 'والإقليمية' ) ); ?><?php echo $swash; // phpcs:ignore ?></span></h2>
					<p class="ni-alm__sub"><?php echo esc_html( ni_l( 'for the Blue Economy and Coastal Sustainability', 'للاقتصاد الأزرق واستدامة السواحل' ) ); ?></p>
				</div>
				<p class="ni-alm__note"><svg viewBox="0 0 60 40" aria-hidden="true"><path d="M56 6C40 4 22 10 14 26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M8 18l5 10 9-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><?php echo esc_html( ni_l( 'June to September is our ocean season. These are the days we mark, every year, with communities, students and partners.', 'من يونيو إلى سبتمبر موسمنا البحري. هذه هي الأيام التي نحييها كل عام مع المجتمعات والطلاب والشركاء.' ) ); ?></p>
			</header>

			<ol class="ni-alm__tide" aria-label="<?php echo esc_attr( ni_l( 'Months', 'الأشهر' ) ); ?>">
				<?php foreach ( $months as $m ) : ?>
					<li><span class="ni-alm__mon"><?php echo esc_html( $ar ? $m[1] : $m[0] ); ?></span><span class="ni-alm__pins"><?php foreach ( $m[2] as $n ) : ?><a href="#<?php echo $home ? 'hday' : 'day'; ?>-<?php echo (int) $n; ?>"><?php echo esc_html( sprintf( '%02d', $n ) ); ?></a><?php endforeach; ?></span></li>
				<?php endforeach; ?>
			</ol>

			<ol class="ni-alm__grid">
				<?php foreach ( $days as $i => $d ) : $n = $i + 1; ?>
					<li class="ni-leaf" id="<?php echo $home ? 'hday' : 'day'; ?>-<?php echo (int) $n; ?>">
						<div class="ni-leaf__top"><span class="ni-leaf__ring" aria-hidden="true"></span><span class="ni-leaf__ring" aria-hidden="true"></span><span class="ni-leaf__mon"><?php echo esc_html( $ar ? $d[2] : $d[1] ); ?></span><span class="ni-leaf__no"><?php echo esc_html( sprintf( '%02d', $n ) ); ?></span></div>
						<div class="ni-leaf__day<?php echo $d[5] ? ' is-text' : ''; ?>"><?php echo esc_html( $ar ? $d[4] : $d[3] ); ?></div>
						<figure class="ni-leaf__photo"><img src="<?php echo esc_url( ni_asset( 'img/coast/' . $d[0] . '.webp' ) ); ?>" alt="" loading="lazy" width="600" height="400"></figure>
						<h3><?php echo esc_html( $ar ? $d[7] : $d[6] ); ?></h3>
						<p><?php echo esc_html( $ar ? $d[9] : $d[8] ); ?></p>
						<?php if ( ! $home ) : ?>
							<p class="ni-leaf__role"><span><?php echo esc_html( ni_l( 'What NIKON does', 'ما يقوم به نيكون' ) ); ?></span><?php echo esc_html( $ar ? $d[11] : $d[10] ); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>

			<footer class="ni-alm__foot">
				<p class="ni-alm__motto"><?php echo esc_html( ni_l( 'Healthy Oceans. Prosperous Communities. A Sustainable Somalia.', 'محيطات سليمة. مجتمعات مزدهرة. صومال مستدام.' ) ); ?></p>
				<?php if ( $home ) : ?>
					<a class="ni-alm__more" href="<?php echo esc_url( ni_url( 'newsItems' ) ); ?>#remarkable-days"><?php echo esc_html( ni_l( 'See the full calendar', 'اطّلع على التقويم كاملًا' ) ); ?> <span aria-hidden="true"><?php echo esc_html( $arrow ); ?></span></a>
				<?php else : ?>
					<p class="ni-alm__sign"><img src="<?php echo esc_url( ni_asset( 'img/nikon-mark.svg' ) ); ?>" alt="" width="34" height="39"><span><b><?php echo esc_html( ni_l( 'NIKON Institute', 'معهد نيكون' ) ); ?></b><?php echo esc_html( ni_l( 'Knowledge for a Sustainable Future', 'المعرفة من أجل مستقبل مستدام' ) ); ?></span></p>
				<?php endif; ?>
			</footer>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'ni_days', function () {
	return ni_days_html( 'full' );
} );
