import assert from 'node:assert/strict';
import {chromium} from 'playwright';

const browser = await chromium.launch({channel:'msedge'});
try {
    const page = await browser.newPage({viewport:{width:360,height:800}});
    page.setDefaultTimeout(5000);
    await page.goto('http://127.0.0.1:8000');
    const slider = page.locator('#home-service-track');
    await page.waitForSelector('#home-service-track.slick-initialized');
    assert.equal(await slider.locator('.appliance__details').first().evaluate(el => getComputedStyle(el).textAlign), 'center');
    await page.getByRole('button', {name:'Next services'}).click();
    await page.waitForSelector('#home-service-track .slick-current[data-slick-index="1"]');
    await page.waitForFunction(() => !document.querySelector('#home-service-track').slick.animating);
    await page.getByRole('button', {name:'Previous services'}).click();
    await page.waitForSelector('#home-service-track .slick-current[data-slick-index="0"]');
    assert.equal(await slider.locator('.appliance').count(), 6);
    const toggle = page.getByRole('button',{name:'Menu'});
    await toggle.press('Enter');
    assert.equal(await page.locator('#menu a:focus').count(),1);
    await page.keyboard.press('Escape');
    assert.equal(await toggle.getAttribute('aria-expanded'),'false');
    assert(await toggle.evaluate(button=>button===document.activeElement));
    await toggle.click();
    await page.locator('#menu').getByRole('link', {name:'Services', exact:true}).click();
    assert.equal(await page.locator('#menu').isVisible(),false);
    const search = page.getByRole('searchbox');
    await search.fill('unknown appliance');
    assert.match(await page.locator('#results').innerText(),/No match/);
    await search.fill('fridge');
    assert.equal(await page.locator('.appliance:visible').count(),1);
    await search.fill('AC installation');
    await page.locator('.appliance:visible').click();
    await page.getByRole('link',{name:/Book.*AC Installation/}).click();
    await page.locator('#visit').waitFor();
    await page.locator('input[name=slot]:enabled + span').first().click();
    assert.equal(await page.locator('input[name=slot]:checked').count(),1);
    assert.equal(await page.locator('#visit').evaluate(form=>form.checkValidity()),false);
    console.log('Mobile menu, search, navigation, time selection and required fields passed');
} finally {
    await browser.close();
}
