"""Profile 2 / Stakeholders / Calendar content (EN + AR) -> /tmp/pages3.json
Placeholders: {{asset:..}} theme asset, {{link:key}} page url, {{media:name}} uploaded image url.
Mode per page: 'replace' (whole content), 'prepend' (before board grid on govern), 'append', 'keep_tail' (keep shortcodes)."""
import json, html
src = open('/home/claude/wp-build/about_v3.py').read().split('P = {}')[0]
exec(src)

def esc(s): return html.escape(s, quote=False)

def chips(items):
    return '<ul class="np-chips">' + ''.join(f'<li><span>{i+1:02d}</span>{esc(x)}</li>' for i, x in enumerate(items)) + '</ul>'

def fig(name, cap, cls=''):
    return f'<figure class="np-figure {cls}"><a href="{{{{media:{name}}}}}" data-ni-lightbox><img src="{{{{media:{name}}}}}" alt="{esc(cap)}" loading="lazy"></a><figcaption>{esc(cap)}</figcaption></figure>'

def groups(items, cols=3):
    # items: (letter/label, title, [list])
    o = f'<div class="np-groups" style="--cols:{cols}">'
    for lab, t, lis in items:
        o += f'<article class="np-group"><span class="np-group__lab">{esc(lab)}</span><h3>{esc(t)}</h3><ul>' + ''.join(f'<li>{esc(x)}</li>' for x in lis) + '</ul></article>'
    return o + '</div>'

def matrix(head, rows):
    o = '<div class="np-tablewrap"><table class="np-table"><thead><tr>' + ''.join(f'<th>{esc(h)}</th>' for h in head) + '</tr></thead><tbody>'
    for unit, resp, rep in rows:
        o += f'<tr><th scope="row">{esc(unit)}</th><td><ul>' + ''.join(f'<li>{esc(r)}</li>' for r in resp) + f'</ul></td><td>{esc(rep)}</td></tr>'
    return o + '</tbody></table></div>'

def phases(items):
    return '<ol class="np-phases">' + ''.join(f'<li><span class="np-phases__n">{esc(a)}</span><h3>{esc(b)}</h3><p>{esc(c)}</p></li>' for a, b, c in items) + '</ol>'

def logos(items):
    o = '<div class="np-logos">'
    for name, url, label in items:
        o += f'<a class="np-logo" href="{esc(url)}" target="_blank" rel="noopener"><span class="np-logo__img"><img src="{{{{media:{name}}}}}" alt="{esc(label)}" loading="lazy"></span><span class="np-logo__name">{esc(label)}</span><span class="np-logo__url">{esc(url.replace("https://","").replace("http://","").rstrip("/"))}</span></a>'
    return o + '</div>'

def calendar(items, lang):
    o = '<ol class="np-cal">'
    for i, (mon, day, title, desc) in enumerate(items):
        o += f'<li class="np-cal__item"><div class="np-cal__date"><span class="np-cal__mon">{esc(mon)}</span><span class="np-cal__day{'' if day.isdigit() else ' np-cal__day--txt'}">{esc(day)}</span></div><div class="np-cal__body"><h3>{esc(title)}</h3><p>{esc(desc)}</p></div></li>'
    return o + '</ol>'

def structure(blocks):
    o = '<div class="np-struct">'
    for lab, t, d, lis in blocks:
        o += f'<article class="np-struct__card"><span class="np-group__lab">{esc(lab)}</span><h3>{esc(t)}</h3><p>{esc(d)}</p>'
        if lis: o += '<ul>' + ''.join(f'<li>{esc(x)}</li>' for x in lis) + '</ul>'
        o += '</article>'
    return o + '</div>'

P = {}
def page(key, mode, en, ar): P[key] = {'mode': mode, 'en': en, 'ar': ar}

# ===================================================================== GOVERNANCE
gov_en = (
  lead('NIKON Institute operates on a tiered governance and management framework that separates strategic oversight from day-to-day execution, while integrating specialized marine research through NIKON MARHUB.')
  + fig('organigram', 'NIKON Institute organigram', 'np-figure--wide')
  + sec(head('16.1 The structure', 'Four levels, one institution'),
      structure([
        ('A', 'Governance & Executive Leadership', 'The Board of Directors is the highest governance and oversight body: six members chaired by Dr. Mohamud A. Afrah, with Mr. Ahmed Noor Mohamed Abdi, Mr. Gulid Ibrahim Yusuf, Dr. Adam Shidane Guled, Dr. Abdirashid Adle and Mr. Bashir Mohamed Sheikh. The Executive Director serves as Chief Executive Officer, reports to the Board and manages operations, directorates, cross-cutting functions and NIKON MARHUB.', []),
        ('B', 'Technical and Research Directorates', 'Five core pillars reporting to the Executive Director:', ['Coastal and Marine Research', 'Blue Economy and Economic Development', 'Governance and Institutional Development', 'Climate and Environmental Sustainability', 'Maritime History, Cultural Heritage and Community Development']),
        ('C', 'Cross-Cutting Institutional Functions', 'Four support pillars working across all directorates and NIKON MARHUB:', ['Administration and Finance', 'Partnerships and Resource Mobilization', 'Monitoring, Evaluation and Learning (MEL)', 'Communications and Knowledge Management']),
        ('D', 'NIKON MARHUB & Advisory Structure', 'The Director / Head of NIKON MARHUB reports to the Executive Director and leads five specialized research divisions. An independent Scientific and Technical Advisory Committee of marine scientists, historians and specialists provides peer review and strategic guidance, without executive authority.', []),
      ]))
  + sec(head('16.2 Roles and responsibilities', 'Who does what'),
      matrix(['Institutional unit / role', 'Core mandate & key responsibilities', 'Reporting line'], [
        ('Board of Directors', ['Approve strategies, policies, budgets and major priorities.', 'Appoint, supervise and evaluate the Executive Director.', 'Ensure compliance, risk management and financial oversight.', 'Provide strategic guidance without interfering in routine operations.'], 'Highest governing authority; accountable to the governing charter and stakeholders.'),
        ('Executive Director (CEO)', ['Provide executive leadership and implement Board policies.', 'Supervise the five Directorates, Cross-Cutting Functions and NIKON MARHUB.', 'Develop annual work plans and budgets; mobilize resources.', 'Forge national, regional and international partnerships.'], 'Reports directly to the Board of Directors.'),
        ('Directorate 1: Coastal & Marine Research', ['Marine science, biodiversity, fisheries and oceanographic studies.', 'Coastal and marine resource assessments, coastal mapping and GIS research.', 'Coordinate marine research initiatives.'], 'Reports to the Executive Director.'),
        ('Directorate 2: Blue Economy & Economic Development', ['Blue Economy research and fisheries/aquaculture value chains.', 'Maritime trade, port development and investment assessments.', 'Coastal entrepreneurship and employment creation.'], 'Reports to the Executive Director.'),
        ('Directorate 3: Governance & Institutional Development', ['Maritime governance, regulatory and administrative research.', 'Public policy development, analysis and institutional capacity building.', 'Governance and accountability initiatives.'], 'Reports to the Executive Director.'),
        ('Directorate 4: Climate & Environmental Sustainability', ['Coastal climate vulnerability, environmental impact and risk assessments.', 'Marine biodiversity, ecosystem conservation and coastal resilience.', 'Environmental policy and sustainability frameworks.'], 'Reports to the Executive Director.'),
        ('Directorate 5: Maritime History, Heritage & Community Development', ['Maritime history, archaeological research and archival documentation.', 'Preserve Somali maritime cultural heritage.', 'Community development, peacebuilding and youth/women empowerment.'], 'Reports to the Executive Director.'),
        ('Cross-Cutting Functions', ['Admin & Finance: HR, accounting, procurement, logistics and grants.', 'Partnerships & Resource Mobilization: donor engagement, grant writing and cooperation.', 'MEL: performance tracking, monitoring, reporting and learning.', 'Communications & Knowledge Management: publications, dissemination and digital archives.'], 'Reports to the Executive Director; supports all Directorates and MARHUB.'),
        ('Director / Head of NIKON MARHUB', ['Translate MARHUB strategy into operational plans and research programmes.', 'Coordinate the five research divisions and supervise technical staff.', 'Ensure scientific quality, ethical integrity and periodic reporting.', 'Represent MARHUB in scientific and policy forums.'], 'Reports to the Executive Director; overseen by the Board.'),
        ('Scientific & Technical Advisory Committee', ['Review research priorities, methodologies and publications.', 'Advise on international research standards and academic partnerships.', 'Recommend improvements in research quality and capacity.'], 'Advises the Director of NIKON MARHUB and executive management.'),
      ]))
  + sec(head('16.3 Phased institutional development', 'Growing step by step', 'Phases will be implemented progressively, subject to funding, institutional capacity and the required regulatory approvals.'),
      phases([('I', 'Institutional Establishment', 'Governance arrangements, management appointments, policies and departmental mandates.'),
              ('II', 'Operationalization', 'Recruitment of researchers, research programmes, partnerships and initial field studies.'),
              ('III', 'Institutional Expansion', 'Research facilities, technical equipment, laboratories, data systems and expanded coastal coverage.'),
              ('IV', 'Regional Development', 'Advanced marine research, international collaboration and recognition as a regional research hub.')]))
  + '<div class="np-sec">' + head('Our leadership', 'Board of Directors') + '</div>'
)
gov_ar = (
  lead('يعمل معهد نيكون وفق إطار متدرّج للحوكمة والإدارة يفصل الإشراف الاستراتيجي عن التنفيذ اليومي، ويدمج البحوث البحرية المتخصصة من خلال مركز نيكون مارهب.')
  + fig('organigram', 'الهيكل التنظيمي لمعهد نيكون', 'np-figure--wide')
  + sec(head('16.1 الهيكل', 'أربعة مستويات في مؤسسة واحدة'),
      structure([
        ('أ', 'الحوكمة والقيادة التنفيذية', 'مجلس الإدارة هو أعلى هيئة للحوكمة والإشراف، ويتألف من ستة أعضاء برئاسة الدكتور محمود عبد الله عفرح، مع السيد أحمد نور محمد عبدي، والسيد غوليد إبراهيم يوسف، والدكتور آدم شيدان غوليد، والدكتور عبد الرشيد عدلي، والسيد بشير محمد شيخ. ويشغل المدير التنفيذي منصب الرئيس التنفيذي، ويرفع تقاريره إلى المجلس ويدير العمليات والمديريات والوظائف المشتركة ومركز مارهب.', []),
        ('ب', 'المديريات الفنية والبحثية', 'خمس ركائز أساسية تتبع المدير التنفيذي:', ['البحوث الساحلية والبحرية', 'الاقتصاد الأزرق والتنمية الاقتصادية', 'الحوكمة والتطوير المؤسسي', 'المناخ والاستدامة البيئية', 'التاريخ البحري والتراث الثقافي وتنمية المجتمع']),
        ('ج', 'الوظائف المؤسسية المشتركة', 'أربع ركائز داعمة تعمل عبر جميع المديريات ومركز مارهب:', ['الإدارة والمالية', 'الشراكات وتعبئة الموارد', 'الرصد والتقييم والتعلّم', 'الاتصال وإدارة المعرفة']),
        ('د', 'مركز مارهب والهيكل الاستشاري', 'يتبع مدير مركز نيكون مارهب المدير التنفيذي ويقود خمسة أقسام بحثية متخصصة. وتقدّم لجنة علمية وفنية استشارية مستقلة من علماء البحار والمؤرخين والمتخصصين المراجعة العلمية والتوجيه الاستراتيجي دون صلاحيات تنفيذية.', []),
      ]))
  + sec(head('16.2 الأدوار والمسؤوليات', 'من يفعل ماذا'),
      matrix(['الوحدة / الدور', 'الولاية والمسؤوليات الرئيسية', 'خط المساءلة'], [
        ('مجلس الإدارة', ['اعتماد الاستراتيجيات والسياسات والميزانيات والأولويات الكبرى.', 'تعيين المدير التنفيذي والإشراف عليه وتقييمه.', 'ضمان الامتثال وإدارة المخاطر والرقابة المالية.', 'تقديم التوجيه الاستراتيجي دون التدخل في العمليات اليومية.'], 'أعلى سلطة حاكمة؛ مسؤول أمام الميثاق وأصحاب المصلحة.'),
        ('المدير التنفيذي', ['تولّي القيادة التنفيذية وتنفيذ سياسات المجلس.', 'الإشراف على المديريات الخمس والوظائف المشتركة ومركز مارهب.', 'إعداد خطط العمل والميزانيات السنوية وتعبئة الموارد.', 'بناء الشراكات الوطنية والإقليمية والدولية.'], 'يتبع مجلس الإدارة مباشرة.'),
        ('المديرية 1: البحوث الساحلية والبحرية', ['دراسات العلوم البحرية والتنوع البيولوجي والمصايد وعلوم المحيطات.', 'تقييم الموارد الساحلية والبحرية ورسم الخرائط وبحوث نظم المعلومات الجغرافية.', 'تنسيق مبادرات البحث البحري.'], 'تتبع المدير التنفيذي.'),
        ('المديرية 2: الاقتصاد الأزرق والتنمية الاقتصادية', ['بحوث الاقتصاد الأزرق وسلاسل قيمة المصايد والاستزراع المائي.', 'التجارة البحرية وتطوير الموانئ وتقييمات الاستثمار.', 'ريادة الأعمال الساحلية وخلق فرص العمل.'], 'تتبع المدير التنفيذي.'),
        ('المديرية 3: الحوكمة والتطوير المؤسسي', ['بحوث الحوكمة البحرية والتنظيم والإدارة.', 'تطوير السياسات العامة وتحليلها وبناء القدرات المؤسسية.', 'مبادرات الحوكمة والمساءلة.'], 'تتبع المدير التنفيذي.'),
        ('المديرية 4: المناخ والاستدامة البيئية', ['تقييمات الهشاشة المناخية والأثر البيئي والمخاطر.', 'حفظ التنوع البيولوجي البحري والنظم البيئية وتعزيز الصمود الساحلي.', 'أطر السياسات البيئية والاستدامة.'], 'تتبع المدير التنفيذي.'),
        ('المديرية 5: التاريخ البحري والتراث وتنمية المجتمع', ['التاريخ البحري والبحث الأثري والتوثيق الأرشيفي.', 'صون التراث الثقافي البحري الصومالي.', 'تنمية المجتمع وبناء السلام وتمكين الشباب والنساء.'], 'تتبع المدير التنفيذي.'),
        ('الوظائف المشتركة', ['الإدارة والمالية: الموارد البشرية والمحاسبة والمشتريات والمنح.', 'الشراكات وتعبئة الموارد: التواصل مع المانحين وكتابة المقترحات والتعاون.', 'الرصد والتقييم والتعلّم: متابعة الأداء والتقارير والتعلّم.', 'الاتصال وإدارة المعرفة: المنشورات والنشر والأرشيف الرقمي.'], 'تتبع المدير التنفيذي وتدعم جميع المديريات ومركز مارهب.'),
        ('مدير مركز نيكون مارهب', ['تحويل استراتيجية مارهب إلى خطط وبرامج بحثية.', 'تنسيق الأقسام البحثية الخمسة والإشراف على الكوادر الفنية.', 'ضمان الجودة العلمية والنزاهة الأخلاقية ورفع التقارير الدورية.', 'تمثيل مارهب في المنتديات العلمية والسياساتية.'], 'يتبع المدير التنفيذي ويخضع لإشراف المجلس.'),
        ('اللجنة العلمية والفنية الاستشارية', ['مراجعة أولويات البحث ومنهجياته ومنشوراته.', 'تقديم المشورة بشأن المعايير الدولية والشراكات الأكاديمية.', 'اقتراح تحسينات لجودة البحث والقدرات.'], 'تقدّم المشورة لمدير مارهب والإدارة التنفيذية.'),
      ]))
  + sec(head('16.3 التطوير المؤسسي المرحلي', 'نموّ خطوة بخطوة', 'تُنفَّذ المراحل تدريجيًا وفقًا لتوافر التمويل والقدرات المؤسسية والموافقات التنظيمية اللازمة.'),
      phases([('I', 'التأسيس المؤسسي', 'ترتيبات الحوكمة وتعيينات الإدارة والسياسات وولايات الإدارات.'),
              ('II', 'التشغيل', 'استقطاب الباحثين وإطلاق البرامج البحثية والشراكات والدراسات الميدانية الأولى.'),
              ('III', 'التوسّع المؤسسي', 'المرافق البحثية والمعدات والمختبرات وأنظمة البيانات وتوسيع التغطية الساحلية.'),
              ('IV', 'التطوّر الإقليمي', 'بحوث بحرية متقدمة وتعاون علمي دولي والاعتراف كمركز بحثي إقليمي.')]))
  + '<div class="np-sec">' + head('قيادتنا', 'مجلس الإدارة') + '</div>'
)
page('govern', 'govern', gov_en, gov_ar)

# ===================================================================== WHO WE ARE: geographic scope (append)
geo_en = sec(head('Geographic scope', 'The entire Somali coastline, in six research zones', 'Our coverage runs from the northwestern coast bordering Djibouti along the Gulf of Aden, around the northeastern peninsula and down the Indian Ocean to the Kenya–Somalia border. The six zones are research-planning limits, not administrative jurisdictions.'),
             fig('gismap', 'NIKON Institute: six-zone GIS coastal research coverage map', 'np-figure--wide'))
geo_ar = sec(head('النطاق الجغرافي', 'الساحل الصومالي بأكمله في ست مناطق بحثية', 'تمتد تغطيتنا من الساحل الشمالي الغربي المتاخم لجيبوتي على خليج عدن، مرورًا بشبه الجزيرة الشمالية الشرقية، ونزولًا على المحيط الهندي حتى الحدود الكينية الصومالية. وهذه المناطق الست حدود لتخطيط البحث وليست ولايات إدارية.'),
             fig('gismap', 'معهد نيكون: خريطة التغطية البحثية الساحلية بنظم المعلومات الجغرافية للمناطق الست', 'np-figure--wide'))
page('whoWeAre', 'append_geo', geo_en, geo_ar)

# ===================================================================== VISION: priorities 2027-2031 (append)
pri_en = [('Priority 1', 'Strengthen and operationalize NIKON MARHUB', ['Comprehensive MARHUB research strategy', 'Recruit qualified scientific researchers', 'Academic and technical partnerships', 'Research facilities and equipment', 'Priority marine and coastal projects', 'Scientific publication programme']),
          ('Priority 2', 'Somali Coastal Research and Data Observatory', ['Six-zone coastal GIS database', 'Settlement and geographic reference datasets', 'Marine and coastal information systems', 'Historical maritime maps', 'Environmental monitoring indicators', 'Digital information-sharing facilities']),
          ('Priority 3', 'Somali Maritime History and Heritage Initiative', ['Document historical coastal settlements', 'Research ancient ports and trade networks', 'Preserve oral histories and maritime knowledge', 'Identify historical maritime sites', 'Digital historical archives', 'Archaeology and maritime-history partnerships']),
          ('Priority 4', 'Coastal Communities and Blue Economy Programme', ['Socioeconomic assessments', 'Fisheries value-chain development', 'Women in marine enterprises', 'Youth skills and employment', 'Community-based entrepreneurship', 'Sustainable coastal livelihoods']),
          ('Priority 5', 'International research and academic partnerships', ['Research partnerships and MoUs', 'Joint scientific research', 'Academic exchange and fellowships', 'Research grants and technical assistance', 'Regional and international networks', 'Scientific conferences and knowledge exchange'])]
pri_ar = [('الأولوية 1', 'تعزيز مركز نيكون مارهب وتشغيله', ['استراتيجية بحثية شاملة لمارهب', 'استقطاب باحثين علميين مؤهلين', 'شراكات أكاديمية وفنية', 'مرافق ومعدات بحثية', 'مشاريع بحرية وساحلية ذات أولوية', 'برنامج للنشر العلمي']),
          ('الأولوية 2', 'مرصد البحوث والبيانات الساحلية الصومالية', ['قاعدة بيانات جغرافية للمناطق الست', 'بيانات مرجعية للمستوطنات والجغرافيا', 'نظم معلومات بحرية وساحلية', 'الخرائط البحرية التاريخية', 'مؤشرات الرصد البيئي', 'منصات رقمية لتبادل المعلومات']),
          ('الأولوية 3', 'مبادرة التاريخ والتراث البحري الصومالي', ['توثيق المستوطنات الساحلية التاريخية', 'بحث الموانئ القديمة وشبكات التجارة', 'صون الروايات الشفهية والمعارف البحرية', 'تحديد المواقع البحرية التاريخية', 'أرشيف تاريخي رقمي', 'شراكات في الآثار والتاريخ البحري']),
          ('الأولوية 4', 'برنامج المجتمعات الساحلية والاقتصاد الأزرق', ['تقييمات اجتماعية واقتصادية', 'تطوير سلاسل قيمة المصايد', 'المرأة في المشاريع البحرية', 'مهارات الشباب وتوظيفهم', 'ريادة الأعمال المجتمعية', 'سبل عيش ساحلية مستدامة']),
          ('الأولوية 5', 'شراكات بحثية وأكاديمية دولية', ['شراكات بحثية ومذكرات تفاهم', 'بحث علمي مشترك', 'تبادل أكاديمي وزمالات بحثية', 'منح بحثية ومساعدة فنية', 'شبكات إقليمية ودولية', 'مؤتمرات علمية وتبادل المعرفة'])]
page('vision', 'append_pri',
     sec(head('2027–2031', 'Institutional development priorities', 'Five strategic initiatives to strengthen our specialization and build a competitive research institution.'), groups(pri_en, 3)),
     sec(head('2027–2031', 'أولويات التطوير المؤسسي', 'خمس مبادرات استراتيجية لتعزيز تخصصنا وبناء مؤسسة بحثية تنافسية.'), groups(pri_ar, 3)))

# ===================================================================== PROGRAMS overview (replace, keep [ni_programs])
prog_en = [('ph-waves', 'Coastal and Marine Research', 'Marine studies, coastal mapping, resource assessments, biodiversity and scientific publications.'),
 ('ph-anchor', 'Blue Economy Development', 'Fisheries, aquaculture, investment, maritime industries and economic value chains.'),
 ('ph-users-three', 'Coastal Community Development', 'Livelihoods, entrepreneurship, youth and women’s empowerment.'),
 ('ph-bank', 'Maritime Governance', 'Policy development, institutional strengthening and maritime administration.'),
 ('ph-plant', 'Climate Resilience and Environmental Sustainability', 'Coastal adaptation, environmental protection and ecosystem restoration.'),
 ('ph-scroll', 'Maritime History and Heritage', 'Historical research, archives, archaeological documentation and cultural preservation.'),
 ('ph-globe-hemisphere-east', 'Regional Cooperation and Peacebuilding', 'Indian Ocean cooperation, regional trade, maritime dialogue and peacebuilding.'),
 ('ph-graduation-cap', 'Research, Education and Innovation', 'Applied research, technology, knowledge exchange, professional training and innovation.')]
prog_ar = [('ph-waves', 'البحوث الساحلية والبحرية', 'الدراسات البحرية ورسم خرائط السواحل وتقييم الموارد والتنوع البيولوجي والمنشورات العلمية.'),
 ('ph-anchor', 'تنمية الاقتصاد الأزرق', 'المصايد والاستزراع المائي والاستثمار والصناعات البحرية وسلاسل القيمة الاقتصادية.'),
 ('ph-users-three', 'تنمية المجتمعات الساحلية', 'سبل العيش وريادة الأعمال وتمكين الشباب والنساء.'),
 ('ph-bank', 'الحوكمة البحرية', 'تطوير السياسات وتعزيز المؤسسات والإدارة البحرية.'),
 ('ph-plant', 'الصمود المناخي والاستدامة البيئية', 'التكيّف الساحلي وحماية البيئة واستعادة النظم البيئية.'),
 ('ph-scroll', 'التاريخ والتراث البحري', 'البحث التاريخي والأرشيف والتوثيق الأثري وصون الثقافة.'),
 ('ph-globe-hemisphere-east', 'التعاون الإقليمي وبناء السلام', 'التعاون في المحيط الهندي والتجارة الإقليمية والحوار البحري وبناء السلام.'),
 ('ph-graduation-cap', 'البحث والتعليم والابتكار', 'البحث التطبيقي والتكنولوجيا وتبادل المعرفة والتدريب المهني والابتكار.')]
rp_en = [('A', 'Coastal and Marine Resource Assessment', ['Mapping and documentation of coastal and marine resources', 'Fisheries and marine biodiversity', 'Marine habitats and ecosystems', 'Sustainable resource-use opportunities', 'Coastal and marine spatial data', 'Economic value of marine resources']),
 ('B', 'Maritime Economy and Trade', ['Historical and contemporary maritime trade', 'Port infrastructure and logistics', 'Fisheries production, processing and export', 'Investment in coastal industries', 'Maritime transport and shipping', 'Regional maritime economic integration']),
 ('C', 'Historical and Archaeological Research', ['Somali coastal cities through history', 'Ancient trading ports and settlements', 'Links with Arabia, Persia, India and the Indian Ocean', 'Historical maritime routes and networks', 'Sites, manuscripts and oral traditions', 'Traditional maritime practices']),
 ('D', 'Environmental and Climate Research', ['Coastal erosion and shoreline change', 'Sea-level rise and climate vulnerability', 'Marine pollution and plastic waste', 'Mangroves, coral reefs and habitats', 'Sustainable coastal development and adaptation', 'Coastal ecosystem restoration']),
 ('E', 'Coastal Governance and Maritime Policy', ['Institutional responsibilities for coastal management', 'Maritime governance and policy coordination', 'Sustainable fisheries regulation', 'Maritime safety and environmental compliance', 'Maritime security policy and cooperation', 'Institutional and regulatory assessments']),
 ('F', 'Community Livelihoods and Social Development', ['Traditional fishing communities', 'Women in fisheries and marine enterprise', 'Youth employment in coastal industries', 'Community-based resource management', 'Coastal education and vocational training', 'Community participation in coastal development'])]
rp_ar = [('أ', 'تقييم الموارد الساحلية والبحرية', ['رسم خرائط الموارد الساحلية والبحرية وتوثيقها', 'المصايد والتنوع البيولوجي البحري', 'الموائل والنظم البيئية البحرية', 'فرص الاستخدام المستدام للموارد', 'البيانات المكانية الساحلية والبحرية', 'القيمة الاقتصادية للموارد البحرية']),
 ('ب', 'الاقتصاد البحري والتجارة', ['التجارة البحرية قديمًا وحديثًا', 'البنية التحتية للموانئ والخدمات اللوجستية', 'إنتاج المصايد وتصنيعها وتصديرها', 'الاستثمار في الصناعات الساحلية', 'النقل البحري والشحن', 'التكامل الاقتصادي البحري الإقليمي']),
 ('ج', 'البحوث التاريخية والأثرية', ['المدن الساحلية الصومالية عبر التاريخ', 'الموانئ والمستوطنات التجارية القديمة', 'الصلات مع الجزيرة العربية وفارس والهند والمحيط الهندي', 'الطرق والشبكات البحرية التاريخية', 'المواقع والمخطوطات والروايات الشفهية', 'الممارسات البحرية التقليدية']),
 ('د', 'البحوث البيئية والمناخية', ['تآكل السواحل وتغيّر خط الشاطئ', 'ارتفاع مستوى البحر والهشاشة المناخية', 'التلوث البحري والنفايات البلاستيكية', 'المانغروف والشعاب المرجانية والموائل', 'التنمية الساحلية المستدامة والتكيّف', 'استعادة النظم البيئية الساحلية']),
 ('هـ', 'الحوكمة الساحلية والسياسات البحرية', ['المسؤوليات المؤسسية لإدارة السواحل', 'الحوكمة البحرية وتنسيق السياسات', 'تنظيم المصايد المستدامة', 'السلامة البحرية والامتثال البيئي', 'سياسات الأمن البحري والتعاون', 'التقييمات المؤسسية والتنظيمية']),
 ('و', 'سبل العيش المجتمعية والتنمية الاجتماعية', ['مجتمعات الصيد التقليدية', 'المرأة في المصايد والمشاريع البحرية', 'توظيف الشباب في الصناعات الساحلية', 'الإدارة المجتمعية للموارد', 'التعليم الساحلي والتدريب المهني', 'المشاركة المجتمعية في التنمية الساحلية'])]
page('grp_menuPrograms', 'replace_keep_sc',
  wrap(lead('NIKON Institute translates its strategic objectives and thematic areas into eight core programmes, each delivered through annual work plans, research projects, training, partnerships and measurable development interventions.')
       + cards(prog_en, cols=4, numbered=True)
       + sec(head('Specialized research priorities', 'A research agenda for the Somali coastline', 'Covering the geographical, economic, environmental, historical and social dimensions of Somalia’s coast.'), groups(rp_en, 3))
       + '<div class="np-sec">' + head('Programme areas', 'Explore our programme areas') + '</div>'),
  wrap(lead('يحوّل معهد نيكون أهدافه الاستراتيجية ومجالاته الموضوعية إلى ثمانية برامج رئيسية، يُنفَّذ كلٌّ منها عبر خطط عمل سنوية ومشاريع بحثية وتدريب وشراكات وتدخلات تنموية قابلة للقياس.')
       + cards(prog_ar, cols=4, numbered=True)
       + sec(head('أولويات بحثية متخصصة', 'أجندة بحثية للساحل الصومالي', 'تغطي الأبعاد الجغرافية والاقتصادية والبيئية والتاريخية والاجتماعية لساحل الصومال.'), groups(rp_ar, 3))
       + '<div class="np-sec">' + head('مجالات البرامج', 'استكشف مجالات برامجنا') + '</div>'))

# ===================================================================== TRAINING (replace, keep [ni_heritage])
tr_en = ['Marine and coastal research methodologies', 'Blue Economy and maritime development', 'Fisheries management and aquaculture', 'Coastal resource management', 'Climate change adaptation and environmental protection', 'Maritime governance and policy development', 'Coastal entrepreneurship and business development', 'Research methods, data collection and analysis', 'Maritime heritage documentation and preservation', 'Community-based development and participatory research', 'GIS, coastal mapping and geospatial data management', 'Youth skills and employment in coastal industries']
tr_ar = ['منهجيات البحث البحري والساحلي', 'الاقتصاد الأزرق والتنمية البحرية', 'إدارة المصايد والاستزراع المائي', 'إدارة الموارد الساحلية', 'التكيّف مع تغيّر المناخ وحماية البيئة', 'الحوكمة البحرية وتطوير السياسات', 'ريادة الأعمال الساحلية وتطوير الأعمال', 'مناهج البحث وجمع البيانات وتحليلها', 'توثيق التراث البحري وصونه', 'التنمية المجتمعية والبحث التشاركي', 'نظم المعلومات الجغرافية ورسم خرائط السواحل وإدارة البيانات المكانية', 'مهارات الشباب وتوظيفهم في الصناعات الساحلية']
mod_en = [('ph-chalkboard-teacher', 'Professional & executive courses', 'Practical courses for practitioners, managers and public officials.'), ('ph-presentation-chart', 'Workshops, seminars & conferences', 'Technical workshops and knowledge events on coastal and marine issues.'), ('ph-student', 'Fellowships & internships', 'Research fellowships and internships for young Somali professionals.'), ('ph-buildings', 'Institutional capacity building', 'Tailored programmes to strengthen organisations and public institutions.')]
mod_ar = [('ph-chalkboard-teacher', 'دورات مهنية وتنفيذية', 'دورات عملية للممارسين والمديرين والموظفين العموميين.'), ('ph-presentation-chart', 'ورش عمل وندوات ومؤتمرات', 'ورش فنية وفعاليات معرفية حول القضايا الساحلية والبحرية.'), ('ph-student', 'زمالات وتدريب عملي', 'زمالات بحثية وتدريب عملي للمهنيين الصوماليين الشباب.'), ('ph-buildings', 'بناء القدرات المؤسسية', 'برامج مصممة لتعزيز المنظمات والمؤسسات العامة.')]
page('grp_menuTraining', 'replace_keep_sc',
  wrap(lead('Sustainable coastal development needs qualified professionals, strong institutions and informed communities. Our training and capacity-building programmes cover the technical, academic, economic and institutional sides of coastal and marine development.')
       + sec(head('Training areas', 'Twelve areas of expertise'), chips(tr_en))
       + sec(head('How we train', 'Training modalities', 'Supported by appropriate curricula, qualified trainers, participant assessments, attendance records, satisfaction surveys and post-training evaluations.'), cards(mod_en, cols=4))),
  wrap(lead('تحتاج التنمية الساحلية المستدامة إلى مهنيين مؤهلين ومؤسسات قوية ومجتمعات واعية. تغطي برامجنا في التدريب وبناء القدرات الجوانب الفنية والأكاديمية والاقتصادية والمؤسسية للتنمية الساحلية والبحرية.')
       + sec(head('مجالات التدريب', 'اثنا عشر مجالًا من الخبرة'), chips(tr_ar))
       + sec(head('كيف ندرّب', 'أساليب التدريب', 'مدعومة بمناهج مناسبة ومدرّبين مؤهلين وتقييمات للمشاركين وسجلات حضور واستبيانات رضا وتقييمات لاحقة.'), cards(mod_ar, cols=4))))

# ===================================================================== KNOWLEDGE (replace)
ko_en = ['Coastal and marine research reports', 'Blue Economy policy briefs', 'Academic and scientific publications', 'Somali maritime history research papers', 'Coastal environmental assessments', 'Fisheries and marine resource studies', 'Investment opportunity assessments', 'Historical archives, maps and documentation', 'Digital research libraries', 'National and regional research conferences', 'Coastal community socioeconomic assessments', 'Marine and coastal GIS datasets']
ko_ar = ['تقارير البحوث الساحلية والبحرية', 'موجزات سياسات الاقتصاد الأزرق', 'منشورات أكاديمية وعلمية', 'أوراق بحثية في التاريخ البحري الصومالي', 'تقييمات بيئية ساحلية', 'دراسات المصايد والموارد البحرية', 'تقييمات فرص الاستثمار', 'أرشيف وخرائط ووثائق تاريخية', 'مكتبات بحثية رقمية', 'مؤتمرات بحثية وطنية وإقليمية', 'تقييمات اجتماعية واقتصادية للمجتمعات الساحلية', 'بيانات جغرافية بحرية وساحلية']
hub_en = [('ph-flask', 'Scientific research findings', ''), ('ph-scroll', 'Historical documents & maritime archives', ''), ('ph-map-trifold', 'Coastal and marine maps', ''), ('ph-plant', 'Environmental & climate information', ''), ('ph-anchor', 'Fisheries & Blue Economy research', ''), ('ph-file-text', 'Policy briefs & technical publications', ''), ('ph-chart-line-up', 'Coastal development indicators', ''), ('ph-book-open-text', 'Research & educational resources', '')]
hub_ar = [('ph-flask', 'نتائج البحث العلمي', ''), ('ph-scroll', 'الوثائق التاريخية والأرشيف البحري', ''), ('ph-map-trifold', 'الخرائط الساحلية والبحرية', ''), ('ph-plant', 'المعلومات البيئية والمناخية', ''), ('ph-anchor', 'بحوث المصايد والاقتصاد الأزرق', ''), ('ph-file-text', 'موجزات السياسات والمنشورات الفنية', ''), ('ph-chart-line-up', 'مؤشرات التنمية الساحلية', ''), ('ph-book-open-text', 'الموارد البحثية والتعليمية', '')]
page('grp_menuKnow', 'replace',
  wrap(lead('We produce and share knowledge through scientific research, policy analysis, historical documentation and professional knowledge exchange.')
       + sec(head('Research & publications', 'What we publish'), chips(ko_en))
       + sec(head('11.1 Knowledge hub', 'Somali Coastal and Maritime Knowledge Hub', 'A specialized, organized information resource we are progressively building.'), cards(hub_en, cols=4))
       + band('All publications follow sound methodologies, editorial standards, technical review and scientific integrity, and clearly identify authors, methods, affiliations, sources and dates.', 'coast-mogadishu-old-port.webp')
       + cta('Browse our publications', 'Articles, books and long-form studies from the Institute.', 'Publications →', 'publications')),
  wrap(lead('ننتج المعرفة ونتبادلها عبر البحث العلمي وتحليل السياسات والتوثيق التاريخي وتبادل الخبرات المهنية.')
       + sec(head('البحوث والمنشورات', 'ما الذي ننشره'), chips(ko_ar))
       + sec(head('11.1 مركز المعرفة', 'مركز المعرفة الساحلية والبحرية الصومالية', 'مورد معلوماتي متخصص ومنظم نبنيه تدريجيًا.'), cards(hub_ar, cols=4))
       + band('تتبع جميع منشوراتنا منهجيات سليمة ومعايير تحرير ومراجعة فنية ونزاهة علمية، وتحدّد بوضوح المؤلفين والمناهج والانتماءات والمصادر والتواريخ.', 'coast-mogadishu-old-port.webp')
       + cta('تصفّح منشوراتنا', 'مقالات وكتب ودراسات مطوّلة من المعهد.', 'المنشورات ←', 'publications')))

# ===================================================================== WORK APPROACH (replace)
meth_en = [('ph-flask', 'Evidence-based research', 'Reliable scientific, historical, economic and policy evidence for informed decisions.'), ('ph-columns', 'Interdisciplinary knowledge', 'Marine science, economics, environment, history, governance and social research together.'), ('ph-users-three', 'Community participation', 'Coastal communities as contributors of research, traditional knowledge and solutions.'), ('ph-scales', 'Policy-oriented solutions', 'Findings turned into practical recommendations for policymakers and institutions.'), ('ph-lightbulb', 'Innovation and practical application', 'Technology, research innovation, investment and sustainable economic solutions.'), ('ph-handshake', 'Partnerships and results', 'Collaboration with measurable outcomes, accountability and continuous learning.')]
meth_ar = [('ph-flask', 'بحث قائم على الأدلة', 'أدلة علمية وتاريخية واقتصادية وسياساتية موثوقة لقرارات مستنيرة.'), ('ph-columns', 'معرفة متعددة التخصصات', 'العلوم البحرية والاقتصاد والبيئة والتاريخ والحوكمة والبحث الاجتماعي معًا.'), ('ph-users-three', 'المشاركة المجتمعية', 'المجتمعات الساحلية شريكة في البحث والمعارف التقليدية والحلول.'), ('ph-scales', 'حلول موجّهة للسياسات', 'تحويل النتائج إلى توصيات عملية لصنّاع القرار والمؤسسات.'), ('ph-lightbulb', 'الابتكار والتطبيق العملي', 'التكنولوجيا والابتكار البحثي والاستثمار والحلول الاقتصادية المستدامة.'), ('ph-handshake', 'الشراكات والنتائج', 'تعاون بنتائج قابلة للقياس ومساءلة وتعلّم مستمر.')]
tri_en = [('ph-graduation-cap', 'Academia', 'Universities, research institutions, scholars and technical experts generate reliable knowledge, promote innovation, strengthen education and develop evidence-based solutions.'), ('ph-buildings', 'The development sector', 'Government, NGOs, international organizations, development partners and the private sector translate research into policies, programmes and reforms.'), ('ph-users-three', 'Local communities', 'Essential partners who bring participation, local knowledge, skills and entrepreneurship, so programmes respond to people’s needs.')]
tri_ar = [('ph-graduation-cap', 'الأوساط الأكاديمية', 'الجامعات ومؤسسات البحث والباحثون والخبراء يولّدون معرفة موثوقة ويعزّزون الابتكار والتعليم والحلول القائمة على الأدلة.'), ('ph-buildings', 'قطاع التنمية', 'الحكومة والمنظمات والهيئات الدولية وشركاء التنمية والقطاع الخاص يحوّلون البحث إلى سياسات وبرامج وإصلاحات.'), ('ph-users-three', 'المجتمعات المحلية', 'شركاء أساسيون يقدّمون المشاركة والمعرفة المحلية والمهارات وريادة الأعمال لتستجيب البرامج لاحتياجات الناس.')]
page('approach', 'replace',
  wrap(lead('An integrated research and development approach built on six principles, and a tripartite model that bridges the gap between research, policy and practice.')
       + sec(head('12.1 Institutional methodology', 'Six guiding principles'), cards(meth_en, cols=3, numbered=True))
       + sec(head('12.2 Tripartite development model', 'Three pillars, one current', 'Academia, the development sector and local communities work together as equal partners.'), cards(tri_en, cols=3))
       + band('By connecting these three pillars, NIKON Institute bridges the gap between research, policy and practice.', 'coast-central-headland.webp')),
  wrap(lead('نهج متكامل للبحث والتنمية يقوم على ستة مبادئ، ونموذج ثلاثي يردم الفجوة بين البحث والسياسات والممارسة.')
       + sec(head('12.1 المنهجية المؤسسية', 'ستة مبادئ توجيهية'), cards(meth_ar, cols=3, numbered=True))
       + sec(head('12.2 النموذج التنموي الثلاثي', 'ثلاث ركائز وتيار واحد', 'تعمل الأوساط الأكاديمية وقطاع التنمية والمجتمعات المحلية معًا شركاءَ متساوين.'), cards(tri_ar, cols=3))
       + band('بربط هذه الركائز الثلاث، يردم معهد نيكون الفجوة بين البحث والسياسات والممارسة.', 'coast-central-headland.webp')))

# ===================================================================== STRATEGIC PARTNERSHIPS (replace, keep form)
sp_en = ['Federal and Federal Member State government institutions', 'Ministries of fisheries, environment, ports, planning, education and natural resources', 'Somali and international universities', 'Marine science and oceanographic research institutions', 'International development organizations and donor agencies', 'United Nations agencies and multilateral institutions', 'Regional organizations and Indian Ocean research networks', 'Private-sector investors and maritime industries', 'Fishing associations and coastal community organizations', 'Historical, archaeological and cultural research institutions', 'Regional and international climate research organizations', 'GIS and marine data management institutions']
sp_ar = ['المؤسسات الحكومية الفيدرالية وفي الولايات الأعضاء', 'وزارات المصايد والبيئة والموانئ والتخطيط والتعليم والموارد الطبيعية', 'الجامعات الصومالية والدولية', 'مؤسسات علوم البحار وبحوث المحيطات', 'منظمات التنمية الدولية والجهات المانحة', 'وكالات الأمم المتحدة والمؤسسات متعددة الأطراف', 'المنظمات الإقليمية وشبكات بحوث المحيط الهندي', 'المستثمرون من القطاع الخاص والصناعات البحرية', 'جمعيات الصيادين ومنظمات المجتمعات الساحلية', 'مؤسسات البحث التاريخي والأثري والثقافي', 'منظمات بحوث المناخ الإقليمية والدولية', 'مؤسسات نظم المعلومات الجغرافية وإدارة البيانات البحرية']
foc_en = [('ph-flask', 'Joint research', ''), ('ph-wrench', 'Technical assistance', ''), ('ph-graduation-cap', 'Capacity building', ''), ('ph-chats-circle', 'Policy dialogue', ''), ('ph-coins', 'Research funding', ''), ('ph-lightbulb', 'Innovation & academic exchange', '')]
foc_ar = [('ph-flask', 'البحث المشترك', ''), ('ph-wrench', 'المساعدة الفنية', ''), ('ph-graduation-cap', 'بناء القدرات', ''), ('ph-chats-circle', 'الحوار السياساتي', ''), ('ph-coins', 'تمويل البحث', ''), ('ph-lightbulb', 'الابتكار والتبادل الأكاديمي', '')]
page('strategic', 'replace_keep_sc',
  wrap(lead('We seek strategic partnerships with national, regional and international institutions, formalized through memoranda of understanding, partnership agreements, joint research arrangements and project-specific cooperation frameworks.')
       + sec(head('Who we work with', 'Potential collaboration partners'), chips(sp_en))
       + sec(head('Partnership focus', 'What we do together'), cards(foc_en, cols=3))
       + '<div class="np-sec">' + head('Get in touch', 'Propose a partnership') + '</div>'),
  wrap(lead('نسعى إلى شراكات استراتيجية مع مؤسسات وطنية وإقليمية ودولية، تُضفى عليها الصفة الرسمية عبر مذكرات تفاهم واتفاقيات شراكة وترتيبات بحث مشترك وأطر تعاون خاصة بالمشاريع.')
       + sec(head('مع من نعمل', 'شركاء التعاون المحتملون'), chips(sp_ar))
       + sec(head('محاور الشراكة', 'ما نقوم به معًا'), cards(foc_ar, cols=3))
       + '<div class="np-sec">' + head('تواصل معنا', 'اقترح شراكة') + '</div>'))

# ===================================================================== DEVELOPMENT PARTNERS -> sector stakeholders (replace, keep form)
stake = [('stake1', 'https://cocsomalia.org/', 'Centre for Ocean & Climate Solutions'),
 ('stake2', 'https://ibei-eastafrica.org/', 'Institute for Blue Economy & Innovation – East Africa (IBEI)'),
 ('stake3', 'https://seba.org.so/', 'SEBA'),
 ('stake4', 'https://fisherysolutionscenter.edf.org/', 'EDF Fishery Solutions Center'),
 ('stake5', 'https://sonafo.org/about-us/', 'Somali Nature Foundation (SONAFO)'),
 ('stake6', 'https://marcod.org/our-team/', 'MARCOD'),
 ('stake7', 'https://www.aecbed.org/', 'AECBED'),
 ('stake8', 'https://iucn.org/', 'IUCN'),
 ('stake9', 'https://www.thegef.org/', 'Global Environment Facility (GEF)'),
 ('stake10', 'https://www.gbif.org/', 'GBIF'),
 ('stake11', 'https://www.worldwildlife.org/', 'WWF'),
 ('stake12', 'https://www.fao.org/home/en', 'FAO'),
 ('stake13', 'https://fisheries.gov.so/', 'Ministry of Fisheries & Blue Economy, Somalia'),
 ('stake14', 'https://repository.kmfri.go.ke/', 'KMFRI Repository')]
stake_ar_names = {'Centre for Ocean & Climate Solutions': 'مركز حلول المحيطات والمناخ', 'Somali Nature Foundation (SONAFO)': 'مؤسسة الطبيعة الصومالية (SONAFO)', 'Institute for Blue Economy & Innovation – East Africa (IBEI)': 'معهد الاقتصاد الأزرق والابتكار – شرق أفريقيا', 'Global Environment Facility (GEF)': 'مرفق البيئة العالمية', 'WWF': 'الصندوق العالمي للطبيعة', 'FAO': 'منظمة الأغذية والزراعة (فاو)', 'Ministry of Fisheries & Blue Economy, Somalia': 'وزارة الثروة السمكية والاقتصاد الأزرق، الصومال', 'IUCN': 'الاتحاد الدولي لحفظ الطبيعة', 'EDF Fishery Solutions Center': 'مركز حلول المصايد (EDF)', 'KMFRI Repository': 'مستودع معهد كينيا للبحوث البحرية والسمكية'}
stake_ar = [(a, b, stake_ar_names.get(c, c)) for a, b, c in stake]
page('devPartners', 'replace_keep_sc',
  wrap(lead('The institutions, networks and agencies that shape Somalia’s coastal, marine and Blue Economy sector, and with whom we share knowledge and purpose.')
       + sec(head('Our sector stakeholders', 'The Blue Economy ecosystem'), logos(stake))
       + '<div class="np-sec">' + head('Partner with us', 'Become a development partner') + '</div>'),
  wrap(lead('المؤسسات والشبكات والوكالات التي تشكّل قطاع السواحل والبيئة البحرية والاقتصاد الأزرق في الصومال، ونتقاسم معها المعرفة والغاية.')
       + sec(head('أصحاب المصلحة في قطاعنا', 'منظومة الاقتصاد الأزرق'), logos(stake_ar))
       + '<div class="np-sec">' + head('شاركنا', 'كن شريكًا في التنمية') + '</div>'))

# ===================================================================== EVENTS: calendar (append)
cal_en = [('Jun', '8', 'World Oceans Day', 'Celebrating the oceans and their protection: ocean conservation, sustainable fisheries, marine biodiversity and Somalia’s Blue Economy potential.'),
 ('Jul', '25', 'African Day of Seas and Oceans', 'Africa’s maritime resources: maritime governance, regional cooperation, ocean-based trade and sustainable Blue Economy development.'),
 ('Aug', '1', 'Marine Protected Areas Day', 'Protecting marine ecosystems and biodiversity, and promoting marine protected areas and sustainable coastal management in Somalia.'),
 ('Sep', '3rd Sat', 'International Coastal Cleanup Day', 'Community beach cleanups, environmental awareness campaigns and action against marine pollution.'),
 ('Sep', 'Last Thu', 'World Maritime Day', 'Safe, secure and environmentally responsible shipping: maritime safety, port development, shipping and security.'),
 ('Sep', 'Varies', 'Africa Blue Economy Week', 'A regional platform for governments, researchers, businesses and partners on fisheries, investment and marine resource management.')]
cal_ar = [('يونيو', '8', 'اليوم العالمي للمحيطات', 'الاحتفاء بالمحيطات وحمايتها: حفظ المحيطات والمصايد المستدامة والتنوع البيولوجي البحري وإمكانات الاقتصاد الأزرق في الصومال.'),
 ('يوليو', '25', 'اليوم الأفريقي للبحار والمحيطات', 'موارد أفريقيا البحرية: الحوكمة البحرية والتعاون الإقليمي والتجارة البحرية والتنمية المستدامة للاقتصاد الأزرق.'),
 ('أغسطس', '1', 'يوم المناطق البحرية المحمية', 'حماية النظم البيئية البحرية والتنوع البيولوجي، وتعزيز المناطق البحرية المحمية والإدارة الساحلية المستدامة في الصومال.'),
 ('سبتمبر', 'السبت الثالث', 'اليوم الدولي لتنظيف السواحل', 'حملات مجتمعية لتنظيف الشواطئ والتوعية البيئية ومواجهة التلوث البحري.'),
 ('سبتمبر', 'آخر خميس', 'اليوم البحري العالمي', 'نقل بحري آمن ومسؤول بيئيًا: السلامة البحرية وتطوير الموانئ والشحن والأمن البحري.'),
 ('سبتمبر', 'متغيّر', 'أسبوع الاقتصاد الأزرق الأفريقي', 'منصة إقليمية للحكومات والباحثين وقطاع الأعمال والشركاء حول المصايد والاستثمار وإدارة الموارد البحرية.')]
page('events', 'append_cal',
  sec(head('Calendar of remarkable days', 'Days we mark every year', 'International and regional observance days that align with our work in research, environmental protection, maritime development and the sustainable management of coastal and marine resources.'), calendar(cal_en, 'en')),
  sec(head('تقويم الأيام البارزة', 'أيام نحييها كل عام', 'أيام دولية وإقليمية تتوافق مع عملنا في البحث وحماية البيئة والتنمية البحرية والإدارة المستدامة للموارد الساحلية والبحرية.'), calendar(cal_ar, 'ar')))

json.dump(P, open('/tmp/pages3.json', 'w'), ensure_ascii=False)
print({k: (v['mode'], len(v['en']), len(v['ar'])) for k, v in P.items()})
