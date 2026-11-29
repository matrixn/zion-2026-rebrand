# Trimui Brick și compatibilitate WooPayments · 1.1.50

Data verificării: 29 noiembrie 2026. Operațiuni autorizate pe zion3d.ro, prin administrarea WordPress și terminalul web Forge. Nu s-au instalat pluginuri suplimentare și nu s-au modificat fișierele WooPayments.

## Produse publicate

| Variantă | Preț | SKU | Produs |
| --- | --- | --- | --- |
| Full Body 10mm | 139 lei | `Z3D-TRIMUI-BRICK-FULLBODY-10MM` | [Pagina publică](https://zion3d.ro/product/trimui-brick-carcasa-spate-full-body-10mm-fara-butoane-spate/) |
| Step Back 10mm/2mm | 139 lei | `Z3D-TRIMUI-BRICK-STEPBACK-10-2MM` | [Pagina publică](https://zion3d.ro/product/trimui-brick-carcasa-spate-step-back-10mm-2mm-relocare-baterie/) |

Produse simple fizice, fără promoție și fără urmărire cantitativă a stocului. Clasificare `zion_shop=3d`, categorii Accesorii console printate 3D / Trimui Brick. Publicarea, prețurile și inventarul sunt administrate de WooCommerce. Nu au fost inventate greutăți sau dimensiuni de transport.

Conținutul folosește componentele existente ale paginii de produs, cu titluri semantice, comparație între variante și CTA WhatsApp. Șase atribute native pentru Full Body, șapte pentru Step Back; compatibilitate, beneficii și FAQ în metadatele Zion Core. Descrierile precizează caracterul aftermarket, variațiile materialului și faptul că nu se vinde consola. Step Back descrie explicit relocarea bateriei și necesitatea verificării montajului.

Full Body are o compoziție principală generată cu instrumentul ImageGen, pe baza fotografiilor reale furnizate, plus patru fotografii originale și o captură CAD în galerie. Imaginea CAD este etichetată ca model tehnic. Brief vizual: fundal antracit/lime, piesa translucidă evidențiată, geometrie fidelă referințelor, titlu Full Body 10 mm și mențiunea că nu este inclusă consola. Textele alternative și explicațiile galeriei sunt salvate în Media.

Step Back este publicat fără fotografii, conform precizării utilizatorului; nu reutilizează imaginile Full Body. Include mesajul „Fotografii ale variantei Step Back în pregătire”. Imaginea de share este fallbackul general al site-ului până la furnizarea fotografiilor proprii.

## Ordine nativă

`menu_order` WooCommerce: Tesla -30, Full Body -20, Step Back -10. Selecția de șase produse 3D de pe homepage folosește acum blocul existent `zion/products-by-shop` cu `orderBy="menu_order"`. Textul „cele mai noi” a fost ajustat la o selecție editorială. Pagina front-end existentă folosește pattern-ul temei; nu a fost necesară rescrierea paginii salvate în baza de date.

În Zion Control Center → Magazin 3D, sortarea implicită este Ordine manuală. Setarea Software și sortările explicite ale vizitatorilor nu au fost schimbate. Sortarea Ajax după preț a fost verificată efectiv.

Normalizarea și interogarea sunt comune blocurilor și shortcode-urilor. `orderBy` acceptă numai `date` și `menu_order`; shortcode-urile folosesc aliasul lowercase `orderby`. Opțiunea manuală se aplică colecțiilor generale, pe vitrină și recomandate. „Produse noi” rămâne cronologic. Produsele ascunse sau nepublicate nu sunt expuse printr-o prioritate manuală.

## Corecția Stripe

Eroarea a fost reprodusă înaintea modificării, de trei ori pe pagina Tesla: `DEVELOPER_ERROR in createButton: Button locale "ro" is not supported, falling back to browser language code.`

WooPayments 11.3.0 utilizează o instanță Elements separată pentru Express Checkout. Aceasta citește `wcpayExpressCheckoutParams.stripe.locale`, independent de formularul pentru card. Limba butonului Google Pay nu include `ro` în lista acceptată. Corecția are două puncte restrânse:

1. Hook-ul nativ `wcpay_payment_request_button_locale` mapează numai `ro` la `en` pentru compatibilitate cu implementarea legacy.
2. Pentru handle-ul deja enqueued `WCPAY_EXPRESS_CHECKOUT_ECE`, WordPress introduce un script mic înaintea SDK-ului și după datele localizate. Scriptul mapează numai `stripe.locale === 'ro'` la `en` în configurația Express Checkout.

`wcpayConfig.locale` pentru card rămâne `ro`. Nu sunt modificate metodele de plată, cheile, contul comerciantului, monedele, taxele, sumele, nonce-urile sau apelurile Stripe. Nu se înlocuiesc funcții SDK. Dacă WooPayments nu încarcă Express Checkout, scriptul nu este adăugat. Lipsa configurației este tratată fără eroare.

Surse primare consultate:

- [Google Pay ButtonOptions: limbile butonului](https://developers.google.com/pay/api/web/reference/request-objects#ButtonOptions).
- [WooPayments 11.3.0: handler Express Checkout](https://github.com/Automattic/woocommerce-payments/blob/11.3.0/includes/express-checkout/class-wc-payments-express-checkout-button-handler.php).
- [WooPayments 11.3.0: instanța Elements de pe produs](https://github.com/Automattic/woocommerce-payments/blob/11.3.0/client/express-checkout/shortcode-buttons-express/index.js).

La actualizările WooPayments trebuie reverificate handle-ul, momentul localizării configurației și noua listă de limbi suportate.

## Validare

| Verificare | Rezultat |
| --- | --- |
| Build CSS și WPCS | Trecute; stylesheet-ul generat nu are schimbări de conținut |
| PHPUnit | 61 teste, 436 aserțiuni |
| Integrare WP/Woo | 279 verificări, inclusiv locale, ordinea scripturilor, setări păstrate și colecții cu date sintetice |
| Playwright | 49 teste distincte acoperite; 48 trecute inițial, apoi toate cele 11 din suita de șabloane trecute după ajustarea blocului homepage așteptat |
| Comparații vizuale locale | Cele patru snapshot-uri existente trecute fără actualizare |
| Produse live | 390, 768, 1024, 1440 px; un H1 și fără overflow orizontal |
| Galerie Full Body | Toate cele șase imagini selectabile |
| Coș | Adăugare reușită pentru fiecare variantă la 139 lei; coș readus la gol |
| Wallet-uri | Apple Pay și Google Pay afișate pe produs, coș și checkout; checkout și la 390 px |
| Formular card | Etichete în română; fără completarea datelor cardului sau plasarea comenzii |
| Consolă live | Eroarea locale absentă după instalare, în paginile proaspete verificate |
| HTTP anonim | Ambele produse și șase imagini răspund cu 200; canonical și descrieri SEO corecte, fără noindex |
| Ordine publică anonimă | Tesla → Full Body → Step Back pe homepage și Magazin 3D |
| Sitemap | Index nativ și sitemap produse HTTP 200; 35 produse, inclusiv toate trei |

Prima reluare Playwright a întâlnit mediul local oprit (`ERR_CONNECTION_REFUSED`). După pornirea wp-env, toate cele 11 teste de șabloane au trecut. Singurul eșec funcțional inițial a fost așteptarea vechiului bloc `zion/new-arrivals` în Site Editor; testul urmărește acum blocul `zion/products-by-shop` utilizat de homepage. Nu s-au relaxat verificările de conținut invalid sau snapshot-urile.

Testele locale rulează numai pe instanța de teste 8917, cu date sintetice. Mediul local este WordPress 7.1.4 / WooCommerce 10.8.1, iar live WordPress 7.1.5 / WooCommerce 11.3.1 / WooPayments 11.3.0. Testele de configurație pentru wallet folosesc fixture-uri sintetice; verificarea reală a afișării s-a făcut suplimentar pe live.

Limite: afișarea și inițializarea portofelelor au fost verificate, nu o tranzacție Apple Pay/Google Pay și nici debitarea unui card. Eligibilitatea finală depinde de dispozitiv și cont. Fotografiile Step Back rămân de furnizat. Prezența în sitemap nu garantează data indexării Google.

## Deploy și rollback

Ambele pachete 1.1.50 au fost instalate prin mecanismul nativ WordPress, după backup privat al componentelor 1.1.49 în afara document root. Cele 169 fișiere instalate coincid cu sursele ZIP; inventarul SHA-256 combinat este `dcfde19de5a05a6bec0a1fdda48610d474ffbf33a617c9f5ed24e26f9ffcae6b`.

Înainte și după instalarea codului au fost comparate hash-uri pentru setările Zion, WooPayments, pluginurile active, indexare și conținutul paginilor/șabloanelor existente; nu s-au modificat prin instalare. Modificarea ulterioară a sortării Magazinului 3D este explicită și cerută de utilizator.

Cache-ul site-ului a fost invalidat după actualizarea componentelor. După ultimele editări s-au invalidat numai cheile pentru paginile afectate și sitemap-urile native. Nu s-a golit global Redis și nu s-au repornit servicii sau alte aplicații.

Rollback componente: reinstalarea pachetelor precedente din backupul privat. Ordinea produselor poate fi schimbată din WooCommerce → Date produs → Avansate; sortarea implicită din Zion Control Center → Magazin 3D. Produsele noi pot fi trecute în Ciornă prin fluxul WordPress. Nu se restaurează întreaga bază de date pentru această schimbare.

Arhive locale: `build/zion-theme-1.1.50.zip` și `build/zion-core-1.1.50.zip`. Dovezile locale sunt în `build/trimui-wallet-1.1.50/live/`; sunt ignorate de Git, alături de materialele comerciale încărcate. Repo-ul nu conține date de producție sau credențiale.
