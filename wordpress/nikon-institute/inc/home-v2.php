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
	return '<img src="' . esc_url( ni_coast_img( $file ) ) . '" alt="' . esc_attr( $alt ) . '"' . ( $d[0] ? ' width="' . (int) $d[0] . '" height="' . (int) $d[1] . '"' : '' ) . ( $lazy ? ' loading="lazy" decoding="async"' : '' ) . '>';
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

function ni_home_v2() {
	$ar    = ni_is_rtl();
	$arrow = $ar ? '←' : '→';
	$lang  = $ar ? 'ar' : 'en';
	ob_start();
	?>
	<div class="nh">

	<!-- ===================== HERO ===================== -->
	<section class="nh-hero" data-screen-label="Hero">
		<div class="nh-hero__art" aria-hidden="true"><img src="<?php echo esc_url( ni_coast_img( $ar ? 'hero-coast-rtl.webp' : 'hero-coast.webp' ) ); ?>" alt="" fetchpriority="high"></div>
		<div class="nh-hero__in">
			<div class="nh-hero__copy">
				<span class="nh-dash" aria-hidden="true"></span>
				<p class="nh-hero__kicker"><?php echo esc_html( ni_l( 'NIKON Institute · Mogadishu, Somalia', 'معهد نيكون · مقديشو، الصومال' ) ); ?></p>
				<h1 class="nh-hero__title"><?php echo esc_html( ni_l( 'Unlocking the Potential of the Somali Coastline', 'إطلاق إمكانات الساحل الصومالي' ) ); ?></h1>
				<p class="nh-hero__lead"><?php echo esc_html( ni_l( 'Researching Somalia’s coastline. Advancing the Blue Economy. Sustaining coastal communities.', 'نبحث في الساحل الصومالي، ونعزّز الاقتصاد الأزرق، وندعم استدامة المجتمعات الساحلية.' ) ); ?></p>
				<div class="nh-hero__cta">
					<a class="nh-btn nh-btn--solid" href="#coast"><?php echo esc_html( ni_l( 'Discover the coast', 'اكتشف الساحل' ) ); ?> <i class="ph ph-map-trifold" aria-hidden="true"></i></a>
					<a class="nh-btn nh-btn--ghost" href="#marhub"><?php echo esc_html( ni_l( 'NIKON MARHUB', 'مركز نيكون مارهب' ) ); ?> <span aria-hidden="true"><?php echo esc_html( $arrow ); ?></span></a>
				</div>
			</div>
			<ul class="nh-hero__stats" role="list">
				<li><strong>3,000<sup>+</sup></strong><span><?php echo esc_html( ni_l( 'km of coastline', 'كم من السواحل' ) ); ?></span></li>
				<li><strong>6</strong><span><?php echo esc_html( ni_l( 'coastal research zones', 'مناطق بحث ساحلية' ) ); ?></span></li>
				<li><strong>8</strong><span><?php echo esc_html( ni_l( 'core programmes', 'برامج رئيسية' ) ); ?></span></li>
				<li><strong>5</strong><span><?php echo esc_html( ni_l( 'MARHUB research divisions', 'أقسام بحثية في مارهب' ) ); ?></span></li>
			</ul>
		</div>
	</section>

	<!-- ===================== COAST MAP ===================== -->
	<section class="nh-coast" id="coast" data-screen-label="Somali coast">
		<div class="nh-coast__in">
			<div class="nh-coast__copy">
				<span class="nh-dash" aria-hidden="true"></span>
				<h2 class="nh-h2"><?php echo esc_html( ni_l( 'Discover the Somali Coast', 'اكتشف الساحل الصومالي' ) ); ?></h2>
				<p class="nh-p"><?php echo esc_html( ni_l( 'Somalia has one of Africa’s longest mainland coastlines, running from the Djibouti border along the Gulf of Aden, around the Horn and down the Indian Ocean to Ras Kamboni. We organise our research along it in six connected zones.', 'يمتلك الصومال أحد أطول السواحل في البر الأفريقي، يمتد من حدود جيبوتي على خليج عدن، مرورًا بالقرن الأفريقي، ونزولًا على المحيط الهندي حتى راس كامبوني. ننظّم أبحاثنا على امتداده في ست مناطق مترابطة.' ) ); ?></p>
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
			<div class="nh-map" data-active="5">
				<?php echo file_get_contents( NI_DIR . '/assets/img/coast/map-' . $lang . '.svg' ); // phpcs:ignore ?>
			</div>
		</div>
	</section>

	<!-- ===================== WHO WE ARE ===================== -->
	<section class="nh-about" data-screen-label="Who we are">
		<div class="nh-about__in">
			<figure class="nh-about__photo">
				<?php echo ni_coast_tag( 'coast-mogadishu-old-port.webp', ni_l( 'Mogadishu’s old port and fishing boats from above', 'ميناء مقديشو القديم وقوارب الصيد من الأعلى' ) ); // phpcs:ignore ?>
				<figcaption><?php echo esc_html( ni_l( 'Mogadishu Old Port', 'ميناء مقديشو القديم' ) ); ?></figcaption>
			</figure>
			<div class="nh-about__copy">
				<span class="nh-eyebrow"><?php echo esc_html( ni_l( 'Who we are', 'من نحن' ) ); ?></span>
				<h2 class="nh-h2"><?php echo esc_html( ni_l( 'An independent institute for Somalia’s coast and Blue Economy', 'معهد مستقل للساحل الصومالي والاقتصاد الأزرق' ) ); ?></h2>
				<p class="nh-p"><?php echo esc_html( ni_l( 'NIKON Institute is an independent, non-governmental research, policy, education, training and development institution headquartered in Mogadishu. We specialise in Somalia’s coastline, marine resources, coastal development, maritime history, environmental sustainability and the Blue Economy.', 'معهد نيكون مؤسسة مستقلة غير حكومية للبحث والسياسات والتعليم والتدريب والتنمية، مقرها مقديشو. نتخصّص في الساحل الصومالي والموارد البحرية والتنمية الساحلية والتاريخ البحري والاستدامة البيئية والاقتصاد الأزرق.' ) ); ?></p>
				<p class="nh-p"><?php echo esc_html( ni_l( 'We connect scientific research, historical documentation, indigenous knowledge, policy analysis and professional education to support informed decisions on Somalia’s coastal and marine resources.', 'نربط البحث العلمي والتوثيق التاريخي والمعارف المحلية وتحليل السياسات والتعليم المهني لدعم القرارات المستنيرة بشأن الموارد الساحلية والبحرية في الصومال.' ) ); ?></p>
				<div class="nh-vm">
					<div class="nh-vm__card"><i class="ph ph-binoculars" aria-hidden="true"></i><h3><?php echo esc_html( ni_l( 'Our vision', 'رؤيتنا' ) ); ?></h3><p><?php echo esc_html( ni_l( 'A leading institution of excellence in coastal and marine research, Blue Economy development, maritime history and innovation for Somalia and East Africa.', 'مؤسسة رائدة ومتميزة في البحوث الساحلية والبحرية وتنمية الاقتصاد الأزرق والتاريخ البحري والابتكار للصومال وشرق أفريقيا.' ) ); ?></p></div>
					<div class="nh-vm__card"><i class="ph ph-compass" aria-hidden="true"></i><h3><?php echo esc_html( ni_l( 'Our mission', 'رسالتنا' ) ); ?></h3><p><?php echo esc_html( ni_l( 'To generate evidence, promote sustainable use of coastal and marine resources, preserve maritime heritage, build capacity and forge partnerships for inclusive coastal development.', 'توليد الأدلة، وتعزيز الاستخدام المستدام للموارد الساحلية والبحرية، وصون التراث البحري، وبناء القدرات، وإقامة الشراكات من أجل تنمية ساحلية شاملة.' ) ); ?></p></div>
				</div>
				<a class="nh-link" href="<?php echo esc_url( ni_url( 'whoWeAre' ) ); ?>"><?php echo esc_html( ni_l( 'More about the Institute', 'المزيد عن المعهد' ) ); ?> <span aria-hidden="true"><?php echo esc_html( $arrow ); ?></span></a>
			</div>
		</div>
	</section>

	<!-- ===================== MARHUB ===================== -->
	<section class="nh-marhub" id="marhub" data-screen-label="MARHUB">
		<div class="nh-marhub__bg" aria-hidden="true" style="background-image:url('<?php echo esc_url( ni_coast_img( 'knowledge-global-data-map.webp' ) ); ?>')"></div>
		<div class="nh-marhub__in">
			<div class="nh-marhub__head">
				<span class="nh-eyebrow nh-eyebrow--light"><?php echo esc_html( ni_l( 'Flagship research hub', 'مركز البحث الرئيسي' ) ); ?></span>
				<h2 class="nh-h2 nh-h2--light">NIKON MARHUB<small><?php echo esc_html( ni_l( 'Marine and Maritime Research Hub', 'مركز نيكون للبحوث البحرية والملاحية' ) ); ?></small></h2>
				<p class="nh-p nh-p--light"><?php echo esc_html( ni_l( 'MARHUB brings together researchers, universities, government institutions, development partners, businesses and coastal communities to build a Somali-led centre of excellence in marine and maritime research.', 'يجمع مارهب الباحثين والجامعات والمؤسسات الحكومية وشركاء التنمية وقطاع الأعمال والمجتمعات الساحلية لبناء مركز تميّز صومالي القيادة في البحوث البحرية والملاحية.' ) ); ?></p>
			</div>
			<ol class="nh-divs" role="list">
				<?php
				$divs = array(
					array( 'ph-fish', ni_l( 'Marine Science and Natural Resources', 'العلوم البحرية والموارد الطبيعية' ), ni_l( 'Marine ecosystems, oceanography, fisheries, biodiversity and coastal habitats.', 'النظم البيئية البحرية وعلوم المحيطات ومصايد الأسماك والتنوع البيولوجي والموائل الساحلية.' ) ),
					array( 'ph-boat', ni_l( 'Blue Economy and Maritime Development', 'الاقتصاد الأزرق والتنمية البحرية' ), ni_l( 'Fisheries, aquaculture, ports, shipping and maritime trade.', 'مصايد الأسماك والاستزراع المائي والموانئ والشحن والتجارة البحرية.' ) ),
					array( 'ph-scales', ni_l( 'Maritime Governance and Institutions', 'الحوكمة البحرية والمؤسسات' ), ni_l( 'Coastal governance, policy frameworks, fisheries management and regulation.', 'الحوكمة الساحلية وأطر السياسات وإدارة المصايد والتنظيم.' ) ),
					array( 'ph-waves', ni_l( 'Climate Change and Coastal Resilience', 'تغيّر المناخ والقدرة الساحلية على الصمود' ), ni_l( 'Coastal erosion, marine pollution, conservation and adaptation.', 'تآكل السواحل والتلوث البحري والحفظ والتكيّف.' ) ),
					array( 'ph-scroll', ni_l( 'Maritime History and Cultural Heritage', 'التاريخ البحري والتراث الثقافي' ), ni_l( 'Historical ports, trade routes, archaeology and traditional knowledge.', 'الموانئ التاريخية وطرق التجارة والآثار والمعارف التقليدية.' ) ),
				);
				foreach ( $divs as $i => $d ) :
					?>
					<li class="nh-div"><span class="nh-div__n">0<?php echo (int) $i + 1; ?></span><i class="ph <?php echo esc_attr( $d[0] ); ?>" aria-hidden="true"></i><h3><?php echo esc_html( $d[1] ); ?></h3><p><?php echo esc_html( $d[2] ); ?></p></li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<!-- ===================== THEMATIC AREAS ===================== -->
	<section class="nh-themes" data-screen-label="Thematic areas">
		<div class="nh-themes__in">
			<div class="nh-sechead">
				<div><span class="nh-dash" aria-hidden="true"></span><h2 class="nh-h2"><?php echo esc_html( ni_l( 'Six thematic areas', 'ستة مجالات موضوعية' ) ); ?></h2></div>
				<p class="nh-p"><?php echo esc_html( ni_l( 'Interconnected areas that organise our research, policy and development work along the coast.', 'مجالات مترابطة تنظّم أعمالنا البحثية والسياساتية والتنموية على امتداد الساحل.' ) ); ?></p>
			</div>
			<div class="nh-themes__grid">
				<?php
				$themes = array(
					array( 'blue-economy-port-sunset.webp', 'ph-anchor', ni_l( 'Coastal and Blue Economy Development', 'التنمية الساحلية والاقتصاد الأزرق' ), ni_l( 'Fisheries, aquaculture, ports, maritime transport, coastal tourism and marine industries.', 'المصايد والاستزراع المائي والموانئ والنقل البحري والسياحة الساحلية والصناعات البحرية.' ) ),
					array( 'east-africa-regional-skyline.webp', 'ph-chart-line-up', ni_l( 'Economic Development and Investment', 'التنمية الاقتصادية والاستثمار' ), ni_l( 'Coastal investment, maritime trade, infrastructure, jobs and livelihoods.', 'الاستثمار الساحلي والتجارة البحرية والبنية التحتية وفرص العمل وسبل العيش.' ) ),
					array( 'coast-central-port-peninsula.webp', 'ph-bank', ni_l( 'Governance and Institutional Development', 'الحوكمة والتطوير المؤسسي' ), ni_l( 'Maritime policy, fisheries administration, resource management and accountability.', 'السياسات البحرية وإدارة المصايد وإدارة الموارد والمساءلة.' ) ),
					array( 'blue-economy-aquaculture.webp', 'ph-plant', ni_l( 'Climate and Environmental Sustainability', 'المناخ والاستدامة البيئية' ), ni_l( 'Shoreline change, mangroves and coral reefs, marine pollution and adaptation.', 'تغيّر خط الساحل وأشجار المانغروف والشعاب المرجانية والتلوث البحري والتكيّف.' ) ),
					array( 'coast-mogadishu-shoreline-boats.webp', 'ph-scroll', ni_l( 'History and Cultural Heritage', 'التاريخ والتراث الثقافي' ), ni_l( 'Ancient ports, coastal cities, navigation and Indian Ocean trade connections.', 'الموانئ القديمة والمدن الساحلية والملاحة وروابط التجارة في المحيط الهندي.' ) ),
					array( 'coast-mogadishu-lido-beach.webp', 'ph-users-three', ni_l( 'Community Development and Peacebuilding', 'تنمية المجتمع وبناء السلام' ), ni_l( 'Coastal livelihoods, youth and women’s empowerment, inclusion and conflict prevention.', 'سبل العيش الساحلية وتمكين الشباب والنساء والإدماج ومنع النزاعات.' ) ),
				);
				foreach ( $themes as $i => $t ) :
					?>
					<article class="nh-theme">
						<div class="nh-theme__img"><?php echo ni_coast_tag( $t[0] ); // phpcs:ignore ?></div>
						<div class="nh-theme__body"><span class="nh-theme__icon"><i class="ph <?php echo esc_attr( $t[1] ); ?>" aria-hidden="true"></i></span><span class="nh-theme__n">5.<?php echo (int) $i + 1; ?></span><h3><?php echo esc_html( $t[2] ); ?></h3><p><?php echo esc_html( $t[3] ); ?></p></div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- ===================== COAST GALLERY ===================== -->
	<section class="nh-gallery" data-screen-label="Coastline gallery" aria-label="<?php echo esc_attr( ni_l( 'The Somali coastline', 'الساحل الصومالي' ) ); ?>">
		<div class="nh-gallery__track">
			<?php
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
			foreach ( array_merge( $gal, $gal ) as $k => $g ) :
				?>
				<figure class="nh-gallery__item"<?php echo $k >= count( $gal ) ? ' aria-hidden="true"' : ''; ?>><?php echo ni_coast_tag( $g[0], $g[1] ); // phpcs:ignore ?><?php if ( $g[1] ) : ?><figcaption><i class="ph ph-map-pin" aria-hidden="true"></i> <?php echo esc_html( $g[1] ); ?></figcaption><?php endif; ?></figure>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- ===================== PROGRAMMES ===================== -->
	<section class="nh-progs" data-screen-label="Core programmes">
		<div class="nh-progs__in">
			<div class="nh-progs__head">
				<span class="nh-dash" aria-hidden="true"></span>
				<h2 class="nh-h2"><?php echo esc_html( ni_l( 'Eight core programmes', 'ثمانية برامج رئيسية' ) ); ?></h2>
				<p class="nh-p"><?php echo esc_html( ni_l( 'Our strategic objectives become annual work plans, research projects, training and partnerships through eight programmes.', 'تتحوّل أهدافنا الاستراتيجية إلى خطط عمل سنوية ومشاريع بحثية وتدريب وشراكات عبر ثمانية برامج.' ) ); ?></p>
				<a class="nh-btn nh-btn--solid" href="<?php echo esc_url( ni_url( 'grp_menuPrograms' ) ); ?>"><?php echo esc_html( ni_l( 'Explore our programs', 'استكشف برامجنا' ) ); ?> <span aria-hidden="true"><?php echo esc_html( $arrow ); ?></span></a>
			</div>
			<ol class="nh-progs__list" role="list">
				<?php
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
				foreach ( $progs as $i => $p ) :
					?>
					<li class="nh-prog"><span class="nh-prog__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><div><h3><?php echo esc_html( $p[0] ); ?></h3><p><?php echo esc_html( $p[1] ); ?></p></div></li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<!-- ===================== TRIPARTITE MODEL ===================== -->
	<section class="nh-model" data-screen-label="Tripartite model">
		<div class="nh-model__in">
			<div class="nh-model__copy">
				<span class="nh-eyebrow"><?php echo esc_html( ni_l( 'How we work', 'كيف نعمل' ) ); ?></span>
				<h2 class="nh-h2"><?php echo esc_html( ni_l( 'Bridging research, policy and practice', 'نربط البحث بالسياسات والممارسة' ) ); ?></h2>
				<p class="nh-p"><?php echo esc_html( ni_l( 'Our tripartite model connects academia, the development sector and local communities as equal partners in lasting coastal development.', 'يربط نموذجنا الثلاثي الأوساط الأكاديمية وقطاع التنمية والمجتمعات المحلية شركاءَ متساوين في تنمية ساحلية دائمة.' ) ); ?></p>
				<a class="nh-link" href="<?php echo esc_url( ni_url( 'approach' ) ); ?>"><?php echo esc_html( ni_l( 'Our work approach', 'نهج عملنا' ) ); ?> <span aria-hidden="true"><?php echo esc_html( $arrow ); ?></span></a>
			</div>
			<ul class="nh-model__pillars" role="list">
				<li><i class="ph ph-graduation-cap" aria-hidden="true"></i><h3><?php echo esc_html( ni_l( 'Academia', 'الأوساط الأكاديمية' ) ); ?></h3><p><?php echo esc_html( ni_l( 'Universities, scholars and technical experts generate reliable knowledge and innovation.', 'الجامعات والباحثون والخبراء التقنيون يولّدون معرفة موثوقة وابتكارًا.' ) ); ?></p></li>
				<li><i class="ph ph-handshake" aria-hidden="true"></i><h3><?php echo esc_html( ni_l( 'Development sector', 'قطاع التنمية' ) ); ?></h3><p><?php echo esc_html( ni_l( 'Government, NGOs, partners and the private sector turn research into policy and programmes.', 'الحكومة والمنظمات والشركاء والقطاع الخاص يحوّلون البحث إلى سياسات وبرامج.' ) ); ?></p></li>
				<li><i class="ph ph-users-three" aria-hidden="true"></i><h3><?php echo esc_html( ni_l( 'Local communities', 'المجتمعات المحلية' ) ); ?></h3><p><?php echo esc_html( ni_l( 'Coastal communities contribute local knowledge and lead solutions that meet their needs.', 'تسهم المجتمعات الساحلية بمعارفها المحلية وتقود حلولًا تلبي احتياجاتها.' ) ); ?></p></li>
			</ul>
		</div>
	</section>

	<!-- ===================== SDGs ===================== -->
	<section class="nh-sdg" data-screen-label="SDGs">
		<div class="nh-sdg__in">
			<div class="nh-sechead">
				<div><span class="nh-dash" aria-hidden="true"></span><h2 class="nh-h2"><?php echo esc_html( ni_l( 'Our contribution to the SDGs', 'إسهامنا في أهداف التنمية المستدامة' ) ); ?></h2></div>
				<a class="nh-link" href="<?php echo esc_url( ni_url( 'sdg' ) ); ?>"><?php echo esc_html( ni_l( 'Our commitment to the SDGs', 'التزامنا بأهداف التنمية المستدامة' ) ); ?> <span aria-hidden="true"><?php echo esc_html( $arrow ); ?></span></a>
			</div>
			<ul class="nh-sdg__grid" role="list">
				<?php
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
				foreach ( $sdgs as $s ) :
					?>
					<li class="nh-sdg__tile" style="--sdg:<?php echo esc_attr( $s[1] ); ?>"><span class="nh-sdg__num"><?php echo (int) $s[0]; ?></span><strong><?php echo esc_html( $s[2] ); ?></strong><span class="nh-sdg__txt"><?php echo esc_html( $s[3] ); ?></span></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<?php echo ni_home_news(); // phpcs:ignore ?>

	<!-- ===================== CTA ===================== -->
	<section class="nh-cta" data-screen-label="Partner">
		<div class="nh-cta__bg" aria-hidden="true" style="background-image:url('<?php echo esc_url( ni_coast_img( 'blue-economy-port-sunset.webp' ) ); ?>')"></div>
		<div class="nh-cta__in">
			<img class="nh-cta__mark" src="<?php echo esc_url( ni_asset( 'img/nikon-mark-white.svg' ) ); ?>" alt="" aria-hidden="true">
			<h2><?php echo esc_html( ni_l( 'Partner with us to unlock the potential of the Somali coastline', 'شاركنا لإطلاق إمكانات الساحل الصومالي' ) ); ?></h2>
			<p><?php echo esc_html( ni_l( 'Universities, development partners, government institutions, investors and coastal communities: let’s build a sustainable, inclusive and knowledge-driven coastal economy together.', 'الجامعات وشركاء التنمية والمؤسسات الحكومية والمستثمرون والمجتمعات الساحلية: لنبنِ معًا اقتصادًا ساحليًا مستدامًا وشاملًا قائمًا على المعرفة.' ) ); ?></p>
			<div class="nh-hero__cta">
				<a class="nh-btn nh-btn--light" href="<?php echo esc_url( ni_url( 'strategic' ) ); ?>"><?php echo esc_html( ni_l( 'Become a partner', 'كن شريكًا' ) ); ?> <span aria-hidden="true"><?php echo esc_html( $arrow ); ?></span></a>
				<a class="nh-btn nh-btn--outline-light" href="<?php echo esc_url( ni_url( 'contact' ) ); ?>"><?php echo esc_html( ni_l( 'Contact us', 'اتصل بنا' ) ); ?></a>
			</div>
		</div>
	</section>

	</div>
	<?php
	return ob_get_clean();
}
