# Poziția Express Checkout · 1.1.51

Data: 1 decembrie 2026.

Problema a fost reprodusă pe live, după verificarea normală a e-mailului în Zion Email Guard 0.7.1: zona Apple Pay / Google Pay și separatorul „Sau continuă mai jos” erau ultimul copil al formularului. În editor, blocul expres era deja primul. WooCommerce completează zona expres la inițializarea clientului, astfel încât simpla reordonare în editor nu acoperă containerul observat pe live.

Corecția este de prezentare, în `themes/zion-theme/assets/src/zion.css`, cu stylesheet-ul minificat generat prin build. Formularul Zion folosește un flux flex vertical: contactul are prioritatea -2, blocul expres salvat sau containerul direct care găzduiește componenta expres are prioritatea -1, iar restul păstrează ordinea nativă. Verificarea Zion Guard rămâne în secțiunea de contact, deasupra portofelelor. Separatorul nativ este păstrat, deoarece acum urmează adresa și restul formularului.

Nu se mută noduri DOM sau iframe-uri Stripe și nu există un observator JavaScript care să le recreeze. Nu se modifică validarea e-mailului, proof-urile, Store API, gateway-urile, cardurile, sumele, livrarea ori taxele. Zion Core primește numai versiunea sincronizată 1.1.51.

`reading-flow: flex-visual` aliniază ordinea secvențială a focusului cu ordinea vizuală în browserele care implementează proprietatea. În browserele fără această facilitate, se păstrează ordinea de focus a DOM-ului nativ; nu este introdus un `tabindex` pozitiv sau un mecanism de interceptare a tastaturii. Verificările automate sunt în Chromium; nu reprezintă o certificare Safari/Firefox.

Referințe: [blocurile WooCommerce](https://developer.woocommerce.com/docs/block-development/reference/block-references/), [formularul Checkout Fields din WooCommerce 11.3.1](https://github.com/woocommerce/woocommerce/blob/11.3.1/plugins/woocommerce/client/blocks/assets/js/blocks/checkout/inner-blocks/checkout-fields-block/frontend.tsx).

## Validare

Build și WPCS trecute. PHPUnit: 61 teste / 436 aserțiuni. Integrare: 279 verificări. Playwright: 24/24 teste trecute, inclusiv cele patru snapshot-uri existente, fără actualizarea lor. Testul real de livrare WooCommerce acoperă și formularul fără metode expres active. Testele noi acoperă cele două structuri DOM, fiecare la 390, 768, 1024 și 1440 px, poziția sub contact, separatorul înaintea adresei, secvența Tab și lipsa overflow-ului. Datele sunt sintetice și fixture-urile rulează exclusiv pe instanța locală de teste 8917.

## Livrare și rollback

Înainte de instalare, componentele 1.1.50 și hash-urile setărilor/paginilor au fost păstrate într-un backup privat în afara document root. Se compară setările Zion, WooPayments și politica Zion Guard, fără expunerea valorilor în raport. Nu sunt necesare editări ale paginii de checkout sau ale pluginului Guard.

Arhive: `build/zion-theme-1.1.51.zip`, `build/zion-core-1.1.51.zip`. Rollback: reinstalarea componentelor 1.1.50 din backup; baza de date nu necesită restaurare pentru schimbarea de prezentare.


Verificare live după instalare: WordPress 7.1.5, WooCommerce 11.3.1, WooPayments 11.3.0 și Zion Email Guard 0.7.1. Un e-mail de verificare a fost trimis destinatarului autorizat; codul a fost folosit numai în interfața normală și nu a fost stocat. După confirmare, layoutul desktop observat este contact verificat → Express Checkout → adresă. Câmpurile cardului rămân în română, iar Apple Pay și Google Pay sunt afișate.

Inventarul instalat: **169 fișiere**, SHA-256 combinat `45d1aa82e81684b5e9899c909c57aa641c5958301e8684e1779d094c8a324898`. Setările Zion/WooPayments/Zion Guard și conținutul paginilor/headerului coincid cu hash-urile anterioare instalării. Cele patru pagini publice de control răspund cu HTTP 200. Cache-ul a fost invalidat exclusiv pentru site-ul Zion, fără restartarea serviciilor sau golirea globală Redis.


Verificări responsive live finalizate la **390/768/1024/1440 px**: contactul verificat este deasupra zonei expres, iar marginea de jos a acesteia precedă adresa la toate cele patru lățimi. Fără overflow orizontal; consola fără erori în sesiunea verificată. Cu focusul în câmpul e-mail, Tab a trecut direct la iframe-ul Apple Pay, aflat acum imediat dedesubt. Navigarea completă în ordinea vizuală a fost verificată în toate cele opt fixture-uri locale.

Capturi: `build/checkout-express-1.1.51/live/checkout-1440.jpg` și `checkout-390.jpg`. Măsurătorile și rezultatele sunt în același folder, ignorat de Git. Viewportul temporar a fost resetat, terminalul Forge închis, produsul de verificare eliminat și coșul readus la starea inițială goală. Nu au fost completate datele unui card, inițiate plăți sau plasate comenzi. Verificarea afișării și inițializării nu reprezintă o tranzacție reală cu portofelul.
