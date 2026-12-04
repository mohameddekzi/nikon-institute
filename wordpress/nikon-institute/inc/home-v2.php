<?php
/**
 * Home page — "Somali coast" concept (rebrand 2026).
 * Bilingual: every string goes through ni_l( en, ar ).
 *
 * @package nikon-institute
 */

/** Theme image URL under assets/img/coast/. */
function ni_coast_img( $file ) {
	return ni_asset( 'img/coast/' . $file );
}

/** <img> for a coast image with intrinsic width/height (stable layout). */
function ni_coast_tag( $file, $alt = '', $lazy = true ) {
	static $dims = array();
	if ( ! isset( $dims[ $file ] ) ) {
		$sz             = @getimagesize( NI_DIR . '/assets/img/coast/' . $file ); // phpcs:ignore
		$dims[ $file ] = $sz ? array( $sz[0], $sz[1] ) : array( 0, 0 );
	}
	$d = $dims[ $file ];
	$small  = preg_replace( '/\.webp$/', '-1280.webp', $file );
	$srcset = ( $small !== $file && file_exists( NI_DIR . '/assets/img/coast/' . $small ) ) ? ' srcset="' . esc_url( ni_coast_img( $small ) ) . ' 1280w, ' . esc_url( ni_coast_img( $file ) ) . ' ' . (int) $d[0] . 'w" sizes="100vw"' : '';
	return '<img src="' . esc_url( ni_coast_img( $file ) ) . '"' . $srcset . ' alt="' . esc_attr( $alt ) . '"' . ( $d[0] ? ' width="' . (int) $d[0] . '" height="' . (int) $d[1] . '"' : '' ) . ( $lazy ? ' loading="lazy" decoding="async"' : '' ) . '>';
}

/** The six coastal research zones (from the Institutional Profile, §9). */
function ni_coast_zones() {
	return array(
		array( ni_l( 'Northwestern Coast', 'الساحل الشمالي الغربي' ), ni_l( 'Djibouti border / Zeila → Berbera', 'حدود جيبوتي / زيلع ← بربرة' ), ni_l( 'Zeila, Lughaya, Berbera', 'زيلع، لوغاية، بربرة' ), ni_l( 'Awdal, Woqooyi Galbeed', 'أودل، وقوي غلبيد' ) ),
		array( ni_l( 'Northern Coast – Gulf of Aden', 'الساحل الشمالي – خليج عدن' ), ni_l( 'Berbera → Laasqoray', 'بربرة ← لاسقوري' ), ni_l( 'Berbera, Ceel-Sheekh, Xiis, Maydh, Laasqoray', 'بربرة، عيل شيخ، حيس، ميط، لاسقوري' ), ni_l( 'Woqooyi Galbeed, Sanaag', 'وقوي غلبيد، سناج' ) ),
		array( ni_l( 'Northeastern Coast', 'الساحل الشمالي الشرقي' ), ni_l( 'Laasqoray → Ras Hafun', 'لاسقوري ← رأس حافون' ), ni_l( 'Qandala, Bosaso, Caluula, Bargaal, Hafun', 'قندلا، بوصاصو، علولة، بارغال، حافون' ), ni_l( 'Sanaag, Bari', 'سناج، باري' ) ),
		array( ni_l( 'Central Coast', 'الساحل الأوسط' ), ni_l( 'Ras Hafun → Cadale', 'رأس حافون ← عدلي' ), ni_l( 'Eyl, Bandarbeyla, Garacad, Hobyo, Xarardheere, Cadale', 'إيل، بندربيلا، غرعد، هوبيو، حرارديري، عدلي' ), ni_l( 'Bari, Nugaal, Mudug, Galgaduud, Middle Shabelle', 'باري، نوغال، مدق، جلجدود، شبيلي الوسطى' ) ),
		array( ni_l( 'Southern Coast', 'الساحل الجنوبي' ), ni_l( 'Cadale → Kismayo', 'عدلي ← كسمايو' ), ni_l( 'Mogadishu, Marka, Baraawe, Kismayo', 'مقديشو، مركا، براوة، كسمايو' ), ni_l( 'Middle Shabelle, Banaadir, Lower Shabelle, Lower Juba', 'شبيلي الوسطى، بنادر، شبيلي السفلى، جوبا السفلى' ) ),
		array( ni_l( 'Southwestern Coast', 'الساحل الجنوبي الغربي' ), ni_l( 'Kismayo → Ras Kamboni / Kenya border', 'كسمايو ← راس كامبوني / حدود كينيا' ), ni_l( 'Kismayo, Kudhaa, Badhadhe, Ras Kamboni', 'كسمايو، كودها، بدهادي، راس كامبوني' ), ni_l( 'Lower Juba', 'جوبا السفلى' ) ),
	);
}

function ni_home_data() {
	$divs = array(
					array( 'ph-fish', ni_l( 'Marine Science and Natural Resources', 'العلوم البحرية والموارد الطبيعية' ), ni_l( 'Marine ecosystems, oceanography, fisheries, biodiversity and coastal habitats.', 'النظم البيئية البحرية وعلوم المحيطات ومصايد الأسماك والتنوع البيولوجي والموائل الساحلية.' ) ),
					array( 'ph-boat', ni_l( 'Blue Economy and Maritime Development', 'الاقتصاد الأزرق والتنمية البحرية' ), ni_l( 'Fisheries, aquaculture, ports, shipping and maritime trade.', 'مصايد الأسماك والاستزراع المائي والموانئ والشحن والتجارة البحرية.' ) ),
					array( 'ph-scales', ni_l( 'Maritime Governance and Institutions', 'الحوكمة البحرية والمؤسسات' ), ni_l( 'Coastal governance, policy frameworks, fisheries management and regulation.', 'الحوكمة الساحلية وأطر السياسات وإدارة المصايد والتنظيم.' ) ),
					array( 'ph-waves', ni_l( 'Climate Change and Coastal Resilience', 'تغيّر المناخ والقدرة الساحلية على الصمود' ), ni_l( 'Coastal erosion, marine pollution, conservation and adaptation.', 'تآكل السواحل والتلوث البحري والحفظ والتكيّف.' ) ),
					array( 'ph-scroll', ni_l( 'Maritime History and Cultural Heritage', 'التاريخ البحري والتراث الثقافي' ), ni_l( 'Historical ports, trade routes, archaeology and traditional knowledge.', 'الموانئ التاريخية وطرق التجارة والآثار والمعارف التقليدية.' ) ),
	);
	$themes = array(
					array( 'blue-economy-port-sunset.webp', 'ph-anchor', ni_l( 'Coastal and Blue Economy Development', 'التنمية الساحلية والاقتصاد الأزرق' ), ni_l( 'Fisheries, aquaculture, ports, maritime transport, coastal tourism and marine industries.', 'المصايد والاستزراع المائي والموانئ والنقل البحري والسياحة الساحلية والصناعات البحرية.' ) ),
					array( 'coast-central-port-peninsula.webp', 'ph-chart-line-up', ni_l( 'Economic Development and Investment', 'التنمية الاقتصادية والاستثمار' ), ni_l( 'Coastal investment, maritime trade, infrastructure, jobs and livelihoods.', 'الاستثمار الساحلي والتجارة البحرية والبنية التحتية وفرص العمل وسبل العيش.' ) ),
					array( 'coast-rocky-shore-watchtower.webp', 'ph-bank', ni_l( 'Governance and Institutional Development', 'الحوكمة والتطوير المؤسسي' ), ni_l( 'Maritime policy, fisheries administration, resource management and accountability.', 'السياسات البحرية وإدارة المصايد وإدارة الموارد والمساءلة.' ) ),
					array( 'blue-economy-aquaculture.webp', 'ph-plant', ni_l( 'Climate and Environmental Sustainability', 'المناخ والاستدامة البيئية' ), ni_l( 'Shoreline change, mangroves and coral reefs, marine pollution and adaptation.', 'تغيّر خط الساحل وأشجار المانغروف والشعاب المرجانية والتلوث البحري والتكيّف.' ) ),
					array( 'coast-mogadishu-shoreline-boats.webp', 'ph-scroll', ni_l( 'History and Cultural Heritage', 'التاريخ والتراث الثقافي' ), ni_l( 'Ancient ports, coastal cities, navigation and Indian Ocean trade connections.', 'الموانئ القديمة والمدن الساحلية والملاحة وروابط التجارة في المحيط الهندي.' ) ),
					array( 'coast-mogadishu-lido-beach.webp', 'ph-users-three', ni_l( 'Community Development and Peacebuilding', 'تنمية المجتمع وبناء السلام' ), ni_l( 'Coastal livelihoods, youth and women’s empowerment, inclusion and conflict prevention.', 'سبل العيش الساحلية وتمكين الشباب والنساء والإدماج ومنع النزاعات.' ) ),
	);
	$progs = array(
					array( ni_l( 'Coastal and Marine Research', 'البحوث الساحلية والبحرية' ), ni_l( 'Marine studies, coastal mapping, resource assessments, biodiversity and scientific publications.', 'الدراسات البحرية ورسم خرائط السواحل وتقييم الموارد والتنوع البيولوجي والمنشورات العلمية.' ) ),
					array( ni_l( 'Blue Economy Development', 'تنمية الاقتصاد الأزرق' ), ni_l( 'Fisheries, aquaculture, investment, maritime industries and value chains.', 'المصايد والاستزراع المائي والاستثمار والصناعات البحرية وسلاسل القيمة.' ) ),
					array( ni_l( 'Coastal Community Development', 'تنمية المجتمعات الساحلية' ), ni_l( 'Livelihoods, entrepreneurship, youth and women’s empowerment.', 'سبل العيش وريادة الأعمال وتمكين الشباب والنساء.' ) ),
					array( ni_l( 'Maritime Governance', 'الحوكمة البحرية' ), ni_l( 'Policy development, institutional strengthening and maritime administration.', 'تطوير السياسات وتعزيز المؤسسات والإدارة البحرية.' ) ),
					array( ni_l( 'Climate Resilience and Environment', 'القدرة على الصمود المناخي والبيئة' ), ni_l( 'Coastal adaptation, environmental protection and ecosystem restoration.', 'التكيّف الساحلي وحماية البيئة واستعادة النظم البيئية.' ) ),
					array( ni_l( 'Maritime History and Heritage', 'التاريخ والتراث البحري' ), ni_l( 'Historical research, archives, archaeological documentation and preservation.', 'البحث التاريخي والأرشيف والتوثيق الأثري والصون.' ) ),
					array( ni_l( 'Regional Cooperation and Peacebuilding', 'التعاون الإقليمي وبناء السلام' ), ni_l( 'Indian Ocean cooperation, regional trade and maritime dialogue.', 'التعاون في المحيط الهندي والتجارة الإقليمية والحوار البحري.' ) ),
					array( ni_l( 'Research, Education and Innovation', 'البحث والتعليم والابتكار' ), ni_l( 'Applied research, technology, knowledge exchange and professional training.', 'البحث التطبيقي والتكنولوجيا وتبادل المعرفة والتدريب المهني.' ) ),
	);
	$sdgs = array(
					array( 4, '#C5192D', ni_l( 'Quality Education', 'التعليم الجيد' ), ni_l( 'Research education, training and knowledge development', 'التعليم البحثي والتدريب وتنمية المعرفة' ) ),
					array( 5, '#FF3A21', ni_l( 'Gender Equality', 'المساواة بين الجنسين' ), ni_l( 'Women’s leadership in coastal economies', 'قيادة المرأة في الاقتصادات الساحلية' ) ),
					array( 8, '#A21942', ni_l( 'Decent Work and Economic Growth', 'العمل اللائق ونمو الاقتصاد' ), ni_l( 'Blue Economy, fisheries and employment', 'الاقتصاد الأزرق والمصايد والتوظيف' ) ),
					array( 9, '#FD6925', ni_l( 'Industry, Innovation and Infrastructure', 'الصناعة والابتكار والهياكل الأساسية' ), ni_l( 'Maritime infrastructure and innovation', 'البنية التحتية البحرية والابتكار' ) ),
					array( 13, '#3F7E44', ni_l( 'Climate Action', 'العمل المناخي' ), ni_l( 'Coastal adaptation and resilience', 'التكيّف الساحلي والقدرة على الصمود' ) ),
					array( 14, '#0A97D9', ni_l( 'Life Below Water', 'الحياة تحت الماء' ), ni_l( 'Sustainable marine resource management', 'الإدارة المستدامة للموارد البحرية' ) ),
					array( 16, '#00689D', ni_l( 'Peace, Justice and Strong Institutions', 'السلام والعدل والمؤسسات القوية' ), ni_l( 'Maritime governance and institutions', 'الحوكمة البحرية والمؤسسات' ) ),
					array( 17, '#19486A', ni_l( 'Partnerships for the Goals', 'عقد الشراكات لتحقيق الأهداف' ), ni_l( 'National, regional and international cooperation', 'التعاون الوطني والإقليمي والدولي' ) ),
	);
	$gal = array(
				array( 'coast-mogadishu-lido-aerial.webp', ni_l( 'Lido Beach, Mogadishu', 'شاطئ ليدو، مقديشو' ) ),
				array( 'coast-bari-murcanyo.webp', ni_l( 'Murcanyo, Bari', 'مورجانيو، باري' ) ),
				array( 'coast-northeast-mountain-beach.webp', '' ),
				array( 'coast-central-headland.webp', '' ),
				array( 'coast-mogadishu-old-port.webp', ni_l( 'Old Port, Mogadishu', 'الميناء القديم، مقديشو' ) ),
				array( 'coast-rocky-shore-watchtower.webp', '' ),
				array( 'coast-central-port-peninsula.webp', '' ),
				array( 'coast-mogadishu-shoreline-boats.webp', ni_l( 'Mogadishu shoreline', 'ساحل مقديشو' ) ),
	);
	return compact( 'divs', 'themes', 'progs', 'sdgs', 'gal' );
}

/** SVG seabed: coral, rocks and swaying seagrass silhouettes. */
function ni_seabed_svg() {
	return '<svg class="nh-seabed" viewBox="0 0 1440 260" preserveAspectRatio="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">'
		. '<g class="nh-seabed__grass" fill="#0E2D5E">'
		. '<path class="g1" d="M120 260 C118 200 132 160 122 110 C136 160 140 205 138 260Z"/>'
		. '<path class="g2" d="M150 260 C154 210 142 170 156 128 C160 172 164 214 166 260Z"/>'
		. '<path class="g3" d="M1210 260 C1206 196 1222 150 1210 96 C1228 150 1230 204 1228 260Z"/>'
		. '<path class="g1" d="M1246 260 C1250 214 1238 178 1252 140 C1256 180 1260 220 1262 260Z"/>'
		. '<path class="g2" d="M760 260 C756 214 770 178 760 138 C776 180 778 220 776 260Z"/>'
		. '</g>'
		. '<path fill="#112F62" d="M0 200 C90 170 170 186 250 168 C300 140 330 120 360 150 C380 120 410 112 430 140 C470 170 560 160 640 176 C720 190 790 150 870 160 C930 128 960 120 990 150 C1010 128 1040 126 1060 152 C1130 176 1240 150 1320 170 C1380 182 1420 176 1440 170 L1440 260 L0 260Z"/>'
		. '<path fill="#0B2148" d="M0 230 C120 210 220 222 340 214 C470 204 580 226 720 220 C860 214 980 196 1110 206 C1230 216 1340 204 1440 210 L1440 260 L0 260Z"/>'
		. '<g fill="#0F2A59"><path d="M330 150 l-8 -40 l10 22 l4 -46 l8 40 l6 -30 l2 52Z"/><path d="M980 150 l-6 -34 l9 18 l5 -40 l7 36 l7 -26 l0 46Z"/></g>'
		. '</svg>';
}

/** Animated surface waves (3 layers) ending in the sand colour. */
function ni_waves_svg() {
	$w = 'M0 60 C120 30 240 30 360 60 C480 90 600 90 720 60 C840 30 960 30 1080 60 C1200 90 1320 90 1440 60 C1560 30 1680 30 1800 60 C1920 90 2040 90 2160 60 C2280 30 2400 30 2520 60 C2640 90 2760 90 2880 60 L2880 140 L0 140Z';
	return '<div class="nh-waves" aria-hidden="true">'
		. '<svg class="nh-wave nh-wave--1" viewBox="0 0 2880 140" preserveAspectRatio="none"><path d="' . $w . '"/></svg>'
		. '<svg class="nh-wave nh-wave--2" viewBox="0 0 2880 140" preserveAspectRatio="none"><path d="' . $w . '"/></svg>'
		. '<svg class="nh-wave nh-wave--3" viewBox="0 0 2880 140" preserveAspectRatio="none"><path d="' . $w . '"/></svg>'
		. '</div>';
}

function ni_home_v2() {
	$ar    = ni_is_rtl();
	$arrow = $ar ? '←' : '→';
	$lang  = $ar ? 'ar' : 'en';
	extract( ni_home_data() ); // phpcs:ignore
	ob_start();
	?>
	<div class="nh" id="nh">

	<!-- depth gauge -->
	<aside class="nh-gauge" aria-hidden="true">
		<div class="nh-gauge__rail"><span class="nh-gauge__fill"></span></div>
		<div class="nh-gauge__read"><strong class="nh-gauge__m">0 m</strong><span class="nh-gauge__z"><?php echo esc_html( ni_l( 'Surface', 'السطح' ) ); ?></span></div>
	</aside>

	<!-- ===================== SURFACE / HERO ===================== -->
	<section class="nh-hero" data-depth="0" data-zone-name="<?php echo esc_attr( ni_l( 'Surface', 'السطح' ) ); ?>">
		<?php
		$slides = array(
			array( 'hero-slide-spit.webp', ni_l( 'Mangrove sand spit, Somali coast', 'لسان رملي ومانغروف، الساحل الصومالي' ), 'Photo © Cawale Koronto', ni_l( 'Ecosystems', 'النظم البيئية' ) ),
			array( 'hero-lido.webp', ni_l( 'Lido Beach, Mogadishu', 'شاطئ ليدو، مقديشو' ), '', ni_l( 'Communities', 'المجتمعات' ) ),
			array( 'hero-slide-sunset.webp', ni_l( 'Ports & maritime trade', 'الموانئ والتجارة البحرية' ), '', ni_l( 'Blue Economy', 'الاقتصاد الأزرق' ) ),
		);
		?>
		<div class="nh-hero__bg" data-px="-0.12">
			<?php foreach ( $slides as $i => $sl ) : ?>
				<div class="nh-slide<?php echo 0 === $i ? ' is-on' : ''; ?>" data-i="<?php echo (int) $i; ?>"><?php echo ni_coast_tag( $sl[0], '', 0 !== $i ); // phpcs:ignore ?></div>
			<?php endforeach; ?>
		</div>
		<div class="nh-hero__shade" aria-hidden="true"></div>
		<div class="nh-hero__sun" aria-hidden="true"></div>
		<div class="nh-hero__in" data-px="0.18">
			<p class="nh-hero__kicker"><?php echo esc_html( ni_l( 'NIKON Institute · Somalia’s coast & ocean', 'معهد نيكون · سواحل الصومال ومحيطها' ) ); ?></p>
			<h1 class="nh-hero__title"><?php echo esc_html( ni_l( 'Unlocking the Potential of the', 'إطلاق إمكانات' ) ); ?> <span class="nh-hand"><?php echo esc_html( ni_l( 'Somali Coastline', 'الساحل الصومالي' ) ); ?></span></h1>
			<p class="nh-hero__lead"><?php echo esc_html( ni_l( 'Over 3,000 km of shoreline on the Gulf of Aden and the Indian Ocean. We research it, protect it and help it build a Blue Economy for every coastal community.', 'أكثر من 3,000 كم من السواحل على خليج عدن والمحيط الهندي. نبحث فيها ونحميها ونساعدها على بناء اقتصاد أزرق لكل مجتمع ساحلي.' ) ); ?></p>
			<div class="nh-cta-row">
				<a class="nh-btn nh-btn--sand" href="#coast"><?php echo esc_html( ni_l( 'Explore the coastline', 'استكشف الساحل' ) ); ?> <i class="ph ph-waves" aria-hidden="true"></i></a>
				<a class="nh-btn nh-btn--glass" href="#ocean"><?php echo esc_html( ni_l( 'Dive into our work', 'تعمّق في عملنا' ) ); ?> <i class="ph ph-arrow-down" aria-hidden="true"></i></a>
			</div>
		</div>
		<ul class="nh-hero__stats" role="list" data-px="0.08">
			<li><strong data-count="3000">3,000</strong><sup>+</sup><span><?php echo esc_html( ni_l( 'km of coastline', 'كم من السواحل' ) ); ?></span></li>
			<li><strong data-count="6">6</strong><span><?php echo esc_html( ni_l( 'coastal research zones', 'مناطق بحث ساحلية' ) ); ?></span></li>
			<li><strong data-count="8">8</strong><span><?php echo esc_html( ni_l( 'core programmes', 'برامج رئيسية' ) ); ?></span></li>
			<li><strong data-count="5">5</strong><span><?php echo esc_html( ni_l( 'MARHUB divisions', 'أقسام مارهب' ) ); ?></span></li>
		</ul>
		<div class="nh-hero__bar">
			<p class="nh-hero__place" aria-live="polite"><i class="ph ph-map-pin" aria-hidden="true"></i><span><?php echo esc_html( $slides[0][1] ); ?></span><small><?php echo esc_html( $slides[0][2] ); ?></small></p>
			<div class="nh-dots" role="tablist" aria-label="<?php echo esc_attr( ni_l( 'Coastline photos', 'صور الساحل' ) ); ?>">
				<?php foreach ( $slides as $i => $sl ) : ?>
					<button type="button" role="tab" class="nh-dot<?php echo 0 === $i ? ' is-on' : ''; ?>" data-i="<?php echo (int) $i; ?>" data-place="<?php echo esc_attr( $sl[1] ); ?>" data-credit="<?php echo esc_attr( $sl[2] ); ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"><span class="nh-dot__n">0<?php echo (int) $i + 1; ?></span><span class="nh-dot__t"><?php echo esc_html( $sl[3] ); ?></span><span class="nh-dot__bar"><i></i></span></button>
				<?php endforeach; ?>
			</div>
		</div>
		<?php echo ni_waves_svg(); // phpcs:ignore ?>
	</section>

	<!-- ===================== SHORELINE / MAP (sand) ===================== -->
	<section class="nh-sand nh-coast" id="coast" data-depth="0" data-zone-name="<?php echo esc_attr( ni_l( 'Shoreline', 'الشاطئ' ) ); ?>">
		<div class="nh-star nh-star--a" data-px="0.35" aria-hidden="true"><svg viewBox="0 0 100 100"><path d="M50 6 L61 38 L95 38 L68 58 L78 92 L50 72 L22 92 L32 58 L5 38 L39 38Z"/></svg></div><div class="nh-star nh-star--b" data-px="0.6" aria-hidden="true"><svg viewBox="0 0 100 100"><path d="M50 6 L61 38 L95 38 L68 58 L78 92 L50 72 L22 92 L32 58 L5 38 L39 38Z"/></svg></div>
		<div class="nh-coast__in">
			<div class="nh-coast__copy nh-rv">
				<span class="nh-eyebrow"><?php echo esc_html( ni_l( 'The Somali coastline', 'الساحل الصومالي' ) ); ?></span>
				<h2 class="nh-h2"><?php echo esc_html( ni_l( 'One coast. Six research zones.', 'ساحل واحد. ست مناطق بحثية.' ) ); ?></h2>
				<p class="nh-p"><?php echo esc_html( ni_l( 'From the Djibouti border along the Gulf of Aden, around the Horn of Africa and down the Indian Ocean to Ras Kamboni, we organise our coastal and marine research in six connected zones.', 'من حدود جيبوتي على خليج عدن، مرورًا بالقرن الأفريقي، ونزولًا على المحيط الهندي حتى راس كامبوني، ننظّم أبحاثنا الساحلية والبحرية في ست مناطق مترابطة.' ) ); ?></p>
				<ol class="nh-zones" role="list">
					<?php foreach ( ni_coast_zones() as $i => $z ) : ?>
						<li>
							<button type="button" class="nh-zone<?php echo 4 === $i ? ' is-active' : ''; ?>" data-zone="<?php echo (int) $i + 1; ?>" aria-expanded="<?php echo 4 === $i ? 'true' : 'false'; ?>">
								<span class="nh-zone__n"><?php echo (int) $i + 1; ?></span>
								<span class="nh-zone__t"><strong><?php echo esc_html( $z[0] ); ?></strong><em><?php echo esc_html( $z[1] ); ?></em></span>
							</button>
							<div class="nh-zone__more"><div>
								<p><span><?php echo esc_html( ni_l( 'Reference settlements', 'المستوطنات المرجعية' ) ); ?></span><?php echo esc_html( $z[2] ); ?></p>
								<p><span><?php echo esc_html( ni_l( 'Administrative regions', 'الأقاليم الإدارية' ) ); ?></span><?php echo esc_html( $z[3] ); ?></p>
							</div></div>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
			<div class="nh-map nh-rv" data-active="5">
				<?php echo file_get_contents( NI_DIR . '/assets/img/coast/map-' . $lang . '.svg' ); // phpcs:ignore ?>
			</div>
		</div>
	</section>

	<!-- ===================== WHO WE ARE (sand) ===================== -->
	<section class="nh-sand nh-about" data-depth="0" data-zone-name="<?php echo esc_attr( ni_l( 'Shoreline', 'الشاطئ' ) ); ?>">
		<div class="nh-about__in">
			<figure class="nh-about__photo nh-rv">
				<div class="nh-about__frame"><div data-px="-0.12"><?php echo ni_coast_tag( 'coast-mogadishu-old-port.webp', ni_l( 'Mogadishu’s old port and fishing boats from above', 'ميناء مقديشو القديم وقوارب الصيد من الأعلى' ) ); // phpcs:ignore ?></div></div>
				<figcaption><i class="ph ph-map-pin" aria-hidden="true"></i> <?php echo esc_html( ni_l( 'Old Port, Mogadishu', 'الميناء القديم، مقديشو' ) ); ?></figcaption>
				<div class="nh-about__float" data-px="0.1"><?php echo ni_coast_tag( 'coast-mogadishu-shoreline-boats.webp', '', false ); // phpcs:ignore ?></div>
			</figure>
			<div class="nh-about__copy nh-rv">
				<span class="nh-eyebrow"><?php echo esc_html( ni_l( 'Who we are', 'من نحن' ) ); ?></span>
				<h2 class="nh-h2"><?php echo esc_html( ni_l( 'An institute that belongs to the sea', 'معهد ينتمي إلى البحر' ) ); ?></h2>
				<p class="nh-p"><?php echo esc_html( ni_l( 'NIKON Institute is an independent research, policy, education and development institution headquartered in Mogadishu. Our whole focus is Somalia’s coastline: its marine resources, coastal communities, maritime history, environment and Blue Economy.', 'معهد نيكون مؤسسة مستقلة للبحث والسياسات والتعليم والتنمية مقرها مقديشو. تركيزنا كله على الساحل الصومالي: موارده البحرية ومجتمعاته الساحلية وتاريخه البحري وبيئته واقتصاده الأزرق.' ) ); ?></p>
				<div class="nh-vm">
					<div class="nh-vm__card"><i class="ph ph-lighthouse" aria-hidden="true"></i><h3><?php echo esc_html( ni_l( 'Vision', 'الرؤية' ) ); ?></h3><p><?php echo esc_html( ni_l( 'A leading institution of excellence in coastal and marine research, Blue Economy development and maritime history for Somalia and East Africa.', 'مؤسسة رائدة ومتميزة في البحوث الساحلية والبحرية وتنمية الاقتصاد الأزرق والتاريخ البحري للصومال وشرق أفريقيا.' ) ); ?></p></div>
					<div class="nh-vm__card"><i class="ph ph-compass" aria-hidden="true"></i><h3><?php echo esc_html( ni_l( 'Mission', 'الرسالة' ) ); ?></h3><p><?php echo esc_html( ni_l( 'Generate evidence, promote sustainable use of coastal and marine resources, preserve maritime heritage and build the partnerships that develop the coast.', 'توليد الأدلة، وتعزيز الاستخدام المستدام للموارد الساحلية والبحرية، وصون التراث البحري، وبناء الشراكات التي تنمّي الساحل.' ) ); ?></p></div>
				</div>
				<a class="nh-link" href="<?php echo esc_url( ni_url( 'whoWeAre' ) ); ?>"><?php echo esc_html( ni_l( 'More about the Institute', 'المزيد عن المعهد' ) ); ?> <span aria-hidden="true"><?php echo esc_html( $arrow ); ?></span></a>
			</div>
		</div>
	</section>

	<div class="nh-sand nh-newswrap" data-depth="0" data-zone-name="<?php echo esc_attr( ni_l( 'Shoreline', 'الشاطئ' ) ); ?>"><?php echo ni_home_news(); // phpcs:ignore ?></div>

	<!-- ===================== THE OCEAN (dive) ===================== -->
	<div class="nh-ocean" id="ocean">
		<svg class="nh-shore" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true"><path class="nh-shore__foam" d="M0 0 H1440 V58 C1320 92 1180 40 1040 66 C900 92 760 46 620 70 C480 94 340 50 200 72 C120 84 50 70 0 62Z"/><path class="nh-shore__sand" d="M0 0 H1440 V40 C1320 74 1180 22 1040 48 C900 74 760 28 620 52 C480 76 340 32 200 54 C120 66 50 52 0 44Z"/></svg>
		<div class="nh-rays" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div>
		<div class="nh-caustics" aria-hidden="true"></div>
		<div class="nh-bubbles" aria-hidden="true"></div>
		<div class="nh-snow" aria-hidden="true"></div>

		<!-- dive intro -->
		<section class="nh-dive" data-depth="5" data-zone-name="<?php echo esc_attr( ni_l( 'Shallows', 'المياه الضحلة' ) ); ?>">
			<div class="nh-dive__in nh-rv">
				<span class="nh-eyebrow nh-eyebrow--light"><?php echo esc_html( ni_l( 'Below the surface', 'تحت السطح' ) ); ?></span>
				<h2 class="nh-h2 nh-h2--light nh-h2--xl"><?php echo esc_html( ni_l( 'The ocean is our field of work', 'المحيط هو ميدان عملنا' ) ); ?></h2>
				<p class="nh-p nh-p--light"><?php echo esc_html( ni_l( 'Fisheries, reefs, ports, mangroves, trade routes and the communities that live from the sea: dive through the six thematic areas that organise our research.', 'المصايد والشعاب والموانئ وأشجار المانغروف وطرق التجارة والمجتمعات التي تعيش من البحر: تعمّق في المجالات الموضوعية الستة التي تنظّم أبحاثنا.' ) ); ?></p>
			</div>
		</section>

		<!-- thematic areas -->
		<section class="nh-themes" data-depth="10" data-zone-name="<?php echo esc_attr( ni_l( 'Reef', 'الشعاب' ) ); ?>">
			<div class="nh-themes__grid">
				<?php foreach ( $themes as $i => $t ) : ?>
					<article class="nh-theme nh-rv" style="--d:<?php echo (int) ( $i % 3 ) * 90; ?>ms">
						<div class="nh-theme__img"><div data-px="-0.08"><?php echo ni_coast_tag( $t[0] ); // phpcs:ignore ?></div></div>
						<div class="nh-theme__body"><span class="nh-theme__icon"><i class="ph <?php echo esc_attr( $t[1] ); ?>" aria-hidden="true"></i></span><span class="nh-theme__n">0<?php echo (int) $i + 1; ?></span><h3><?php echo esc_html( $t[2] ); ?></h3><p><?php echo esc_html( $t[3] ); ?></p></div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>

		<!-- gallery -->
		<section class="nh-gallery" data-depth="20" data-zone-name="<?php echo esc_attr( ni_l( 'Reef', 'الشعاب' ) ); ?>" aria-label="<?php echo esc_attr( ni_l( 'The Somali coastline', 'الساحل الصومالي' ) ); ?>">
			<div class="nh-gallery__track">
				<?php foreach ( array_merge( $gal, $gal ) as $k => $g ) : ?>
					<figure class="nh-gallery__item"<?php echo $k >= count( $gal ) ? ' aria-hidden="true"' : ''; ?>><?php echo ni_coast_tag( $g[0], $g[1] ); // phpcs:ignore ?><?php if ( $g[1] ) : ?><figcaption><i class="ph ph-map-pin" aria-hidden="true"></i> <?php echo esc_html( $g[1] ); ?></figcaption><?php endif; ?></figure>
				<?php endforeach; ?>
			</div>
		</section>

		<!-- MARHUB -->
		<section class="nh-marhub" id="marhub" data-depth="200" data-zone-name="<?php echo esc_attr( ni_l( 'Twilight zone', 'منطقة الشفق' ) ); ?>">
			<div class="nh-marhub__map" data-px="-0.15" aria-hidden="true" style="background-image:url('<?php echo esc_url( ni_coast_img( 'knowledge-global-data-map.webp' ) ); ?>')"></div>
			<div class="nh-marhub__in">
				<div class="nh-marhub__head nh-rv">
					<span class="nh-eyebrow nh-eyebrow--light"><?php echo esc_html( ni_l( 'Flagship research hub', 'مركز البحث الرئيسي' ) ); ?></span>
					<h2 class="nh-h2 nh-h2--light nh-h2--xl">NIKON MARHUB</h2>
					<p class="nh-marhub__sub"><?php echo esc_html( ni_l( 'Marine and Maritime Research Hub', 'مركز نيكون للبحوث البحرية والملاحية' ) ); ?></p>
					<p class="nh-p nh-p--light"><?php echo esc_html( ni_l( 'A Somali-led centre of excellence that brings researchers, universities, government, development partners, businesses and coastal communities together around the sea.', 'مركز تميّز صومالي القيادة يجمع الباحثين والجامعات والحكومة وشركاء التنمية وقطاع الأعمال والمجتمعات الساحلية حول البحر.' ) ); ?></p>
					<a class="nh-btn nh-btn--sand nh-marhub__go" href="<?php echo esc_url( ni_url( 'marhub' ) ); ?>"><?php echo esc_html( ni_l( 'Discover NIKON MARHUB', 'اكتشف مركز نيكون مارهب' ) ); ?> <span aria-hidden="true"><?php echo esc_html( $arrow ); ?></span></a>
				</div>
				<ol class="nh-divs" role="list">
					<?php foreach ( $divs as $i => $d ) : ?>
						<li class="nh-div nh-rv" style="--d:<?php echo (int) $i * 80; ?>ms"><span class="nh-div__n">0<?php echo (int) $i + 1; ?></span><i class="ph <?php echo esc_attr( $d[0] ); ?>" aria-hidden="true"></i><h3><?php echo esc_html( $d[1] ); ?></h3><p><?php echo esc_html( $d[2] ); ?></p></li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>

		<!-- programmes -->
		<section class="nh-progs" data-depth="1000" data-zone-name="<?php echo esc_attr( ni_l( 'Deep sea', 'أعماق البحر' ) ); ?>">
			<div class="nh-progs__in">
				<div class="nh-progs__head nh-rv">
					<span class="nh-eyebrow nh-eyebrow--light"><?php echo esc_html( ni_l( 'What we do', 'ماذا نفعل' ) ); ?></span>
					<h2 class="nh-h2 nh-h2--light"><?php echo esc_html( ni_l( 'Eight core programmes', 'ثمانية برامج رئيسية' ) ); ?></h2>
					<p class="nh-p nh-p--light"><?php echo esc_html( ni_l( 'Each programme turns our ocean research into training, policy, partnerships and investment on the coast.', 'يحوّل كل برنامج أبحاثنا البحرية إلى تدريب وسياسات وشراكات واستثمار على الساحل.' ) ); ?></p>
					<a class="nh-btn nh-btn--sand" href="<?php echo esc_url( ni_url( 'grp_menuPrograms' ) ); ?>"><?php echo esc_html( ni_l( 'Explore the core programmes', 'استكشف البرامج الأساسية' ) ); ?> <span aria-hidden="true"><?php echo esc_html( $arrow ); ?></span></a>
				</div>
				<ol class="nh-progs__list" role="list">
					<?php foreach ( $progs as $i => $p ) : ?>
						<?php $pk = array( 'rnd', 'economic', 'community', 'governance', 'climate', 'heritage', 'peace', 'rei' ); ?>
						<li class="nh-prog nh-rv"><a class="nh-prog__a" href="<?php echo esc_url( ni_url( $pk[ $i ] ) ); ?>"><span class="nh-prog__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><div><h3><?php echo esc_html( $p[0] ); ?></h3><p><?php echo esc_html( $p[1] ); ?></p></div></a></li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>

		<!-- tripartite -->
		<section class="nh-model" data-depth="2000" data-zone-name="<?php echo esc_attr( ni_l( 'Deep sea', 'أعماق البحر' ) ); ?>">
			<div class="nh-model__in">
				<div class="nh-model__copy nh-rv">
					<span class="nh-eyebrow nh-eyebrow--light"><?php echo esc_html( ni_l( 'How we work', 'كيف نعمل' ) ); ?></span>
					<h2 class="nh-h2 nh-h2--light"><?php echo esc_html( ni_l( 'One current, three partners', 'تيار واحد وثلاثة شركاء' ) ); ?></h2>
					<p class="nh-p nh-p--light"><?php echo esc_html( ni_l( 'Our tripartite model connects academia, the development sector and coastal communities as equal partners.', 'يربط نموذجنا الثلاثي الأوساط الأكاديمية وقطاع التنمية والمجتمعات الساحلية شركاءَ متساوين.' ) ); ?></p>
					<a class="nh-link nh-link--light" href="<?php echo esc_url( ni_url( 'approach' ) ); ?>"><?php echo esc_html( ni_l( 'Our work approach', 'نهج عملنا' ) ); ?> <span aria-hidden="true"><?php echo esc_html( $arrow ); ?></span></a>
				</div>
				<ul class="nh-model__pillars" role="list">
					<li class="nh-rv"><i class="ph ph-graduation-cap" aria-hidden="true"></i><h3><?php echo esc_html( ni_l( 'Academia', 'الأوساط الأكاديمية' ) ); ?></h3><p><?php echo esc_html( ni_l( 'Universities and scholars generate reliable ocean knowledge.', 'الجامعات والباحثون يولّدون معرفة بحرية موثوقة.' ) ); ?></p></li>
					<li class="nh-rv" style="--d:120ms"><i class="ph ph-handshake" aria-hidden="true"></i><h3><?php echo esc_html( ni_l( 'Development sector', 'قطاع التنمية' ) ); ?></h3><p><?php echo esc_html( ni_l( 'Government, partners and business turn research into action.', 'الحكومة والشركاء وقطاع الأعمال يحوّلون البحث إلى عمل.' ) ); ?></p></li>
					<li class="nh-rv" style="--d:240ms"><i class="ph ph-users-three" aria-hidden="true"></i><h3><?php echo esc_html( ni_l( 'Coastal communities', 'المجتمعات الساحلية' ) ); ?></h3><p><?php echo esc_html( ni_l( 'Fishers, women and youth bring local knowledge and lead solutions.', 'الصيادون والنساء والشباب يقدّمون المعرفة المحلية ويقودون الحلول.' ) ); ?></p></li>
				</ul>
			</div>
		</section>

		<!-- SDGs -->
		<section class="nh-sdg" data-depth="3000" data-zone-name="<?php echo esc_attr( ni_l( 'Abyss', 'القاع' ) ); ?>">
			<div class="nh-sdg__in">
				<div class="nh-sechead nh-rv">
					<div><span class="nh-eyebrow nh-eyebrow--light"><?php echo esc_html( ni_l( 'Global goals', 'الأهداف العالمية' ) ); ?></span><h2 class="nh-h2 nh-h2--light"><?php echo esc_html( ni_l( 'Our contribution to the SDGs', 'إسهامنا في أهداف التنمية المستدامة' ) ); ?></h2></div>
					<a class="nh-link nh-link--light" href="<?php echo esc_url( ni_url( 'sdg' ) ); ?>"><?php echo esc_html( ni_l( 'Our commitment to the SDGs', 'التزامنا بأهداف التنمية المستدامة' ) ); ?> <span aria-hidden="true"><?php echo esc_html( $arrow ); ?></span></a>
				</div>
				<ul class="nh-sdg__grid" role="list">
					<?php foreach ( $sdgs as $i => $s ) : ?>
						<li class="nh-sdg__tile nh-rv" style="--sdg:<?php echo esc_attr( $s[1] ); ?>;--d:<?php echo (int) ( $i % 4 ) * 70; ?>ms"><span class="nh-sdg__num"><?php echo (int) $s[0]; ?></span><strong><?php echo esc_html( $s[2] ); ?></strong><span class="nh-sdg__txt"><?php echo esc_html( $s[3] ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>

		<!-- seabed CTA -->
		<section class="nh-cta" data-depth="3000" data-zone-name="<?php echo esc_attr( ni_l( 'Seabed', 'قاع البحر' ) ); ?>">
			<div class="nh-cta__in nh-rv">
				<img class="nh-cta__mark" src="<?php echo esc_url( ni_asset( 'img/nikon-mark-white.svg' ) ); ?>" alt="" aria-hidden="true">
				<h2><?php echo esc_html( ni_l( 'Partner with us to unlock the potential of the Somali coastline', 'شاركنا لإطلاق إمكانات الساحل الصومالي' ) ); ?></h2>
				<p><?php echo esc_html( ni_l( 'Universities, development partners, government institutions, investors and coastal communities: let’s build a sustainable Blue Economy together.', 'الجامعات وشركاء التنمية والمؤسسات الحكومية والمستثمرون والمجتمعات الساحلية: لنبنِ معًا اقتصادًا أزرق مستدامًا.' ) ); ?></p>
				<div class="nh-cta-row">
					<a class="nh-btn nh-btn--sand" href="<?php echo esc_url( ni_url( 'strategic' ) ); ?>"><?php echo esc_html( ni_l( 'Become a partner', 'كن شريكًا' ) ); ?> <span aria-hidden="true"><?php echo esc_html( $arrow ); ?></span></a>
					<a class="nh-btn nh-btn--glass" href="<?php echo esc_url( ni_url( 'contact' ) ); ?>"><?php echo esc_html( ni_l( 'Contact us', 'اتصل بنا' ) ); ?></a>
				</div>
			</div>
			<?php echo ni_seabed_svg(); // phpcs:ignore ?>
		</section>
	</div>

	</div>
	<?php
	return ob_get_clean();
}
