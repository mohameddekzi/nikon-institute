const {chromium}=require('playwright');
(async()=>{const b=await chromium.launch();const p=await b.newPage();
for(const [s,lang] of [['restoring-somali-maritime-sovereignty','en'],['exploring-somalias-coastline','en'],['exploring-somalias-coastline-ar','ar']]){
 await p.goto('file:///home/claude/art3build/'+s+'.html',{waitUntil:'networkidle'}); await p.evaluate(()=>document.fonts.ready);
 const ft=lang=='ar'?'<div style="font-size:7.5px;width:100%;padding:0 20mm;display:flex;justify-content:space-between;color:#8a93a3;font-family:sans-serif" dir="rtl"><span>معهد نيكون · نيكون مارهب</span><span><span class="pageNumber"></span> / <span class="totalPages"></span></span></div>':'<div style="font-size:7.5px;width:100%;padding:0 20mm;display:flex;justify-content:space-between;color:#8a93a3;font-family:sans-serif"><span>NIKON Institute · NIKON MARHUB</span><span><span class="pageNumber"></span> / <span class="totalPages"></span></span></div>';
 await p.pdf({path:'/home/claude/nikon-site/wordpress/content/art3/nikon-'+s+'.pdf',format:'A4',printBackground:true,displayHeaderFooter:true,headerTemplate:'<span></span>',footerTemplate:ft,preferCSSPageSize:true});
 console.log(s);}
await b.close();})();
