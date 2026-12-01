import html
def e(s): return html.escape(s, quote=False)
T = {
 'en': dict(board='Board of Directors', board_s='Chair: Dr. Mohamud A. Afrah · 5 board members', pol='Strategic oversight & policy',
   ed='Executive Director', ed_s='Chief Executive Officer',
   lanes=['Shared support', 'Technical line management', 'Specialized hub'],
   cc='Cross-cutting functions', cc_i=[('ph-gear-six','Administration & Finance'),('ph-handshake','Partnerships & Resource Mobilization'),('ph-chart-line-up','Monitoring, Evaluation & Learning'),('ph-megaphone','Communications & Knowledge Management')],
   dr='Technical & research directorates', dr_i=[('ph-waves','Coastal & Marine Research'),('ph-anchor','Blue Economy & Economic Development'),('ph-bank','Governance & Institutional Development'),('ph-plant','Climate & Environmental Sustainability'),('ph-scroll','Maritime History, Heritage & Community Development')],
   hub='NIKON MARHUB', hub_s='Director / Head of Hub', adv='Scientific & Technical Advisory Committee', adv_s='External peer review & technical guidance · advisory, no executive authority',
   div='5 specialized research divisions', div_i=[('ph-fish-simple','Marine Science & Natural Resources'),('ph-boat','Blue Economy & Maritime Development'),('ph-scales','Maritime Governance & Institutions'),('ph-cloud-sun','Climate, Environment & Coastal Resilience'),('ph-columns','Maritime History, Archaeology & Heritage')],
   foot=['Research','Innovation','Impact'], cap='How NIKON Institute is organised', legend=['Reporting line','Advisory link']),
 'ar': dict(board='مجلس الإدارة', board_s='الرئيس: د. محمود عبد الله عفرح · 5 أعضاء', pol='الإشراف الاستراتيجي والسياسات',
   ed='المدير التنفيذي', ed_s='الرئيس التنفيذي',
   lanes=['الدعم المشترك', 'الإدارة الفنية التنفيذية', 'المركز المتخصص'],
   cc='الوظائف المشتركة', cc_i=[('ph-gear-six','الإدارة والمالية'),('ph-handshake','الشراكات وتعبئة الموارد'),('ph-chart-line-up','الرصد والتقييم والتعلّم'),('ph-megaphone','الاتصال وإدارة المعرفة')],
   dr='المديريات الفنية والبحثية', dr_i=[('ph-waves','البحوث الساحلية والبحرية'),('ph-anchor','الاقتصاد الأزرق والتنمية الاقتصادية'),('ph-bank','الحوكمة والتطوير المؤسسي'),('ph-plant','المناخ والاستدامة البيئية'),('ph-scroll','التاريخ البحري والتراث وتنمية المجتمع')],
   hub='مركز نيكون مارهب', hub_s='مدير المركز', adv='اللجنة العلمية والفنية الاستشارية', adv_s='مراجعة علمية خارجية وتوجيه فني · دور استشاري دون صلاحيات تنفيذية',
   div='5 أقسام بحثية متخصصة', div_i=[('ph-fish-simple','العلوم البحرية والموارد الطبيعية'),('ph-boat','الاقتصاد الأزرق والتنمية البحرية'),('ph-scales','الحوكمة البحرية والمؤسسات'),('ph-cloud-sun','المناخ والبيئة والصمود الساحلي'),('ph-columns','التاريخ البحري والآثار والتراث')],
   foot=['البحث','الابتكار','الأثر'], cap='كيف ينتظم معهد نيكون', legend=['خط المساءلة','ارتباط استشاري']),
}
def org(l):
    t = T[l]
    li = lambda items, num=False: '<ul>' + ''.join(f'<li><i class="ph {ic}" aria-hidden="true"></i><span>{(str(i+1)+". ") if num else ""}{e(x)}</span></li>' for i,(ic,x) in enumerate(items)) + '</ul>'
    o = f'<figure class="np-org" aria-label="{e(t["cap"])}">'
    o += '<div class="np-org__top">'
    o += f'<div class="np-org__node np-org__node--board"><i class="ph ph-users-three" aria-hidden="true"></i><strong>{e(t["board"])}</strong><small>{e(t["board_s"])}</small></div>'
    o += f'<div class="np-org__pill">{e(t["pol"])}</div>'
    o += f'<div class="np-org__node np-org__node--ed"><i class="ph ph-user-circle-gear" aria-hidden="true"></i><strong>{e(t["ed"])}</strong><small>{e(t["ed_s"])}</small></div>'
    o += '</div><div class="np-org__cols">'
    o += f'<div class="np-org__col"><span class="np-org__lane">{e(t["lanes"][0])}</span><div class="np-org__box"><h3>{e(t["cc"])}</h3>{li(t["cc_i"])}</div></div>'
    o += f'<div class="np-org__col"><span class="np-org__lane">{e(t["lanes"][1])}</span><div class="np-org__box np-org__box--main"><h3>{e(t["dr"])}</h3>{li(t["dr_i"], True)}</div></div>'
    o += f'<div class="np-org__col np-org__col--hub"><span class="np-org__lane">{e(t["lanes"][2])}</span>'
    o += f'<div class="np-org__node np-org__node--hub"><i class="ph ph-compass" aria-hidden="true"></i><strong>{e(t["hub"])}</strong><small>{e(t["hub_s"])}</small></div>'
    o += f'<div class="np-org__adv"><strong>{e(t["adv"])}</strong><small>{e(t["adv_s"])}</small></div>'
    o += f'<div class="np-org__divs"><h4>{e(t["div"])}</h4><ol>' + ''.join(f'<li><i class="ph {ic}" aria-hidden="true"></i><span>{e(x)}</span></li>' for ic,x in t['div_i']) + '</ol></div>'
    o += '</div></div>'
    o += f'<figcaption class="np-org__foot"><span class="np-org__legend"><b class="np-org__k"></b>{e(t["legend"][0])}<b class="np-org__k np-org__k--adv"></b>{e(t["legend"][1])}</span><span class="np-org__motto">' + '<em>·</em>'.join(e(x) for x in t['foot']) + '</span></figcaption>'
    return o + '</figure>'
if __name__ == '__main__':
    import json; json.dump({'en': org('en'), 'ar': org('ar')}, open('/tmp/org.json','w'), ensure_ascii=False); print(len(org('en')))
