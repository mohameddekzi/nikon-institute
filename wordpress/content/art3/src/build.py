import json,re,os,html
T='/home/claude/wp-build/nikon-institute/assets'
C='/home/claude/nikon-site/wordpress/content'
css=open(T+'/css/site.css').read()
faces='\n'.join(m.group(0).replace('../fonts/','file://'+T+'/fonts/') for m in re.finditer(r'@font-face\s*\{[^}]*\}',css) if 'Phosphor' not in m.group(0))
logo=open('/home/claude/upd/nikon-logo-2026-white.svg').read()
logo=re.sub(r'<\?xml[^>]*>','',logo)
rest=json.load(open(C+'/art2/art2.json'))['html']
exp=json.load(open(C+'/kn2/kn2.json'))['article']
media={'gismap':'file:///home/claude/art3build/gis.jpg'}
for i in range(1,7): media['art%d'%i]='file:///home/claude/art3build/z%d.jpg'%i
def fill(h): return re.sub(r'\{\{media:(\w+)\}\}',lambda m:media[m.group(1)],h).replace(' loading="lazy"','')
BASE=r'''
@page{size:A4;margin:22mm 20mm 22mm 20mm}
@page :first{margin:0}
*{box-sizing:border-box}
html{-webkit-print-color-adjust:exact;print-color-adjust:exact}
body{margin:0;font-family:"Albert Sans","IBM Plex Sans Arabic",sans-serif;color:#1f2a3a;font-size:10.6pt;line-height:1.62}
[dir=rtl] body,body[dir=rtl]{font-family:"IBM Plex Sans Arabic","Albert Sans",sans-serif;font-size:11pt;line-height:1.85}
.cover{height:297mm;width:210mm;position:relative;background:#0F2A55;color:#fff;overflow:hidden;page-break-after:always}
.cover__photo{position:absolute;left:0;right:0;bottom:0;height:46%;background-size:cover;background-position:center}
.cover__photo:after{content:"";position:absolute;inset:0;background:linear-gradient(#0F2A55 0%,rgba(15,42,85,.15) 30%,rgba(15,42,85,0) 60%)}
.cover__in{position:relative;padding:24mm 22mm 0}
.cover__logo svg{height:20mm;width:auto}
.cover__rule{width:22mm;height:3px;background:#D4A437;margin:20mm 0 7mm}
.cover__eye{font-size:9pt;letter-spacing:.18em;text-transform:uppercase;color:#E9C977;font-weight:600}
[dir=rtl] .cover__eye{letter-spacing:0}
.cover h1{font-family:Newsreader,"Noto Naskh Arabic",Georgia,serif;font-weight:500;font-size:29pt;line-height:1.14;margin:5mm 0 7mm;max-width:160mm}
[dir=rtl] .cover h1{font-family:"Noto Naskh Arabic",serif;font-size:27pt;line-height:1.45}
.cover__sub{font-size:11pt;color:#d5ddeb;max-width:150mm;margin:0 0 9mm}
.cover__by{font-size:10.5pt;color:#fff}.cover__by span{display:block;color:#b9c4d8;font-size:9pt}
.cover__foot{position:absolute;left:22mm;right:22mm;bottom:12mm;display:flex;justify-content:space-between;font-size:8.5pt;color:#fff;z-index:2;text-shadow:0 1px 3px rgba(0,0,0,.5)}
h2{font-family:Newsreader,"Noto Naskh Arabic",Georgia,serif;font-weight:500;color:#0F2A55;font-size:17pt;line-height:1.25;margin:9mm 0 3mm;page-break-after:avoid;break-after:avoid}
h2:before{content:"";display:block;width:12mm;height:2px;background:#D4A437;margin-bottom:3mm}
[dir=rtl] h2{font-family:"Noto Naskh Arabic",serif;font-weight:600}
h3{font-size:11.5pt;color:#0F2A55;margin:6mm 0 2mm;break-after:avoid}
h4{font-size:10.6pt;color:#8A6516;margin:5mm 0 1.5mm;break-after:avoid}
p{margin:0 0 3.2mm;text-align:justify;hyphens:auto}
[dir=rtl] p{text-align:justify}
ul,ol{margin:0 0 3.5mm;padding-inline-start:6mm}li{margin:0 0 1.4mm}
strong{color:#0F2A55}
figure{margin:5mm 0 6mm;break-inside:avoid}figure img{width:100%;max-height:78mm;object-fit:cover;border-radius:2mm;display:block}
.ni-afig--wide img{max-height:150mm;object-fit:contain;background:#F5EDDF}
figcaption{font-size:8.6pt;color:#6b7587;margin-top:1.8mm}
blockquote{margin:6mm 0;padding:5mm 7mm;background:#F9F3E8;border-inline-start:3px solid #D4A437;font-family:Newsreader,"Noto Naskh Arabic",serif;font-size:13pt;color:#0F2A55;break-inside:avoid}
blockquote p{margin:0;text-align:start}
table{width:100%;border-collapse:collapse;margin:4mm 0 6mm;font-size:8.8pt;line-height:1.45;break-inside:auto}
th{background:#0F2A55;color:#fff;text-align:start;padding:2.2mm 2.6mm;font-weight:600}
td{padding:2.2mm 2.6mm;border-bottom:1px solid #e3dccd;vertical-align:top}tr:nth-child(even) td{background:#FBF8F2}
tr{break-inside:avoid}
.ni-pubmeta{display:grid;grid-template-columns:1fr 1fr;gap:0;margin:0 0 7mm;border:1px solid #e3dccd;border-radius:2mm;overflow:hidden}
.ni-pubmeta div{padding:2.6mm 3.4mm;border-bottom:1px solid #eee5d4}
.ni-pubmeta dt{font-size:7.6pt;text-transform:uppercase;letter-spacing:.1em;color:#8A6516;font-weight:600}
.ni-pubmeta dd{margin:.6mm 0 0;font-size:9.4pt;color:#0F2A55}
.ni-src,.refs p{font-size:8.8pt}
a{color:#0F2A55;text-decoration:none}
.endnote{margin-top:4mm;padding-top:2.5mm;break-before:avoid;border-top:1px solid #e3dccd;font-size:8.6pt;color:#6b7587}
'''
def doc(lang,eye,title,sub,author,role,date,photo,body,endnote):
    d='rtl' if lang=='ar' else 'ltr'
    return f'''<!doctype html><html lang="{lang}" dir="{d}"><head><meta charset="utf-8"><style>{faces}{BASE}</style></head><body dir="{d}">
<section class="cover"><div class="cover__photo" style="background-image:url('{photo}')"></div><div class="cover__in">
<div class="cover__logo">{logo}</div><div class="cover__rule"></div><div class="cover__eye">{eye}</div>
<h1>{html.escape(title)}</h1><p class="cover__sub">{html.escape(sub)}</p>
<div class="cover__by">{html.escape(author)}<span>{html.escape(role)}</span></div></div>
<div class="cover__foot"><span>nikoninstitute.org</span><span>{date}</span></div></section>
<main>{body}<p class="endnote">{endnote}</p></main></body></html>'''
img='file:///home/claude/art3build/'
items=[
 ('restoring-somali-maritime-sovereignty','en','NIKON MARHUB · Policy Brief NIKON/PB/2026/001',
  'Restoring Somali Maritime Sovereignty: Implications of the 2026 UN Security Council Decision for Maritime Governance and the Blue Economy',
  'What UN Security Council Resolution 2839 (2026) means for Somalia’s territorial waters, maritime governance and Blue Economy.',
  'Dr. Mohamud A. Afrah','NIKON Institute · NIKON MARHUB','December 2026',img+'coast-central-port-peninsula.jpg',rest,
  '© 2026 NIKON Institute · NIKON Marine and Maritime Research Hub (NIKON MARHUB). Mogadishu, Somalia · nikoninstitute.org'),
 ('exploring-somalias-coastline','en','NIKON MARHUB · Research Article',
  'Exploring Somalia’s Coastline: From Zeila to Ras Kamboni',
  'Six connected research zones along the Somali coast, from the Djibouti border to the Kenya border.',
  '{AUTH_EN}','{ROLE_EN}','{DATE_EN}',img+'hero-slide-spit.jpg',fill(exp['en']),
  '© 2026 NIKON Institute · NIKON Marine and Maritime Research Hub (NIKON MARHUB). Mogadishu, Somalia · nikoninstitute.org'),
 ('exploring-somalias-coastline-ar','ar','مركز نيكون مارهب · مقال بحثي',
  'استكشاف ساحل الصومال: من زيلع إلى رأس كامبوني',
  'ست مناطق بحثية مترابطة على امتداد الساحل الصومالي، من حدود جيبوتي إلى حدود كينيا.',
  '{AUTH_AR}','{ROLE_AR}','{DATE_AR}',img+'hero-slide-spit.jpg',fill(exp['ar']),
  '© 2026 معهد نيكون · مركز نيكون للبحوث البحرية والملاحية (نيكون مارهب). مقديشو، الصومال · nikoninstitute.org'),
]
json.dump(items,open('items.json','w'),ensure_ascii=False)
rep={'{AUTH_EN}':'NIKON Institute','{ROLE_EN}':'NIKON Marine and Maritime Research Hub (NIKON MARHUB)','{DATE_EN}':'December 2026',
     '{AUTH_AR}':'معهد نيكون','{ROLE_AR}':'مركز نيكون للبحوث البحرية والملاحية (نيكون مارهب)','{DATE_AR}':'ديسمبر 2026'}
for it in items:
    it=[rep.get(x,x) if isinstance(x,str) else x for x in it]
    slug,lang,eye,title,sub,au,role,date,photo,body,end=it
    open(slug+'.html','w').write(doc(lang,eye,title,sub,au,role,date,photo,body,end))
