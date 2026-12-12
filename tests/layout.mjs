import {chromium} from 'playwright';
const browser=await chromium.launch({channel:'msedge'});
try {
const page=await browser.newPage();
for(const path of ['/','/services','/services/ac','/book/1','/about','/amc','/commercial','/reviews','/contact']){
 const res=await page.goto('http://127.0.0.1:8000'+path);
 if(!res.ok())throw Error(path+' '+res.status());
 for(const width of [360,390,480,768,1024,1280,1440,1920]){
 await page.setViewportSize({width,height:850});
 if(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth)) throw Error(path+' '+width);
 if(path==='/'&&[390,1280].includes(width))await page.screenshot({path:'preview-'+width+'.png'});
 }
 console.log(path,'passed');
}
}finally{await browser.close()}
