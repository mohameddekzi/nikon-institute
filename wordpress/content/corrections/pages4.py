# -*- coding: utf-8 -*-
"""Website corrections (Dec 2026). Builds /tmp/pages4.json:
{ pages: [ {key, newkey?, parent, slug, order, tab, status, title{en,ar}, h1{en,ar}, img, content{en,ar} | None } ], menu: [...] }
Placeholders resolved on the server: {{asset:..}} {{link:key}} {{media:name}}"""
import json, html, sys
sys.path.insert(0, '/home/claude/upd')
from data4 import PROGRAMMES, CAL, QUARTERLY, KPIS

src = open('/home/claude/wp-build/about_v3.py').read().split('P = {}')[0]
exec(src)  # esc, wrap, head, lead, split, cards, facts, band, cta, sec

def chips(items):
    return '<ul class="np-chips">' + ''.join(f'<li><span>{i+1:02d}</span>{esc(x)}</li>' for i, x in enumerate(items)) + '</ul>'

def linkcards(items, l, cols=3):
    more = 'Explore' if l == 'en' else 'استكشف'
    arrow = '→' if l == 'en' else '←'
    o = f'<div class="np-cards np-cards--links" style="--cols:{cols}">'
    for icon, t, d, key in items:
        o += f'<a class="np-card np-card--link" href="{{{{link:{key}}}}}"><span class="np-card__icon"><i class="ph {icon}" aria-hidden="true"></i></span><h3>{esc(t)}</h3><p>{esc(d)}</p><span class="np-card__more">{more} <b>{arrow}</b></span></a>'
    return o + '</div>'

def mfig(name, cap, cls=''):
    return f'<figure class="np-figure np-figure--doc {cls}"><img src="{{{{media:{name}}}}}" alt="{esc(cap)}" loading="lazy"><figcaption>{esc(cap)}</figcaption></figure>'

def msplit(paras, name, cap, rev=False, extra=''):
    ps = ''.join(f'<p class="np-p">{esc(p)}</p>' for p in paras)
    return f'<div class="np-split{" np-split--rev" if rev else ""}"><div>{ps}{extra}</div><figure class="np-photo"><img src="{{{{media:{name}}}}}" alt="{esc(cap)}" loading="lazy"><figcaption>{esc(cap)}</figcaption></figure></div>'

def bullets(items):
    return '<ul class="np-bullets">' + ''.join(f'<li>{esc(x)}</li>' for x in items) + '</ul>'

def table(head, rows, link_col=None):
    o = '<div class="np-tablewrap"><table class="np-table np-table--plain"><thead><tr>' + ''.join(f'<th>{esc(h)}</th>' for h in head) + '</tr></thead><tbody>'
    for r in rows:
        o += '<tr>' + ''.join(f'<td>{c}</td>' for c in r) + '</tr>'
    return o + '</tbody></table></div>'

def callout(icon, title, text, btn, key):
    return f'<div class="np-callout"><span class="np-callout__icon"><i class="ph {icon}" aria-hidden="true"></i></span><div><strong>{esc(title)}</strong><p>{esc(text)}</p></div><a class="np-btn" href="{{{{link:{key}}}}}">{esc(btn)}</a></div>'

def pnav(prev, nxt, l):
    lab = ('Previous programme', 'Next programme') if l == 'en' else ('البرنامج السابق', 'البرنامج التالي')
    o = '<nav class="np-pnav">'
    if prev: o += f'<a class="np-pnav__prev" href="{{{{link:{prev[0]}}}}}"><small>{lab[0]}</small><strong>{esc(prev[1])}</strong></a>'
    else: o += '<span></span>'
    if nxt: o += f'<a class="np-pnav__next" href="{{{{link:{nxt[0]}}}}}"><small>{lab[1]}</small><strong>{esc(nxt[1])}</strong></a>'
    return o + '</nav>'

def months(l):
    li = 0 if l == 'en' else 1
    days = 'Days' if l == 'en' else 'أيام'
    tp = 'Target participants' if l == 'en' else 'الفئات المستهدفة'
    o = '<ol class="np-months">'
    for m, th, acts, part in CAL:
        o += f'<li class="np-month"><div class="np-month__head"><span class="np-month__m">{esc(m[li])}</span><span class="np-month__y">2027</span></div><h3>{esc(th[li])}</h3><ul class="np-month__acts">'
        for no, t, d in acts:
            o += f'<li><span class="np-month__no">{no}</span><span class="np-month__t">{esc(t[li])}</span><span class="np-month__d">{d} {days}</span></li>'
        o += f'</ul><p class="np-month__tp"><b>{tp}:</b> {esc(part[li])}</p></li>'
    return o + '</ol>'

def kpis(l):
    li = 0 if l == 'en' else 1
    o = '<dl class="np-kpis">'
    for lab, v in KPIS:
        val = v if isinstance(v, str) else v[li]
        o += f'<div><dd>{esc(val)}</dd><dt>{esc(lab[li])}</dt></div>'
    return o + '</dl>'

def sc(code): return f'\n\n<!-- wp:shortcode -->\n{code}\n<!-- /wp:shortcode -->'

PAGES = []
def page(key, parent, slug, order, tab, title, h1, img, en, ar, newkey=None, status='publish'):
    PAGES.append(dict(key=key, newkey=newkey, parent=parent, slug=slug, order=order, tab=tab, status=status,
                      title=dict(en=title[0], ar=title[1]), h1=dict(en=h1[0], ar=h1[1]), img=img,
                      content=None if en is None else dict(en=en, ar=ar)))

# ============================================================== CORE PROGRAMMES
intro_en = "NIKON Institute translates its institutional vision, strategic objectives and thematic priorities into eight interconnected Core Programmes designed to advance research, promote sustainable coastal development, strengthen institutions and unlock the economic and social potential of Somalia's coastline."
intro_ar = 'يحوّل معهد نيكون رؤيته المؤسسية وأهدافه الاستراتيجية وأولوياته الموضوعية إلى ثمانية برامج أساسية مترابطة، صُمّمت لتعزيز البحث ودعم التنمية الساحلية المستدامة وتقوية المؤسسات وإطلاق الإمكانات الاقتصادية والاجتماعية للساحل الصومالي.'
rows_en, rows_ar = [], []
for i, p in enumerate(PROGRAMMES):
    rows_en.append([f'<b class="np-no">{i+1:02d}</b>', f'<a href="{{{{link:{p["key"]}}}}}">{esc(p["en"]["t"])}</a>', esc(p['en']['f'])])
    rows_ar.append([f'<b class="np-no">{i+1:02d}</b>', f'<a href="{{{{link:{p["key"]}}}}}">{esc(p["ar"]["t"])}</a>', esc(p['ar']['f'])])
lc_en = [(p['icon'], p['en']['t'], p['en']['d'], p['key']) for p in PROGRAMMES]
lc_ar = [(p['icon'], p['ar']['t'], p['ar']['d'], p['key']) for p in PROGRAMMES]
page('grp_menuPrograms', None, 'programs', 2, False, ('Core Programmes', 'البرامج الأساسية'), ('Core Programmes', 'البرامج الأساسية'), 'coast-mogadishu-lido-aerial',
  wrap(lead(intro_en)
       + sec(head('Eight interconnected programmes', 'Explore the core programmes'), linkcards(lc_en, 'en', 4))
       + sec(head('At a glance', 'Consolidated programmes and strategic focus'), table(['No.', 'Core programme', 'Strategic focus'], rows_en))
       + callout('ph-compass', 'Research backbone: NIKON MARHUB', 'Five specialized MARHUB research divisions supply the evidence behind our programmes.', 'Discover MARHUB', 'marhub')),
  wrap(lead(intro_ar)
       + sec(head('ثمانية برامج مترابطة', 'استكشف البرامج الأساسية'), linkcards(lc_ar, 'ar', 4))
       + sec(head('نظرة سريعة', 'البرامج الأساسية ومحاورها الاستراتيجية'), table(['الرقم', 'البرنامج الأساسي', 'المحور الاستراتيجي'], rows_ar))
       + callout('ph-compass', 'العمود الفقري البحثي: مركز نيكون مارهب', 'تقدّم الأقسام البحثية الخمسة في مارهب الأدلة التي تقوم عليها برامجنا.', 'اكتشف مارهب', 'marhub')))

for i, p in enumerate(PROGRAMMES):
    prev = PROGRAMMES[i-1] if i > 0 else None
    nxt = PROGRAMMES[i+1] if i < len(PROGRAMMES) - 1 else None
    out = {}
    for l in ('en', 'ar'):
        d = p[l]
        lab_focus = 'Strategic focus' if l == 'en' else 'المحور الاستراتيجي'
        lab_prog = (f'Core programme {i+1:02d} of 08' if l == 'en' else f'البرنامج الأساسي {i+1:02d} من 08')
        meta = f'<div class="np-pmeta"><span class="np-pmeta__n">{lab_prog}</span><span class="np-pmeta__f"><i class="ph {p["icon"]}" aria-hidden="true"></i>{lab_focus}: <b>{esc(d["f"])}</b></span></div>'
        body = meta + lead(d['d'])
        body += sec(head('Main areas of intervention' if l == 'en' else 'مجالات التدخل الرئيسية', 'What this programme covers' if l == 'en' else 'ما يغطيه هذا البرنامج'), chips(d['a']))
        if d['m']:
            body += callout('ph-compass', ('Delivered with NIKON MARHUB' if l == 'en' else 'يُنفَّذ مع مركز نيكون مارهب'),
                            (f'Research for this programme is led by the MARHUB division of {d["m"]}.' if l == 'en' else f'يقود البحث في هذا البرنامج قسمُ مارهب المختص بـ{d["m"]}.'),
                            ('Discover MARHUB' if l == 'en' else 'اكتشف مارهب'), 'marhub')
        elif p['key'] == 'rei':
            body += callout('ph-calendar-dots', ('NIKON Academy · Training Calendar 2027' if l == 'en' else 'أكاديمية نيكون · تقويم التدريب 2027'),
                            ('Twenty-four professional training programmes, four quarterly forums and a national conference across 2027.' if l == 'en' else 'أربعة وعشرون برنامجًا تدريبيًا مهنيًا وأربعة منتديات فصلية ومؤتمر وطني خلال عام 2027.'),
                            ('See the calendar' if l == 'en' else 'اطّلع على التقويم'), 'trainCal')
        body += pnav((prev['key'], prev[l]['t']) if prev else None, (nxt['key'], nxt[l]['t']) if nxt else None, l)
        body += cta(('Work with us on this programme' if l == 'en' else 'اعمل معنا في هذا البرنامج'),
                    ('Universities, government institutions, development partners and businesses can join through research, funding or technical cooperation.' if l == 'en' else 'يمكن للجامعات والمؤسسات الحكومية وشركاء التنمية وقطاع الأعمال المشاركة عبر البحث أو التمويل أو التعاون الفني.'),
                    ('Propose a partnership' if l == 'en' else 'اقترح شراكة'), 'strategic')
        out[l] = wrap(body)
    page(p['key'], 'grp_menuPrograms', p['slug'], i + 1, True, (p['en']['t'], p['ar']['t']), (p['en']['t'], p['ar']['t']), p['img'], out['en'], out['ar'])

page('programs', None, None, 0, False, ('Our programs', 'برامجنا'), ('Our programs', 'برامجنا'), None, None, None, status='draft')

# ============================================================== MARHUB
divs = [('ph-fish-simple', ('Marine Science and Natural Resources', 'العلوم البحرية والموارد الطبيعية'), ('Marine ecosystems, oceanographic research, fisheries resources, marine biodiversity, coastal habitats and natural resource assessments.', 'النظم البيئية البحرية وبحوث المحيطات وموارد المصايد والتنوع البيولوجي البحري والموائل الساحلية وتقييم الموارد الطبيعية.')),
        ('ph-boat', ('Blue Economy and Maritime Development', 'الاقتصاد الأزرق والتنمية البحرية'), ('Fisheries, aquaculture, maritime industries, port development, shipping, maritime trade and sustainable marine economic opportunities.', 'المصايد والاستزراع المائي والصناعات البحرية وتطوير الموانئ والشحن والتجارة البحرية والفرص الاقتصادية البحرية المستدامة.')),
        ('ph-scales', ('Maritime Governance and Institutional Development', 'الحوكمة البحرية والتطوير المؤسسي'), ('Maritime administration, coastal governance, policy frameworks, institutional coordination, fisheries management and maritime regulatory systems.', 'الإدارة البحرية والحوكمة الساحلية وأطر السياسات والتنسيق المؤسسي وإدارة المصايد والأنظمة التنظيمية البحرية.')),
        ('ph-cloud-sun', ('Climate Change, Environment and Coastal Resilience', 'تغيّر المناخ والبيئة والصمود الساحلي'), ('Climate vulnerability, coastal erosion, marine pollution, ecosystem conservation, biodiversity protection and climate adaptation.', 'الهشاشة المناخية وتآكل السواحل والتلوث البحري وحفظ النظم البيئية وحماية التنوع البيولوجي والتكيّف المناخي.')),
        ('ph-columns', ('Maritime History, Archaeology and Cultural Heritage', 'التاريخ البحري والآثار والتراث الثقافي'), ('Historical ports, coastal settlements, maritime trade routes, archaeological research, traditional knowledge and Somali maritime heritage.', 'الموانئ التاريخية والمستوطنات الساحلية وطرق التجارة البحرية والبحث الأثري والمعارف التقليدية والتراث البحري الصومالي.'))]
status_rows = [(('Institutional status', 'الوضع المؤسسي'), ('Specialized research hub under NIKON Institute', 'مركز بحثي متخصص تابع لمعهد نيكون')),
 (('Research mandate', 'الولاية البحثية'), ('Marine, maritime and coastal research', 'البحوث البحرية والملاحية والساحلية')),
 (('Geographic coverage', 'التغطية الجغرافية'), ('Somali coastline and associated marine environments', 'الساحل الصومالي والبيئات البحرية المرتبطة به')),
 (('Research operations', 'العمليات البحثية'), ('Research development and collaborative field studies', 'تطوير البحث والدراسات الميدانية التعاونية')),
 (('Human resources', 'الموارد البشرية'), ('Researchers, consultants and technical collaborators', 'باحثون واستشاريون ومتعاونون فنيون')),
 (('Research facilities', 'المرافق البحثية'), ('Progressive development of research facilities and resources', 'تطوير تدريجي للمرافق والموارد البحثية')),
 (('Scientific equipment', 'المعدات العلمية'), ('Phased acquisition according to research requirements', 'اقتناء مرحلي وفق متطلبات البحث')),
 (('Partnerships', 'الشراكات'), ('Existing and prospective academic and institutional collaborations', 'تعاون أكاديمي ومؤسسي قائم ومرتقب')),
 (('Funding', 'التمويل'), ('Institutional resources, research grants and strategic partnerships', 'موارد مؤسسية ومنح بحثية وشراكات استراتيجية'))]
def marhub(l):
    li = 0 if l == 'en' else 1
    E = l == 'en'
    o = lead('NIKON MARHUB, the NIKON Marine and Maritime Research Hub, is the specialized research and development hub established under the institutional framework of NIKON Institute.' if E else 'مركز نيكون مارهب (مركز نيكون للبحوث البحرية والملاحية) هو مركز البحث والتطوير المتخصص المُنشأ ضمن الإطار المؤسسي لمعهد نيكون.')
    o += split(["It is the Institute's flagship platform for advancing marine and maritime research, generating scientific knowledge, documenting coastal and marine resources, promoting innovation and identifying sustainable development opportunities along Somalia's extensive coastline." if E else 'وهو المنصة الرائدة للمعهد في تطوير البحوث البحرية والملاحية وتوليد المعرفة العلمية وتوثيق الموارد الساحلية والبحرية وتعزيز الابتكار وتحديد فرص التنمية المستدامة على امتداد الساحل الصومالي الطويل.',
                "MARHUB brings together researchers, universities, government institutions, development partners, technical experts, businesses and coastal communities. Its long-term ambition is to become a Somali-led centre of excellence in marine and maritime research." if E else 'يجمع مارهب الباحثين والجامعات والمؤسسات الحكومية وشركاء التنمية والخبراء الفنيين وقطاع الأعمال والمجتمعات الساحلية، ويطمح على المدى البعيد إلى أن يصبح مركز تميّز صوماليًا في البحوث البحرية والملاحية.'],
               'hero-slide-spit.webp', 'Mangrove sand spit, Somali coast' if E else 'لسان رملي ومانغروف، الساحل الصومالي')
    o += sec(head('6.2 Research divisions' if E else '6.2 الأقسام البحثية', 'Five specialized divisions' if E else 'خمسة أقسام بحثية متخصصة'), cards([(ic, t[li], d[li]) for ic, t, d in divs], cols=3, numbered=True))
    o += sec(head('Institutional and operational status' if E else 'الوضع المؤسسي والتشغيلي', 'Where MARHUB stands today' if E else 'أين يقف مارهب اليوم', 'Technical capacity, research programmes, facilities and partnerships will be developed progressively according to institutional resources and strategic priorities.' if E else 'ستُطوَّر القدرات الفنية والبرامج البحثية والمرافق والشراكات تدريجيًا وفق الموارد المؤسسية والأولويات الاستراتيجية.'),
             facts([(a[li], b[li]) for a, b in status_rows]))
    o += callout('ph-tree-structure', 'Part of the NIKON structure' if E else 'جزء من هيكل نيكون', 'The Director of MARHUB reports to the Executive Director and works with an independent Scientific and Technical Advisory Committee.' if E else 'يتبع مدير مارهب المدير التنفيذي ويعمل مع لجنة علمية وفنية استشارية مستقلة.', 'See the organigram' if E else 'اطّلع على الهيكل التنظيمي', 'govern')
    o += cta('Research with MARHUB' if E else 'ابحث مع مارهب', 'Universities, research institutions and partners can collaborate on field studies, data and joint publications.' if E else 'يمكن للجامعات ومؤسسات البحث والشركاء التعاون في الدراسات الميدانية والبيانات والمنشورات المشتركة.', 'Institutional collaboration' if E else 'التعاون المؤسسي', 'institutional')
    return wrap(o)
page('marhub', None, 'nikon-marhub', 3, False, ('NIKON MARHUB', 'مركز نيكون مارهب'), ('NIKON MARHUB', 'مركز نيكون مارهب'), 'hero-slide-spit', marhub('en'), marhub('ar'))

# ============================================================== ABOUT overview + objectives + hidden old pages
about_cards = [('ph-compass-rose', ('Who we are', 'من نحن'), ('An independent institute dedicated to Somalia’s coast, ocean and Blue Economy.', 'معهد مستقل مكرّس لساحل الصومال ومحيطه واقتصاده الأزرق.'), 'whoWeAre'),
 ('ph-eye', ('Vision & mission', 'الرؤية والرسالة'), ('Where we are going, and the priorities for 2027–2031.', 'إلى أين نتجه، وأولوياتنا للفترة 2027–2031.'), 'vision'),
 ('ph-target', ('Strategic objectives', 'الأهداف الاستراتيجية'), ('Eight objectives that guide everything we research and build.', 'ثمانية أهداف توجّه كل ما نبحثه ونبنيه.'), 'objectives'),
 ('ph-heart', ('Core values', 'قيمنا الأساسية'), ('The values behind how we research, partner and serve.', 'القيم التي تحكم طريقة بحثنا وشراكاتنا وخدمتنا.'), 'values'),
 ('ph-path', ('Our work approach', 'نهج عملنا'), ('Six principles and a tripartite development model.', 'ستة مبادئ ونموذج تنموي ثلاثي.'), 'approach'),
 ('ph-waves', ('Our thematic areas', 'مجالاتنا الموضوعية'), ('Six thematic areas along the Somali coast.', 'ستة مجالات موضوعية على امتداد الساحل الصومالي.'), 'thematic'),
 ('ph-globe', ('Our commitment to the SDGs', 'التزامنا بأهداف التنمية المستدامة'), ('Eight Sustainable Development Goals we contribute to.', 'ثمانية أهداف للتنمية المستدامة نساهم فيها.'), 'sdg'),
 ('ph-tree-structure', ('Leadership & governance', 'القيادة والحوكمة'), ('Board, executive leadership, directorates and organigram.', 'المجلس والقيادة التنفيذية والمديريات والهيكل التنظيمي.'), 'govern'),
 ('ph-compass', ('NIKON MARHUB', 'مركز نيكون مارهب'), ('Our flagship marine and maritime research hub.', 'مركزنا الرائد للبحوث البحرية والملاحية.'), 'marhub')]
page('grp_menuAbout', None, 'about', 1, False, ('About us', 'من نحن'), ('About us', 'من نحن'), 'coast-mogadishu-old-port',
  wrap(lead('NIKON Institute, Blue Economy & Coastal Studies, is an independent research, policy, education, training and development institution headquartered in Mogadishu and dedicated to Somalia’s coastline.') + linkcards([(a, b[0], c[0], d) for a, b, c, d in about_cards], 'en', 3)),
  wrap(lead('معهد نيكون للاقتصاد الأزرق والدراسات الساحلية مؤسسة مستقلة للبحث والسياسات والتعليم والتدريب والتنمية، مقرّها مقديشو ومكرّسة لساحل الصومال.') + linkcards([(a, b[1], c[1], d) for a, b, c, d in about_cards], 'ar', 3)))
obj = [('ph-waves', ('Advance coastal and marine research', 'تعزيز البحوث الساحلية والبحرية'), ("Generate scientific and multidisciplinary knowledge on Somalia's coastline, marine ecosystems, fisheries, coastal resources, biodiversity and maritime environment.", 'توليد معرفة علمية ومتعددة التخصصات حول ساحل الصومال ونظمه البيئية البحرية ومصايده وموارده الساحلية وتنوعه البيولوجي وبيئته البحرية.')),
 ('ph-anchor', ('Promote Blue Economy development', 'تعزيز تنمية الاقتصاد الأزرق'), ('Identify and support sustainable economic opportunities in fisheries, aquaculture, maritime trade, ports, coastal tourism and marine-related industries.', 'تحديد ودعم الفرص الاقتصادية المستدامة في المصايد والاستزراع المائي والتجارة البحرية والموانئ والسياحة الساحلية والصناعات البحرية.')),
 ('ph-scroll', ('Preserve maritime history and cultural heritage', 'صون التاريخ البحري والتراث الثقافي'), ("Research, document and promote Somalia's historical maritime connections, coastal settlements, traditional knowledge, archaeological heritage and historical trade networks.", 'بحث وتوثيق وتعزيز الصلات البحرية التاريخية للصومال ومستوطناته الساحلية ومعارفه التقليدية وتراثه الأثري وشبكات تجارته التاريخية.')),
 ('ph-bank', ('Strengthen coastal governance and institutions', 'تقوية الحوكمة الساحلية والمؤسسات'), ('Support effective maritime governance, coastal resource management, institutional coordination, policy development and appropriate regulatory frameworks.', 'دعم الحوكمة البحرية الفعّالة وإدارة الموارد الساحلية والتنسيق المؤسسي وتطوير السياسات والأطر التنظيمية الملائمة.')),
 ('ph-plant', ('Promote climate resilience and environmental protection', 'تعزيز الصمود المناخي وحماية البيئة'), ('Advance research and practical solutions addressing coastal erosion, marine pollution, climate change, biodiversity loss and environmental degradation.', 'تطوير البحوث والحلول العملية لمعالجة تآكل السواحل والتلوث البحري وتغيّر المناخ وفقدان التنوع البيولوجي والتدهور البيئي.')),
 ('ph-users-three', ('Empower coastal communities', 'تمكين المجتمعات الساحلية'), ("Promote community participation, sustainable livelihoods, youth employment, women's economic empowerment, entrepreneurship and inclusive local development.", 'تعزيز المشاركة المجتمعية وسبل العيش المستدامة وتوظيف الشباب والتمكين الاقتصادي للمرأة وريادة الأعمال والتنمية المحلية الشاملة.')),
 ('ph-globe-hemisphere-east', ('Strengthen regional and international cooperation', 'تقوية التعاون الإقليمي والدولي'), ('Facilitate research partnerships, knowledge exchange, maritime cooperation and regional integration across the Horn of Africa, East Africa and the wider Indian Ocean region.', 'تيسير الشراكات البحثية وتبادل المعرفة والتعاون البحري والتكامل الإقليمي في القرن الأفريقي وشرق أفريقيا ومنطقة المحيط الهندي الأوسع.')),
 ('ph-graduation-cap', ('Develop professional and research capacity', 'تنمية القدرات المهنية والبحثية'), ('Strengthen the technical, academic, institutional and professional capabilities of researchers, policymakers, students, coastal communities and development practitioners.', 'تعزيز القدرات الفنية والأكاديمية والمؤسسية والمهنية للباحثين وصانعي السياسات والطلاب والمجتمعات الساحلية وممارسي التنمية.'))]
page('objectives', 'grp_menuAbout', 'strategic-objectives', 9, False, ('Strategic objectives', 'الأهداف الاستراتيجية'), ('Strategic objectives', 'الأهداف الاستراتيجية'), 'coast-mogadishu-lido-aerial',
  wrap(lead('Eight strategic objectives translate our vision and mission into the work we do along the Somali coast.') + cards([(a, b[0], c[0]) for a, b, c in obj], cols=4, numbered=True) + cta('See how they become programmes', 'Each objective is delivered through one or more of our eight core programmes.', 'Core programmes', 'grp_menuPrograms')),
  wrap(lead('تحوّل ثمانية أهداف استراتيجية رؤيتنا ورسالتنا إلى عمل ملموس على امتداد الساحل الصومالي.') + cards([(a, b[1], c[1]) for a, b, c in obj], cols=4, numbered=True) + cta('كيف تتحوّل إلى برامج', 'يُنفَّذ كل هدف من خلال برنامج أو أكثر من برامجنا الأساسية الثمانية.', 'البرامج الأساسية', 'grp_menuPrograms')))
page('pillars', None, None, 0, False, ('Strategic pillars', 'الركائز الاستراتيجية'), ('Strategic pillars', 'الركائز الاستراتيجية'), None, None, None, status='draft')
page('chairman', None, None, 0, False, ('Chairman’s message', 'كلمة رئيس المجلس'), ('Chairman’s message', 'كلمة رئيس المجلس'), None, None, None, status='draft')

exec(open('/home/claude/upd/pages4b.py').read())
