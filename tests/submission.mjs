import {chromium} from 'playwright';
import {spawn,execFileSync} from 'node:child_process';
import {mkdtempSync,writeFileSync} from 'node:fs';
import {join} from 'node:path';
import {tmpdir} from 'node:os';
import assert from 'node:assert/strict';

const db = join(mkdtempSync(join(tmpdir(),'rg-test-')),'test.sqlite');
writeFileSync(db,'');
const env = {...process.env, APP_ENV:'testing', DB_CONNECTION:'sqlite', DB_DATABASE:db,
    DB_URL:'', MAIL_MAILER:'array', SESSION_DRIVER:'database', CACHE_STORE:'database'};
execFileSync('php',['artisan','migrate','--seed'],{env});
const server = spawn('php',['-S','127.0.0.1:8176','../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php'],{env,cwd:'public'});
let browser;
try {
    await new Promise((resolve,reject)=>{
        const timeout=setTimeout(()=>reject(Error('Server startup timed out')),15000);
        server.stderr.on('data',data=>{if(data.toString().includes('started')){clearTimeout(timeout);resolve();}});
        server.on('exit',()=>{clearTimeout(timeout);reject(Error('Server exited'));});
    });
    browser=await chromium.launch({channel:'msedge'});
    const page=await browser.newPage({baseURL:'http://127.0.0.1:8176',viewport:{width:390,height:850}});
    page.setDefaultTimeout(30000);
    page.on('response',res=>{if(res.request().resourceType()==='document')console.log(new URL(res.url()).pathname,res.status())});
    const fill=async values=>{
        for(const [key,value] of Object.entries(values)) await page.locator('[name='+key+']').fill(value);
    };
    const customer={name:'Local Test',mobile:'9000000000'};
    await page.goto('/book/1');
    assert(await page.getByLabel('Visit date').isVisible());
    const csrf = await page.request.post('/enquiries/contact', {form:{name:'Test'}, maxRedirects:0});
    assert.equal(csrf.status(),419);
    assert.equal(csrf.headers()['x-content-type-options'],'nosniff');
    await fill({...customer,pin:'700001',address:'Test address'});
    await page.locator('input[name=slot]:enabled + span').first().click();
    const pendingNotice = page.waitForEvent('console', {
        predicate: message => message.text() === 'Booking loading indicator visible',
        timeout: 10000,
    });
    await page.evaluate(() => {
        const notice = document.querySelector('[data-load-notice]');
        new MutationObserver((mutations, observer) => {
            if (!notice.hidden && document.querySelector('#visit').getAttribute('aria-busy') === 'true') {
                console.log('Booking loading indicator visible');
                observer.disconnect();
            }
        }).observe(notice, {attributes:true, childList:true, subtree:true});
    });
    const bookingRoute = async route => {
        if (route.request().method() === 'POST') await new Promise(resolve => setTimeout(resolve, 1200));
        await route.continue();
    };
    await page.route('**/book/1', bookingRoute);
    await Promise.all([pendingNotice, page.getByRole('button', {name:'Submit request'}).click()]);
    await page.unroute('**/book/1', bookingRoute);
    await page.waitForURL('**/confirmation');
    assert.match(await page.locator('main').innerText(),/RG-[A-Z0-9]{12}/);
    assert(await page.getByRole('heading',{level:1,name:'Test request received'}).isVisible());
    const anonymous = await browser.newPage({baseURL:'http://127.0.0.1:8176'});
    const privatePage = await anonymous.goto('/confirmation');
    assert.equal(privatePage.status(),404);
    assert(await anonymous.getByRole('heading',{name:'Page not found'}).isVisible());
    assert(await anonymous.getByRole('link',{name:'Browse repair services'}).isVisible());
    const unknownService = await anonymous.goto('/services/missing-category');
    assert.equal(unknownService.status(),404);
    assert(await anonymous.getByRole('heading',{name:'Page not found'}).isVisible());
    assert.match(privatePage.headers()['cache-control'],/no-store/);
    await anonymous.close();
    for(const width of [360,390,480,768,1024,1280,1440,1920]){
        await page.setViewportSize({width,height:850});
        assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth));
    }
    for(const route of ['/amc','/commercial','/contact']){
        await page.goto(route);
        assert(await page.getByRole('textbox',{name:'Message'}).isVisible());
        await fill({...customer,message:'Test enquiry'});
        await page.getByText('Send enquiry').click();
        await page.getByText('Enquiry received').waitFor();
    }
    console.log('Isolated booking, confirmation widths and three enquiry forms passed');
} finally {
    await browser?.close();
    if(server.exitCode===null) server.kill();
}
