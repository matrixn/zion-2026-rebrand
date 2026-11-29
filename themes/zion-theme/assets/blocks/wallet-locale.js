(() => {
  'use strict';
  const params = window.wcpayExpressCheckoutParams;
  if (params?.stripe?.locale === 'ro') {
    params.stripe.locale = 'en';
  }
})();
