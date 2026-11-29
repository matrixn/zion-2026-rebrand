import { test, expect } from '@playwright/test';

for (const locale of ['ro', 'en', 'fr']) {
  test(`wallet compatibility preserves card localization and provider configuration for ${locale}`, async ({ page, baseURL }) => {
    expect(new URL(baseURL).hostname).toMatch(/^(localhost|127\.0\.0\.1)$/);
    expect(new URL(baseURL).port).toBe('8917');
    const params = { stripe: { locale, publishableKey: 'synthetic-test-key', accountId: 'synthetic-account' }, enabled_methods: ['payment_request'], checkout: { currency_code: 'ron', needs_shipping: true }, nonce: { store_api_nonce: 'synthetic-nonce' } };
    await page.route('**/wallet-locale-fixture', route => route.fulfill({ contentType: 'text/html', body: `<!doctype html><html lang="ro"><head><script>window.wcpayExpressCheckoutParams=${JSON.stringify(params)};window.wcpayConfig={locale:'ro',isPaymentRequestEnabled:true};window.walletReference=window.wcpayExpressCheckoutParams;</script><script src="/wp-content/themes/zion-theme/assets/blocks/wallet-locale.js"></script></head><body><main>Wallet configuration fixture</main></body></html>` }));
    await page.goto('/wallet-locale-fixture');
    const actual = await page.evaluate(() => ({ params: window.wcpayExpressCheckoutParams, card: window.wcpayConfig, sameObject: window.walletReference === window.wcpayExpressCheckoutParams }));
    expect(actual.params).toEqual({ ...params, stripe: { ...params.stripe, locale: locale === 'ro' ? 'en' : locale } });
    expect(actual.card).toEqual({ locale: 'ro', isPaymentRequestEnabled: true });
    expect(actual.sameObject).toBe(true);
  });
}

test('wallet compatibility safely ignores absent or incomplete provider data', async ({ page, baseURL }) => {
  expect(new URL(baseURL).port).toBe('8917');
  const errors = [];
  page.on('pageerror', error => errors.push(error.message));
  await page.route('**/wallet-locale-fixture', route => route.fulfill({ contentType: 'text/html', body: '<!doctype html><html><head><script src="/wp-content/themes/zion-theme/assets/blocks/wallet-locale.js"></script><script>window.wcpayExpressCheckoutParams={enabled_methods:["payment_request"]};</script><script src="/wp-content/themes/zion-theme/assets/blocks/wallet-locale.js"></script></head><body><main>No provider credentials</main></body></html>' }));
  await page.goto('/wallet-locale-fixture');
  expect(errors).toEqual([]);
  expect(await page.evaluate(() => window.wcpayExpressCheckoutParams)).toEqual({ enabled_methods: ['payment_request'] });
});
