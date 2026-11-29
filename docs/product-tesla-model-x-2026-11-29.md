# Produs Tesla Model X · 29 noiembrie 2026

[Produs publicat](https://zion3d.ro/product/tesla-model-x-coroana-dintata-reductor-usa-1045351-00-h/). ID WooCommerce: **900153**. Crearea, salvarea ciornei, revizuirea și publicarea au fost efectuate în browser, prin administrarea WordPress/WooCommerce existentă.

## Configurație

| Câmp | Valoare salvată |
| --- | --- |
| Titlu | Coroană dințată reductor ușă Tesla Model X – 1045351-00-H – 46 dinți |
| Slug | `tesla-model-x-coroana-dintata-reductor-usa-1045351-00-h` |
| Tip | Produs simplu, fizic; virtual și descărcabil dezactivate |
| Preț | 299 RON, fără preț promoțional |
| SKU | `Z3D-TSLA-MX-1045351H-RG46` |
| Stoc | În stoc, fără urmărire cantitativă; nu s-a inventat o cantitate disponibilă |
| Vitrină | `zion_shop=3d`; exclus din vitrina Software |
| Categorii | Categoria existentă „Piese auto imprimate 3D” și subcategoria nouă „Tesla” |
| Livrare | Greutate estimată 0,05 kg; dimensiuni aproximative 2,5 × 2,5 × 1,5 cm, conform brief-ului |
| Atribute | Brand compatibil: Tesla; Model compatibil: Model X; Cod OEM de referință: 1045351-00-H; Tip piesă: Coroană dințată interioară; Număr dinți: 46; Modul: 0,5 mm |
| Vizibilitate | Publicat, public, în magazin și rezultatele de căutare |

Toate cele 12 etichete din brief au fost salvate. Tesla este prezentată drept marcă de compatibilitate, nu ca producător al piesei aftermarket.

## Conținut și imagini

- Descriere scurtă în română, descriere lungă aerisită, casetă evidențiată și CTA către pagina Contact pentru verificarea compatibilității.
- Componentele existente Zion afișează specificațiile, compatibilitatea, beneficiile și trei întrebări frecvente. Secțiunile duplicate au fost eliminate din descrierea lungă.
- Comparația cu un ansamblu de aproximativ 1.600 lei este un exemplu orientativ din brief; diferența de aproximativ 1.300 lei nu include manopera sau alte componente.
- Textul precizează că se vinde **doar coroana dințată**, că piesa este aftermarket și că verificarea dimensională și montajul revin cumpărătorului/service-ului.
- Imagine principală **900154**, realizată cu instrumentul Imagegen integrat, pe baza fotografiilor `4.jpeg` și `5.jpeg`: ansamblu deschis, contur și săgeată roșii, detaliu separat al piesei vândute și text scurt în română. Legenda precizează că imaginea este prelucrată pe baza fotografiilor reale.
- Galerie originală **900155–900160**, în ordinea: coroană singură/dantură, reductor deschis, vedere oblică, vedere laterală, ax canelat, ansamblu actuator de referință. Ultima fotografie păstrează marcajul original și este descrisă ca referință, cu ansamblul neinclus în produs.
- Toate cele șapte imagini au texte alternative descriptive. Imaginea de zoom duplicată, decorativă, rămâne gestionată de galeria nativă.

Fișierele pentru această publicare sunt în `build/products/tesla-model-x-rg46/`, ignorat de Git: imaginea generată în `media/zion-tesla-model-x-coroana-46-dinti-principal.png`, fotografiile, `product-content.html`, `product-record.json`, `image-prompt.txt` și capturile responsive. Produsul și fișierele Media sunt administrate în WordPress, nu în datele demo sau în sursele componentelor.

## SEO

- Titlu: **Coroană dințată reductor ușă Tesla Model X 1045351-00-H | Zion 3D**.
- Descriere: **Coroană dințată pentru reductorul ușii Tesla Model X. Referință OEM ansamblu 1045351-00-H. Piesă aftermarket pentru reparație punctuală, la 299 lei.**
- Descrierea a fost condensată la **148 caractere**, pentru limita existentă de 160 caractere a temei; astfel rămân vizibile codul și prețul, fără trunchiere.
- Câmpurile native WordPress `rank_math_title` și `rank_math_description` sunt citite de fallback-ul SEO deja implementat în Zion Theme. Expresia cerută este păstrată în `rank_math_focus_keyword`; nu reprezintă o verificare automată de scor sau o garanție de clasare.
- Canonicalul este URL-ul public al produsului; `og:image` folosește imaginea principală nouă. Metadatele publice nu conțin `noindex`.

## Verificări efectuate

- [x] Ciorna revizuită înainte de publicare: titlu, slug, preț, SKU, tip fizic, stoc, categorii, vitrină, etichete, atribute, descrieri, imagine principală și galerie.
- [x] WordPress a confirmat „Am publicat produsul”, starea „Publicat”, vizibilitatea publică și URL-ul definitiv.
- [x] Preț afișat pe pagina publică și pe cardul categoriei: **299,00 lei**; butonul „Adaugă în coș” este activ.
- [x] Carusel: toate cele șapte controale au selectat imaginea corespunzătoare prin tastatură.
- [x] Viewport-uri CSS reale **390, 768, 1024 și 1440 px** în Chrome: un singur H1 și zero overflow orizontal. Capturi desktop, mobil și sumar mobil salvate; emularea de viewport a fost eliminată la final.
- [x] GET public fără cookie-uri de browser: produs și categorie Tesla **HTTP 200**, cu produsul prezent în categorie. Titlul SEO, descrierea, SKU-ul, canonicalul și imaginea de share coincid cu valorile revizuite.
- [x] Cele șapte fișiere originale de imagine răspund anonim cu **HTTP 200** și Content-Type de imagine.
- [x] După ultima revizie de text, a fost invalidată **o singură intrare Nginx**, identificată prin cheia exactă a URL-ului produsului. Conținutul final a fost confirmat printr-un nou GET anonim; celelalte chei de cache au rămas neatinse. Raport: `cache-report.json` în directorul local al livrării.

Raportul browserului este `build/products/tesla-model-x-rg46/qa.json`, iar verificarea anonimă este `public-http.json`. Capturi: `desktop-public.jpg`, `mobile-public.jpg`, `mobile-summary-public.jpg`.

În consola componentei externe Stripe apare mesajul `Button locale "ro" is not supported, falling back to browser language code`. Este consemnat separat; nu s-au schimbat gateway-ul sau regulile financiare. Nu s-a efectuat o comandă sau o plată reală. Dimensiunile, compatibilitatea și afirmațiile tehnice provin din brief; verificarea montajului fizic nu face parte din această operațiune editorială.

## Livrare și revenire

Componentele Theme/Core rămân la **1.1.49**, cu surse neschimbate. Au fost regenerate arhivele `build/zion-theme-1.1.49.zip` și `build/zion-core-1.1.49.zip`; acestea distribuie componentele, iar produsul rămâne în baza de date și biblioteca Media WordPress. Pentru această publicare editorială s-au efectuat verificările de browser și HTTP de mai sus; nu s-au rerulat suitele de cod WPCS/PHPUnit/integrare/Playwright ale versiunii 1.1.49.

Revenirea editorială constă în trecerea produsului 900153 în Ciornă. Nu necesită schimbarea temei sau restaurarea întregului site.
