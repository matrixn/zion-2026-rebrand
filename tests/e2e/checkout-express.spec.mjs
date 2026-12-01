import { test, expect } from '@playwright/test';

for (const layout of ['native', 'hydrated']) {
  for (const width of [390, 768, 1024, 1440]) {
    test(`express checkout follows verified contact with ${layout} markup at ${width}px`, async ({ page, baseURL }) => {
      expect(new URL(baseURL).port).toBe('8917');
      const errors = [];
      page.on('pageerror', error => errors.push(error.message));
      await page.setViewportSize({ width, height: 1000 });
      const express = `<div ${layout === 'native' ? 'class="wp-block-woocommerce-checkout-express-payment-block"' : ''}><div class="wc-block-components-express-payment wc-block-components-express-payment--checkout"><h2>Finalizare expres</h2><button id="apple">Apple Pay</button><button id="google">Google Pay</button></div><div class="wc-block-components-express-payment-continue-rule">Sau continuă mai jos</div></div>`;
      const contact = '<section class="wp-block-woocommerce-checkout-contact-information-block"><h2>Contact</h2><label>Email<input id="email" type="email" value="fixture@example.test"></label><div class="zeg-contact-verification"><button id="verified">Adresa verificată</button><p role="status">Email verificat</p></div></section>';
      const rest = '<section id="shipping"><h2>Adresă de livrare</h2><label>Adresă<input id="address"></label></section><section><button id="order">Plasează comanda</button></section>';
      await page.route('**/express-layout-fixture', route => route.fulfill({ contentType: 'text/html', body: `<!doctype html><html lang="ro"><head><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="/wp-content/themes/zion-theme/style.css"><link rel="stylesheet" href="/wp-content/themes/zion-theme/assets/dist/zion.css"><style>body{margin:0;padding:16px}main{max-width:780px;margin:auto}section{padding:16px}button,input{max-width:100%;box-sizing:border-box}</style></head><body><main class="zion-checkout"><form class="wc-block-checkout__form">${layout === 'native' ? express + contact + rest : contact + rest + express}</form></main></body></html>` }));
      await page.goto('/express-layout-fixture');
      const position = await page.locator('.wc-block-checkout__form').evaluate(form => {
        const contact = form.querySelector('.zeg-contact-verification').getBoundingClientRect();
        const express = form.querySelector('.wc-block-components-express-payment--checkout').parentElement.getBoundingClientRect();
        const shipping = form.querySelector('#shipping').getBoundingClientRect();
        return { contactBottom: contact.bottom, expressTop: express.top, expressBottom: express.bottom, shippingTop: shipping.top, flow: getComputedStyle(form).readingFlow };
      });
      expect(position.expressTop).toBeGreaterThanOrEqual(position.contactBottom);
      expect(position.shippingTop).toBeGreaterThanOrEqual(position.expressBottom);
      expect(position.flow).toBe('flex-visual');
      await page.locator('#email').focus();
      for (const id of ['verified', 'apple', 'google', 'address', 'order']) {
        await page.keyboard.press('Tab');
        await expect(page.locator('#' + id)).toBeFocused();
      }
      await expect(page.getByRole('status')).toHaveText('Email verificat');
      expect(await page.evaluate(() => document.documentElement.scrollWidth > innerWidth)).toBe(false);
      expect(errors).toEqual([]);
    });
  }
}
