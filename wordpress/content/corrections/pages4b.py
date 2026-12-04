# -*- coding: utf-8 -*-
# Part B: Training, Knowledge, Partnerships, Media, Contact  (executed inside pages4.py)

# ============================================================== TRAINING
tr_intro_en = "NIKON Institute is committed to developing qualified professionals, strengthening institutional capacities and empowering communities through high-quality training and professional development programmes. Sustainable coastal and marine development needs technical expertise, effective institutions, innovative leadership and informed communities, so the Institute delivers practical, research-based and competency-oriented training across the technical, academic, economic, environmental and institutional dimensions of coastal development and the Blue Economy."
tr_intro_ar = 'يلتزم معهد نيكون بإعداد مهنيين مؤهلين وتعزيز القدرات المؤسسية وتمكين المجتمعات من خلال برامج تدريب وتطوير مهني عالية الجودة. ولأن التنمية الساحلية والبحرية المستدامة تتطلب خبرة فنية ومؤسسات فعّالة وقيادة مبتكرة ومجتمعات واعية، يقدّم المعهد تدريبًا عمليًا قائمًا على البحث وموجّهًا نحو الكفاءات، يغطي الأبعاد الفنية والأكاديمية والاقتصادية والبيئية والمؤسسية للتنمية الساحلية والاقتصاد الأزرق.'
tr_sub = [('ph-chalkboard-teacher', ('Professional Training', 'التدريب المهني'), ('Courses, technical skills and professional development.', 'دورات ومهارات فنية وتطوير مهني.'), 'proTraining'),
 ('ph-presentation-chart', ('Workshops & Seminars', 'ورش العمل والندوات'), ('Technical learning and knowledge exchange.', 'تعلّم فني وتبادل للمعرفة.'), 'workshops'),
 ('ph-microphone-stage', ('Conferences', 'المؤتمرات'), ('National, regional and international events.', 'فعاليات وطنية وإقليمية ودولية.'), 'conferences'),
 ('ph-calendar-dots', ('Training Calendar', 'تقويم التدريب'), ('Upcoming programmes and registration.', 'البرامج القادمة والتسجيل.'), 'trainCal')]
areas_en = ['Marine and coastal research methodologies', 'Blue Economy and maritime development', 'Fisheries management and aquaculture', 'Coastal resource management', 'Climate change adaptation and environmental protection', 'Maritime governance and policy development', 'Coastal entrepreneurship and business development', 'Research methods, data collection and analysis', 'Maritime heritage documentation and preservation', 'Community-based development and participatory research', 'GIS, coastal mapping and geospatial data management', 'Youth skills and employment in coastal industries']
areas_ar = ['منهجيات البحث البحري والساحلي', 'الاقتصاد الأزرق والتنمية البحرية', 'إدارة المصايد والاستزراع المائي', 'إدارة الموارد الساحلية', 'التكيّف مع تغيّر المناخ وحماية البيئة', 'الحوكمة البحرية وتطوير السياسات', 'ريادة الأعمال الساحلية وتطوير الأعمال', 'مناهج البحث وجمع البيانات وتحليلها', 'توثيق التراث البحري وصونه', 'التنمية المجتمعية والبحث التشاركي', 'نظم المعلومات الجغرافية ورسم خرائط السواحل وإدارة البيانات المكانية', 'مهارات الشباب وتوظيفهم في الصناعات الساحلية']
delivery = (('Delivery: face-to-face, online and hybrid learning · Mogadishu, Somalia', 'طرق التنفيذ: حضوري وعبر الإنترنت ومدمج · مقديشو، الصومال'))
page('grp_menuTraining', None, 'training', 4, False, ('Training', 'التدريب'), ('Training', 'التدريب'), 'coast-mogadishu-lido-beach',
  wrap(lead(tr_intro_en) + sec(head('NIKON Academy', 'Ways to learn with us'), linkcards([(a, b[0], c[0], d) for a, b, c, d in tr_sub], 'en', 4))
       + sec(head('Training areas', 'Twelve areas of expertise'), chips(areas_en))
       + cta('Develop your skills. Strengthen your future.', "Join NIKON Institute's professional training and capacity development programmes and become part of the transformation of Somalia's coastal and maritime sectors.", 'Register for training', 'trainCal')),
  wrap(lead(tr_intro_ar) + sec(head('أكاديمية نيكون', 'طرق التعلّم معنا'), linkcards([(a, b[1], c[1], d) for a, b, c, d in tr_sub], 'ar', 4))
       + sec(head('مجالات التدريب', 'اثنا عشر مجالًا من الخبرة'), chips(areas_ar))
       + cta('طوّر مهاراتك. عزّز مستقبلك.', 'انضم إلى برامج التدريب المهني وتنمية القدرات في معهد نيكون، وكن جزءًا من تحوّل القطاعين الساحلي والبحري في الصومال.', 'سجّل في التدريب', 'trainCal')))

def course_rows(l):
    li = 0 if l == 'en' else 1
    rows = []
    for m, th, acts, part in CAL:
        for no, t, d in acts:
            if no == '22':
                continue
            rows.append([f'<b class="np-no">{no}</b>', esc(t[li]), esc(m[li]), f'{d} ' + ('days' if l == 'en' else 'أيام')])
    return rows
page('proTraining', 'grp_menuTraining', 'professional-training', 1, True, ('Professional Training', 'التدريب المهني'), ('Professional Training', 'التدريب المهني'), 'coast-mogadishu-shoreline-boats',
  wrap(lead('Courses, technical skills and professional development for researchers, public officials, practitioners, entrepreneurs and young professionals working on Somalia’s coast and ocean.')
       + facts([('Training division', 'NIKON Academy for Marine, Maritime and Professional Development'), ('Delivery', 'Face-to-face, online and hybrid learning'), ('Location', 'Mogadishu, Somalia'), ('Quality', 'Curricula, qualified trainers, participant assessment and post-training evaluation')])
       + sec(head('2027 courses', 'Professional training programmes'), table(['No.', 'Programme', 'Month', 'Duration'], course_rows('en')))
       + cta('Ready to take part?', 'Choose a programme from the 2027 calendar and register online.', 'Training calendar & registration', 'trainCal')),
  wrap(lead('دورات ومهارات فنية وتطوير مهني للباحثين والموظفين العموميين والممارسين ورواد الأعمال والمهنيين الشباب العاملين في ساحل الصومال ومحيطه.')
       + facts([('قسم التدريب', 'أكاديمية نيكون للتطوير البحري والملاحي والمهني'), ('طرق التنفيذ', 'حضوري وعبر الإنترنت ومدمج'), ('المكان', 'مقديشو، الصومال'), ('الجودة', 'مناهج ومدرّبون مؤهلون وتقييم للمشاركين وتقييم بعد التدريب')])
       + sec(head('دورات 2027', 'برامج التدريب المهني'), table(['الرقم', 'البرنامج', 'الشهر', 'المدة'], course_rows('ar')))
       + cta('هل أنت مستعد للمشاركة؟', 'اختر برنامجًا من تقويم 2027 وسجّل عبر الإنترنت.', 'تقويم التدريب والتسجيل', 'trainCal')))

q_en = [[f'<b>{esc(a[0])}</b>', esc(b[0]), esc(c[0])] for a, b, c in QUARTERLY]
q_ar = [[f'<b>{esc(a[1])}</b>', esc(b[1]), esc(c[1])] for a, b, c in QUARTERLY]
page('workshops', 'grp_menuTraining', 'workshops-seminars', 2, True, ('Workshops & Seminars', 'ورش العمل والندوات'), ('Workshops & Seminars', 'ورش العمل والندوات'), 'coast-mogadishu-old-port',
  wrap(lead('Technical learning and knowledge exchange: short, practical sessions that bring researchers, institutions, practitioners and coastal communities into the same room.')
       + sec(head('Quarterly institutional workshops', 'Four forums across 2027', 'In addition to the monthly training programmes, NIKON Institute will organize four quarterly workshops to promote institutional learning, professional networking and strategic dialogue.'), table(['Quarter', 'Proposed workshop', 'Main focus'], q_en))
       + cards([('ph-check-circle', 'Validation workshops', 'Sharing research findings with stakeholders before publication.'), ('ph-chats-circle', 'Technical seminars', 'Focused sessions on fisheries, GIS, climate and maritime policy.'), ('ph-users-three', 'Community dialogues', 'Bringing coastal communities into research and planning.')], cols=3)
       + cta('Host a workshop with us', 'Institutions and partners can co-organize workshops and seminars on coastal and maritime topics.', 'Contact us', 'contact')),
  wrap(lead('تعلّم فني وتبادل للمعرفة: جلسات قصيرة وعملية تجمع الباحثين والمؤسسات والممارسين والمجتمعات الساحلية في مكان واحد.')
       + sec(head('ورش مؤسسية فصلية', 'أربعة منتديات خلال 2027', 'إلى جانب برامج التدريب الشهرية، ينظّم معهد نيكون أربع ورش عمل فصلية لتعزيز التعلّم المؤسسي والتواصل المهني والحوار الاستراتيجي.'), table(['الربع', 'الورشة المقترحة', 'المحور الرئيسي'], q_ar))
       + cards([('ph-check-circle', 'ورش المصادقة', 'مشاركة نتائج البحث مع أصحاب المصلحة قبل النشر.'), ('ph-chats-circle', 'ندوات فنية', 'جلسات مركّزة حول المصايد ونظم المعلومات الجغرافية والمناخ والسياسات البحرية.'), ('ph-users-three', 'حوارات مجتمعية', 'إشراك المجتمعات الساحلية في البحث والتخطيط.')], cols=3)
       + cta('استضف ورشة معنا', 'يمكن للمؤسسات والشركاء المشاركة في تنظيم ورش وندوات حول القضايا الساحلية والبحرية.', 'اتصل بنا', 'contact')))

page('capacity', 'grp_menuTraining', 'conferences', 3, True, ('Conferences', 'المؤتمرات'), ('Conferences', 'المؤتمرات'), 'hero-slide-sunset',
  wrap(lead('National, regional and international events that connect Somali researchers, policymakers, maritime professionals and development partners around the future of the coast.')
       + sec(head('Flagship event · November 2027', 'Somalia Blue Economy and Coastal Development Conference', 'A two-day national conference bringing together historians, academics, researchers, policymakers, maritime professionals, universities and development partners.'),
             facts([('Month', 'November 2027'), ('Duration', '2 days'), ('Location', 'Mogadishu, Somalia'), ('Participants', 'Researchers, policymakers, maritime professionals, universities and development partners')]))
       + callout('ph-calendar-star', 'Remarkable international days', 'We also mark World Oceans Day, the African Day of Seas and Oceans, World Maritime Day and more.', 'See the calendar of days', 'events')
       + cta('Speak, partner or attend', 'Tell us how you would like to take part in our conferences.', 'Contact us', 'contact')),
  wrap(lead('فعاليات وطنية وإقليمية ودولية تربط الباحثين وصانعي السياسات والمهنيين البحريين وشركاء التنمية حول مستقبل الساحل الصومالي.')
       + sec(head('الفعالية الرئيسية · نوفمبر 2027', 'مؤتمر الاقتصاد الأزرق والتنمية الساحلية في الصومال', 'مؤتمر وطني لمدة يومين يجمع المؤرخين والأكاديميين والباحثين وصانعي السياسات والمهنيين البحريين والجامعات وشركاء التنمية.'),
             facts([('الشهر', 'نوفمبر 2027'), ('المدة', 'يومان'), ('المكان', 'مقديشو، الصومال'), ('المشاركون', 'الباحثون وصانعو السياسات والمهنيون البحريون والجامعات وشركاء التنمية')]))
       + callout('ph-calendar-star', 'الأيام الدولية البارزة', 'نحيي أيضًا اليوم العالمي للمحيطات واليوم الأفريقي للبحار والمحيطات واليوم البحري العالمي وغيرها.', 'اطّلع على تقويم الأيام', 'events')
       + cta('تحدّث أو شارك أو احضر', 'أخبرنا كيف ترغب في المشاركة في مؤتمراتنا.', 'اتصل بنا', 'contact')), newkey='conferences')

def calpage(l):
    E = l == 'en'
    o = lead('Annual Training Calendar 2027 · Building professional skills, strengthening institutions and advancing sustainable coastal and marine development.' if E else 'تقويم التدريب السنوي 2027 · بناء المهارات المهنية وتقوية المؤسسات والنهوض بالتنمية الساحلية والبحرية المستدامة.')
    o += facts([('Institution', 'NIKON Institute'), ('Training division', 'NIKON Academy for Marine, Maritime and Professional Development'), ('Implementation period', 'January–December 2027'), ('Primary location', 'Mogadishu, Somalia'), ('Delivery methods', 'Face-to-face, online and hybrid learning')] if E else
               [('المؤسسة', 'معهد نيكون'), ('قسم التدريب', 'أكاديمية نيكون للتطوير البحري والملاحي والمهني'), ('فترة التنفيذ', 'يناير–ديسمبر 2027'), ('المكان الرئيسي', 'مقديشو، الصومال'), ('طرق التنفيذ', 'حضوري وعبر الإنترنت ومدمج')])
    o += sec(head('Month by month' if E else 'شهرًا بشهر', 'Annual Training Calendar 2027' if E else 'تقويم التدريب السنوي 2027'), months(l))
    o += sec(head('Quarterly institutional workshops' if E else 'ورش مؤسسية فصلية', 'Four forums for learning and dialogue' if E else 'أربعة منتديات للتعلّم والحوار'), table(['Quarter', 'Proposed workshop', 'Main focus'] if E else ['الربع', 'الورشة المقترحة', 'المحور الرئيسي'], q_en if E else q_ar))
    o += sec(head('Expected annual results' if E else 'النتائج السنوية المتوقعة', 'Our planning targets for 2027' if E else 'أهدافنا التخطيطية لعام 2027'), kpis(l))
    o += band('Through NIKON Academy, the Institute aims to develop a new generation of skilled professionals, researchers, entrepreneurs and institutional leaders capable of advancing Somalia’s coastal and maritime development.' if E else 'تسعى أكاديمية نيكون إلى إعداد جيل جديد من المهنيين والباحثين ورواد الأعمال والقيادات المؤسسية القادرين على النهوض بالتنمية الساحلية والبحرية في الصومال.', 'coast-mogadishu-lido-aerial.webp')
    o += '<div class="np-sec np-sec--form">' + head('Develop your skills. Strengthen your future.' if E else 'طوّر مهاراتك. عزّز مستقبلك.', 'Register for training' if E else 'سجّل في التدريب', 'Questions? Write to info@nikoninstitute.org' if E else 'للاستفسار: info@nikoninstitute.org') + '</div>'
    return wrap(o) + sc('[ni_form type="training"]')
page('fellowships', 'grp_menuTraining', 'training-calendar', 4, True, ('Training Calendar', 'تقويم التدريب'), ('Training Calendar 2027', 'تقويم التدريب 2027'), 'coast-mogadishu-lido-aerial', calpage('en'), calpage('ar'), newkey='trainCal')
page('elearning', None, None, 0, False, ('E-learning', 'التعلّم الإلكتروني'), ('E-learning', 'التعلّم الإلكتروني'), None, None, None, status='draft')

# ============================================================== KNOWLEDGE
kn_intro_en = 'NIKON Institute is committed to producing, documenting and disseminating high-quality research and knowledge products that contribute to evidence-based policymaking, institutional development and sustainable development in Somalia and the wider East African and Western Indian Ocean region.'
kn_intro_ar = 'يلتزم معهد نيكون بإنتاج منتجات بحثية ومعرفية عالية الجودة وتوثيقها ونشرها، بما يسهم في صنع السياسات القائم على الأدلة والتطوير المؤسسي والتنمية المستدامة في الصومال ومنطقة شرق أفريقيا وغرب المحيط الهندي الأوسع.'
kn_sub = [('ph-file-text', ('Research Reports', 'التقارير البحثية'), ('Scientific findings, field assessments and analytical studies.', 'نتائج علمية وتقييمات ميدانية ودراسات تحليلية.'), 'resReports'),
 ('ph-scales', ('Policy Briefs', 'موجزات السياسات'), ('Short, practical recommendations for decision-makers.', 'توصيات قصيرة وعملية لصنّاع القرار.'), 'briefs'),
 ('ph-note-pencil', ('Working Papers', 'أوراق العمل'), ('Research in progress, shared early for discussion.', 'أبحاث قيد الإنجاز تُشارك مبكرًا للنقاش.'), 'papers'),
 ('ph-books', ('Books', 'الكتب'), ('Long-form studies to read or download.', 'دراسات مطوّلة للقراءة أو التنزيل.'), 'books'),
 ('ph-cloud-arrow-down', ('Digital Library', 'المكتبة الرقمية'), ('Our publications and research resources in one place.', 'منشوراتنا ومواردنا البحثية في مكان واحد.'), 'publications'),
 ('ph-map-trifold', ('Historical Archives', 'الأرشيف التاريخي'), ('Maps, maritime records and coastal heritage.', 'خرائط وسجلات بحرية وتراث ساحلي.'), 'archives')]
page('grp_menuKnow', None, 'knowledge', 5, False, ('Knowledge', 'المعرفة'), ('Knowledge', 'المعرفة'), 'knowledge-global-data-map',
  wrap(msplit([kn_intro_en, 'Through research reports, policy briefs, working papers, books, academic publications and digital research resources, the Institute promotes knowledge generation, professional dialogue and informed decision-making.'], 'kn_research', 'Research and writing at NIKON Institute')
       + sec(head('Knowledge products', 'Explore our knowledge'), linkcards([(a, b[0], c[0], d) for a, b, c, d in kn_sub], 'en', 3))
       + band('All publications follow sound methodologies, editorial standards, technical review and scientific integrity, and clearly identify authors, methods, affiliations, sources and dates.', 'coast-mogadishu-old-port.webp')),
  wrap(msplit([kn_intro_ar, 'ومن خلال التقارير البحثية وموجزات السياسات وأوراق العمل والكتب والمنشورات الأكاديمية والموارد البحثية الرقمية، يعزّز المعهد توليد المعرفة والحوار المهني وصنع القرار المستنير.'], 'kn_research', 'البحث والكتابة في معهد نيكون')
       + sec(head('المنتجات المعرفية', 'استكشف معارفنا'), linkcards([(a, b[1], c[1], d) for a, b, c, d in kn_sub], 'ar', 3))
       + band('تتبع جميع منشوراتنا منهجيات سليمة ومعايير تحرير ومراجعة فنية ونزاهة علمية، وتحدّد بوضوح المؤلفين والمناهج والانتماءات والمصادر والتواريخ.', 'coast-mogadishu-old-port.webp')))

rep_en = ['Somali coastal and marine research', 'Marine resource assessments', 'Blue Economy opportunities', 'Fisheries and aquaculture', 'Coastal climate and environmental studies', 'Maritime governance and institutional assessments', 'Coastal socioeconomic research']
rep_ar = ['البحوث الساحلية والبحرية الصومالية', 'تقييم الموارد البحرية', 'فرص الاقتصاد الأزرق', 'المصايد والاستزراع المائي', 'الدراسات المناخية والبيئية الساحلية', 'تقييمات الحوكمة البحرية والمؤسسات', 'البحوث الاجتماعية والاقتصادية الساحلية']
soon_en = 'Our first titles are in preparation. New publications will appear here as they are released.'
soon_ar = 'إصداراتنا الأولى قيد الإعداد، وستظهر المنشورات الجديدة هنا فور صدورها.'
page('resReports', 'grp_menuKnow', 'research-reports', 1, True, ('Research Reports', 'التقارير البحثية'), ('Research Reports', 'التقارير البحثية'), 'coast-central-headland',
  wrap(msplit(['NIKON Institute publishes comprehensive research reports presenting scientific findings, field assessments, analytical studies and development research.'], 'kn_research', 'Research reports in preparation', extra=bullets([]) if False else '')
       + sec(head('Publication areas', 'What our reports cover'), chips(rep_en))
       + callout('ph-hourglass-medium', 'Coming soon', soon_en, 'Browse the digital library', 'publications')),
  wrap(msplit(['ينشر معهد نيكون تقارير بحثية شاملة تعرض النتائج العلمية والتقييمات الميدانية والدراسات التحليلية وبحوث التنمية.'], 'kn_research', 'تقارير بحثية قيد الإعداد')
       + sec(head('مجالات النشر', 'ما تغطيه تقاريرنا'), chips(rep_ar))
       + callout('ph-hourglass-medium', 'قريبًا', soon_ar, 'تصفّح المكتبة الرقمية', 'publications')))

br_en = ['Blue Economy and fisheries policy', 'Maritime governance and regulation', 'Coastal climate adaptation and environmental protection', 'Coastal community livelihoods', 'Maritime heritage and cultural policy', 'Regional and Indian Ocean cooperation']
br_ar = ['سياسات الاقتصاد الأزرق والمصايد', 'الحوكمة البحرية والتنظيم', 'التكيّف المناخي الساحلي وحماية البيئة', 'سبل عيش المجتمعات الساحلية', 'سياسات التراث البحري والثقافة', 'التعاون الإقليمي وفي المحيط الهندي']
page('briefs', 'grp_menuKnow', 'policy-briefs', 2, True, ('Policy Briefs', 'موجزات السياسات'), ('Policy Briefs', 'موجزات السياسات'), 'coast-bari-murcanyo',
  wrap(lead('Short, practical recommendations that translate our coastal and marine research into options for policymakers, ministries and institutions.')
       + sec(head('Focus areas', 'Where our briefs inform decisions'), chips(br_en))
       + callout('ph-hourglass-medium', 'Coming soon', soon_en, 'See research reports', 'resReports')),
  wrap(lead('توصيات قصيرة وعملية تحوّل بحوثنا الساحلية والبحرية إلى خيارات لصانعي السياسات والوزارات والمؤسسات.')
       + sec(head('محاور التركيز', 'حيث تُثري موجزاتنا القرارات'), chips(br_ar))
       + callout('ph-hourglass-medium', 'قريبًا', soon_ar, 'اطّلع على التقارير البحثية', 'resReports')))

page('studies', 'grp_menuKnow', 'working-papers', 3, True, ('Working Papers', 'أوراق العمل'), ('Working Papers', 'أوراق العمل'), 'coast-rocky-shore-watchtower',
  wrap(lead('Working papers share research in progress from NIKON Institute and NIKON MARHUB researchers, so that findings, methods and data can be discussed and improved before final publication.')
       + cards([('ph-flask', 'Early findings', 'Preliminary results from field studies, assessments and desk research.'), ('ph-chats-circle', 'Open to discussion', 'Shared with peers and partners for comment and review.'), ('ph-seal-check', 'Peer reviewed later', 'Revised papers move on to reports, briefs or journal articles.')], cols=3)
       + callout('ph-hourglass-medium', 'Coming soon', soon_en, 'Discover MARHUB', 'marhub')),
  wrap(lead('تعرض أوراق العمل أبحاثًا قيد الإنجاز لباحثي معهد نيكون ومركز مارهب، لتُناقَش النتائج والمناهج والبيانات وتُحسَّن قبل النشر النهائي.')
       + cards([('ph-flask', 'نتائج أولية', 'نتائج مبدئية من الدراسات الميدانية والتقييمات والبحوث المكتبية.'), ('ph-chats-circle', 'مفتوحة للنقاش', 'تُشارك مع الأقران والشركاء للتعليق والمراجعة.'), ('ph-seal-check', 'مراجعة لاحقة', 'تتحوّل الأوراق المنقّحة إلى تقارير أو موجزات أو مقالات علمية.')], cols=3)
       + callout('ph-hourglass-medium', 'قريبًا', soon_ar, 'اكتشف مارهب', 'marhub')), newkey='papers')

page('books', 'grp_menuKnow', 'books', 4, True, ('Books', 'الكتب'), ('Books', 'الكتب'), 'coast-mogadishu-old-port',
  wrap(lead('Books and long-form studies from NIKON Institute. Preview any title here in your browser, or download the full PDF.')) + sc('[ni_books]'),
  wrap(lead('كتب ودراسات مطوّلة من معهد نيكون. تصفّح أي عنوان هنا في متصفحك أو نزّل الملف الكامل.')) + sc('[ni_books]'))

lib_en = ['NIKON Institute research publications', 'Academic papers and journals', 'Policy and institutional documents', 'Marine and coastal research resources', 'Training and educational materials', 'Relevant open-access reference materials']
lib_ar = ['منشورات معهد نيكون البحثية', 'الأوراق والمجلات الأكاديمية', 'الوثائق السياساتية والمؤسسية', 'موارد البحث البحري والساحلي', 'المواد التدريبية والتعليمية', 'المراجع المفتوحة ذات الصلة']
page('publications', 'grp_menuKnow', 'digital-library', 5, True, ('Digital Library', 'المكتبة الرقمية'), ('Digital Library', 'المكتبة الرقمية'), 'knowledge-global-data-map',
  wrap(msplit(['The Digital Research Library provides a central digital platform for accessing and preserving research outputs, academic resources, policy documents and other knowledge materials.'], 'kn_library', 'The NIKON digital library', extra='<h3 class="np-h3">Library resources</h3>' + bullets(lib_en))
       + '<div class="np-sec">' + head('From the library', 'NIKON Institute research publications') + '</div>') + sc('[ni_articles]'),
  wrap(msplit(['توفّر المكتبة البحثية الرقمية منصة رقمية مركزية للوصول إلى المخرجات البحثية والموارد الأكاديمية والوثائق السياساتية ومواد المعرفة الأخرى وحفظها.'], 'kn_library', 'مكتبة نيكون الرقمية', extra='<h3 class="np-h3">موارد المكتبة</h3>' + bullets(lib_ar))
       + '<div class="np-sec">' + head('من المكتبة', 'منشورات معهد نيكون البحثية') + '</div>') + sc('[ni_articles]'))

arc_en = ['Historical maps of the Somali coastline', 'Historical maritime and navigation records', 'Colonial-era and historical archives', 'Historical coastal settlements and ports', 'Maritime trade routes and Indian Ocean connections', 'Archaeological and cultural heritage documentation', 'Historical photographs and cartographic materials']
arc_ar = ['الخرائط التاريخية للساحل الصومالي', 'السجلات البحرية والملاحية التاريخية', 'أرشيف الحقبة الاستعمارية والأرشيف التاريخي', 'المستوطنات والموانئ الساحلية التاريخية', 'طرق التجارة البحرية وصلات المحيط الهندي', 'توثيق التراث الأثري والثقافي', 'الصور التاريخية والمواد الخرائطية']
page('sharing', 'grp_menuKnow', 'historical-archives', 6, True, ('Historical Archives', 'الأرشيف التاريخي'), ('Historical Archives', 'الأرشيف التاريخي'), 'kn_archives',
  wrap(msplit(["This section documents and preserves historical records, maps, maritime archives and other materials relevant to Somalia's coastline and Indian Ocean heritage."], 'kn_archives', 'Historical map of the East African coast and the Indian Ocean', extra='<h3 class="np-h3">Archive categories</h3>' + bullets(arc_en))
       + callout('ph-info', 'Access and rights', 'Historical materials will be digitized and made accessible subject to ownership, copyright, provenance and access restrictions.', 'Maritime history programme', 'heritage')) + sc('[ni_heritage]'),
  wrap(msplit(['يوثّق هذا القسم السجلات التاريخية والخرائط والأرشيف البحري وغيرها من المواد المتعلقة بساحل الصومال وتراث المحيط الهندي ويحفظها.'], 'kn_archives', 'خريطة تاريخية لساحل شرق أفريقيا والمحيط الهندي', extra='<h3 class="np-h3">فئات الأرشيف</h3>' + bullets(arc_ar))
       + callout('ph-info', 'الوصول والحقوق', 'ستُرقمن المواد التاريخية وتُتاح وفق قيود الملكية وحقوق النشر والمصدر والوصول.', 'برنامج التاريخ البحري', 'heritage')) + sc('[ni_heritage]'), newkey='archives')

# ============================================================== PARTNERSHIPS / MEDIA / CONTACT (old-site wording replaced)
pt_sub = [('ph-handshake', ('Strategic partnerships', 'الشراكات الاستراتيجية'), ('MoUs, joint research and long-term cooperation.', 'مذكرات تفاهم وبحث مشترك وتعاون طويل الأمد.'), 'strategic'),
 ('ph-graduation-cap', ('Institutional collaboration', 'التعاون المؤسسي'), ('Universities and research institutions working with MARHUB.', 'جامعات ومؤسسات بحثية تعمل مع مارهب.'), 'institutional'),
 ('ph-globe', ('Development partners', 'شركاء التنمية'), ('Our sector stakeholders in the Blue Economy.', 'أصحاب المصلحة في قطاع الاقتصاد الأزرق.'), 'devPartners'),
 ('ph-user-plus', ('Join us', 'انضم إلينا'), ('Researchers, trainers, interns and volunteers.', 'باحثون ومدرّبون ومتدرّبون ومتطوعون.'), 'joinUs')]
page('grp_menuPartner', None, 'partnerships', 6, False, ('Partnerships', 'الشراكات'), ('Partnerships', 'الشراكات'), 'blue-economy-port-sunset',
  wrap(lead('NIKON Institute works with national, regional and international institutions, from ministries and universities to development partners, businesses and fishing communities, to strengthen research and sustainable development on the Somali coast.') + linkcards([(a, b[0], c[0], d) for a, b, c, d in pt_sub], 'en', 4)),
  wrap(lead('يعمل معهد نيكون مع مؤسسات وطنية وإقليمية ودولية، من الوزارات والجامعات إلى شركاء التنمية وقطاع الأعمال ومجتمعات الصيد، لتعزيز البحث والتنمية المستدامة على الساحل الصومالي.') + linkcards([(a, b[1], c[1], d) for a, b, c, d in pt_sub], 'ar', 4)))
page('institutional', 'grp_menuPartner', 'institutional-collaboration', 2, True, ('Institutional collaboration', 'التعاون المؤسسي'), ('Institutional collaboration', 'التعاون المؤسسي'), 'coast-central-port-peninsula',
  wrap(lead('We collaborate with Somali and international universities, marine science and oceanographic research institutions, and historical and archaeological research centres to strengthen research, teaching and data on the Somali coast.')
       + cards([('ph-flask', 'Joint research', 'Field studies, assessments and co-authored publications with MARHUB.'), ('ph-student', 'Academic exchange', 'Fellowships, internships and visiting researchers.'), ('ph-database', 'Data and GIS', 'Shared coastal datasets, mapping and research infrastructure.')], cols=3)
       + '<div class="np-sec">' + head('Get in touch', 'Propose an institutional collaboration') + '</div>') + sc('[ni_form type="institutional"]'),
  wrap(lead('نتعاون مع الجامعات الصومالية والدولية ومؤسسات علوم البحار وبحوث المحيطات ومراكز البحث التاريخي والأثري لتعزيز البحث والتعليم والبيانات حول الساحل الصومالي.')
       + cards([('ph-flask', 'بحث مشترك', 'دراسات ميدانية وتقييمات ومنشورات مشتركة مع مارهب.'), ('ph-student', 'تبادل أكاديمي', 'زمالات وتدريب عملي وباحثون زائرون.'), ('ph-database', 'البيانات ونظم المعلومات الجغرافية', 'بيانات ساحلية مشتركة ورسم خرائط وبنية بحثية.')], cols=3)
       + '<div class="np-sec">' + head('تواصل معنا', 'اقترح تعاونًا مؤسسيًا') + '</div>') + sc('[ni_form type="institutional"]'))
page('joinUs', 'grp_menuPartner', 'join-us', 4, True, ('Join us', 'انضم إلينا'), ('Join us', 'انضم إلينا'), 'coast-mogadishu-lido-beach',
  wrap(lead('Researchers, trainers, interns, volunteers and partner organizations: help us build knowledge for Somalia’s coast, ocean and Blue Economy.')
       + cards([('ph-flask', 'Researchers', 'Marine science, Blue Economy, governance, climate and maritime history.'), ('ph-chalkboard-teacher', 'Trainers', 'Deliver NIKON Academy courses in your field of expertise.'), ('ph-student', 'Interns & fellows', 'Gain research experience with NIKON Institute and MARHUB.'), ('ph-hand-heart', 'Volunteers', 'Support coastal clean-ups, events and community programmes.')], cols=4)) + sc('[ni_form type="joinUs"]'),
  wrap(lead('باحثون ومدرّبون ومتدرّبون ومتطوعون ومنظمات شريكة: ساعدونا في بناء المعرفة من أجل ساحل الصومال ومحيطه واقتصاده الأزرق.')
       + cards([('ph-flask', 'الباحثون', 'العلوم البحرية والاقتصاد الأزرق والحوكمة والمناخ والتاريخ البحري.'), ('ph-chalkboard-teacher', 'المدرّبون', 'قدّم دورات أكاديمية نيكون في مجال خبرتك.'), ('ph-student', 'المتدرّبون والزملاء', 'اكتسب خبرة بحثية مع معهد نيكون ومارهب.'), ('ph-hand-heart', 'المتطوعون', 'ادعم حملات تنظيف الشواطئ والفعاليات والبرامج المجتمعية.')], cols=4)) + sc('[ni_form type="joinUs"]'))

md_sub = [('ph-newspaper', ('News', 'الأخبار'), ('Updates from the Institute and the coast.', 'مستجدات المعهد والساحل.'), 'newsItems'),
 ('ph-calendar-dots', ('Events', 'الفعاليات'), ('Event reports and remarkable international days.', 'تقارير الفعاليات والأيام الدولية البارزة.'), 'events'),
 ('ph-star', ('Success stories', 'قصص النجاح'), ('People and communities along the coast.', 'أشخاص ومجتمعات على امتداد الساحل.'), 'stories'),
 ('ph-images', ('Media & gallery', 'الإعلام ومعرض الصور'), ('Photographs of the Somali coastline.', 'صور الساحل الصومالي.'), 'media')]
page('grp_menuNews', None, 'media-center', 7, False, ('Media Center', 'المركز الإعلامي'), ('Media Center', 'المركز الإعلامي'), 'hero-slide-sunset',
  wrap(lead('News, events, stories and images from NIKON Institute and Somalia’s coast.') + linkcards([(a, b[0], c[0], d) for a, b, c, d in md_sub], 'en', 4)),
  wrap(lead('أخبار وفعاليات وقصص وصور من معهد نيكون ومن ساحل الصومال.') + linkcards([(a, b[1], c[1], d) for a, b, c, d in md_sub], 'ar', 4)))
page('newsItems', 'grp_menuNews', 'news', 1, True, ('News', 'الأخبار'), ('News', 'الأخبار'), 'coast-mogadishu-old-port',
  wrap(lead('News and updates from NIKON Institute on research, training and partnerships along Somalia’s coast.')) + sc('[ni_news]'),
  wrap(lead('أخبار ومستجدات معهد نيكون في البحث والتدريب والشراكات على امتداد ساحل الصومال.')) + sc('[ni_news]'))
page('stories', 'grp_menuNews', 'success-stories', 3, True, ('Success stories', 'قصص النجاح'), ('Success stories', 'قصص النجاح'), 'coast-mogadishu-shoreline-boats',
  wrap(lead('Stories of the fishers, researchers, young professionals and coastal communities taking part in our programmes.')
       + callout('ph-hourglass-medium', 'Coming soon', 'The first stories from our 2027 programmes will be published here.', 'See the training calendar', 'trainCal')),
  wrap(lead('قصص الصيادين والباحثين والمهنيين الشباب والمجتمعات الساحلية المشاركين في برامجنا.')
       + callout('ph-hourglass-medium', 'قريبًا', 'ستُنشر هنا أولى القصص من برامجنا لعام 2027.', 'اطّلع على تقويم التدريب', 'trainCal')))
gal = [('coast-mogadishu-lido-aerial.webp', ('Lido beach, Mogadishu', 'شاطئ ليدو، مقديشو')), ('hero-slide-spit.webp', ('Mangrove sand spit', 'لسان رملي ومانغروف')), ('coast-mogadishu-old-port.webp', ('Old port, Mogadishu', 'الميناء القديم، مقديشو')),
       ('coast-bari-murcanyo.webp', ('Murcanyo, Bari', 'مرجانيو، باري')), ('coast-northeast-mountain-beach.webp', ('Northeastern coast', 'الساحل الشمالي الشرقي')), ('coast-central-headland.webp', ('Central coast headland', 'رأس على الساحل الأوسط')),
       ('coast-mogadishu-shoreline-boats.webp', ('Fishing boats, Mogadishu', 'قوارب الصيد، مقديشو')), ('hero-slide-sunset.webp', ('Sunset over the Indian Ocean', 'الغروب فوق المحيط الهندي')), ('coast-rocky-shore-watchtower.webp', ('Rocky shore and watchtower', 'شاطئ صخري وبرج مراقبة')),
       ('blue-economy-port-sunset.webp', ('Port at sunset', 'ميناء عند الغروب')), ('coast-central-port-peninsula.webp', ('Port peninsula, central coast', 'شبه جزيرة الميناء، الساحل الأوسط')), ('coast-mogadishu-lido-beach.webp', ('Lido beach', 'شاطئ ليدو'))]
def gallery(l):
    li = 0 if l == 'en' else 1
    return '<div class="np-gallery">' + ''.join(f'<a class="np-gallery__item" href="{{{{asset:img/coast/{f}}}}}" data-ni-lightbox><img src="{{{{asset:img/coast/{f.replace(".webp", "-1280.webp")}}}}}" alt="{esc(c[li])}" loading="lazy"><span>{esc(c[li])}</span></a>' for f, c in gal) + '</div>'
page('media', 'grp_menuNews', 'media-gallery', 4, True, ('Media & gallery', 'الإعلام ومعرض الصور'), ('Media & gallery', 'الإعلام ومعرض الصور'), 'hero-slide-spit',
  wrap(lead('Photographs of the Somali coastline, from Zeila to Ras Kamboni.') + gallery('en')),
  wrap(lead('صور الساحل الصومالي، من زيلع إلى رأس كامبوني.') + gallery('ar')))

# per-page featured images only (content kept)
for k, img in [('whoWeAre', 'coast-mogadishu-old-port'), ('vision', 'coast-bari-murcanyo'), ('values', 'coast-mogadishu-shoreline-boats'), ('approach', 'coast-central-port-peninsula'),
               ('thematic', 'coast-central-headland'), ('sdg', 'coast-northeast-mountain-beach'), ('strategic', 'coast-mogadishu-lido-aerial'), ('devPartners', 'coast-mogadishu-shoreline-boats'), ('events', 'coast-mogadishu-lido-beach')]:
    PAGES.append(dict(key=k, img=k and img, imgonly=True))

MENU = [('home', []), ('grp_menuAbout', ['whoWeAre', 'vision', 'values', 'approach', 'thematic', 'sdg', 'govern']),
        ('grp_menuPrograms', [p['key'] for p in PROGRAMMES]), ('marhub', []),
        ('grp_menuTraining', ['proTraining', 'workshops', 'conferences', 'trainCal']),
        ('grp_menuKnow', ['resReports', 'briefs', 'papers', 'books', 'publications', 'archives']),
        ('grp_menuPartner', ['strategic', 'institutional', 'devPartners', 'joinUs']),
        ('grp_menuNews', ['newsItems', 'events', 'stories', 'media']), ('contact', [])]
MEDIA = {'kn_research': 'image1.jpeg', 'kn_library': 'image2.jpeg', 'kn_archives': 'image3.jpeg'}
IMGS = sorted({p['img'] for p in PAGES if p.get('img') and not p['img'].startswith('kn_')})
json.dump({'pages': PAGES, 'menu': MENU, 'media': MEDIA, 'imgs': IMGS}, open('/tmp/pages4.json', 'w'), ensure_ascii=False)
print(len(PAGES), 'entries;', len(json.dumps(PAGES, ensure_ascii=False)) // 1024, 'KB;', IMGS)
