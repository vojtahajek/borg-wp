# Borg & Overström CZ – WordPress šablona

Vlastní WordPress šablona pro české zastoupení značky Borg & Overström (distributor PPM-WATER SERVICE s.r.o.). Postaveno na Tailwind CSS, ACF (free verze) a Contact Form 7.

## Požadavky

- WordPress 6.0+
- Node.js 18+
- Pluginy: Advanced Custom Fields, Contact Form 7

## Instalace

```bash
npm install
npm run dev      # spustí Tailwind watcher (vývoj)
npm run build    # vygeneruje minifikovaný CSS (produkce)
```

## Nastavení v administraci

1. **Vzhled → Šablony** → aktivovat šablonu
2. **Nastavení → Čtení** → Statická stránka → vybrat "Hlavní stránka"
3. **Nastavení → Permalinks** → Post name → Uložit
4. **Vzhled → Přizpůsobit** → nahrát logo + vyplnit kontaktní údaje
5. Nainstalovat pluginy: **ACF** + **Contact Form 7** + **Safe SVG** (volitelné)

## Struktura souborů

```
├── style.css                    ← Deklarace šablony (povinný soubor WP)
├── functions.php                ← Setup, enqueue, CPT bo_product, Customizer
├── header.php                   ← Fixní navigace, hamburger, mobilní menu
├── footer.php                   ← Kontakty z Customizeru, produkty z CPT
├── front-page.php               ← Hlavní stránka – hero, benefity, produkty, kalkulačka, formulář
├── single-bo_product.php        ← Produktový detail – hero, galerie, specifikace, technologie
├── archive-bo_product.php       ← Archiv všech produktů (grid)
├── page-kontakt.php             ← Kontaktní stránka (Template Name: Kontakt)
├── page.php                     ← Generická stránka
├── index.php                    ← WP fallback
├── 404.php                      ← Chybová stránka
├── template-parts/
│   ├── calculator.php           ← Kalkulačka úspor plastových lahví
│   └── form.php                 ← Znovupoužitelný poptávkový formulář
├── assets/
│   ├── css/
│   │   ├── input.css            ← Tailwind vstup + komponenty (btn-primary atd.)
│   │   └── style.css            ← Tailwind výstup (generovaný, needitovat)
│   ├── js/
│   │   └── main.js              ← Header scroll, hamburger, smooth scroll, kalkulačka
│   └── img/icons/               ← PNG ikony typů vody (chilled, ambient, sparkling, hot)
├── tailwind.config.js           ← Design tokeny (barvy, font Jost)
├── package.json                 ← npm scripts (dev/build)
└── cf7-form-template.html       – šablona formuláře pro Contact Form 7
```

## Design systém

### Barvy (Tailwind config)

| Token | Hodnota | Použití |
|-------|---------|---------|
| `bo-black` | `#0A0A0A` | Primární pozadí, text na světlém |
| `bo-dark` | `#1A1A1A` | Tmavší sekce |
| `bo-gray` | `#6B6B6B` | Sekundární text |
| `bo-light` | `#9A9A9A` | Terciární text, labely |
| `bo-off` | `#F5F5F3` | Světlé pozadí sekcí |
| `bo-white` | `#FFFFFF` | Text na tmavém |

### Typografie

| Element | Třídy |
|---------|-------|
| H1 (hero) | `text-3xl md:text-5xl lg:text-7xl font-light tracking-tight` |
| H2 (sekce) | `text-2xl md:text-3xl lg:text-5xl font-light tracking-tight` |
| H3 (podsekce) | `text-xl md:text-2xl lg:text-3xl font-light tracking-tight` |
| Label | `text-[11px] font-medium tracking-[0.2em] uppercase` |
| Body | `text-sm md:text-base font-light leading-relaxed` |
| Body large | `text-base md:text-lg lg:text-xl font-light leading-relaxed` |

### Spacing

| Element | Třídy |
|---------|-------|
| Sekce padding | `py-12 md:py-20 lg:py-32` |
| Container | `max-w-[1920px] mx-auto px-6 md:px-16` |
| Heading margin | `mb-10 md:mb-16` |

### Tlačítka (definované v input.css)

| Třída | Použití |
|-------|---------|
| `.btn-primary` | Bílé na tmavém pozadí |
| `.btn-secondary` | Outline bílé na tmavém |
| `.btn-primary-light` | Černé na světlém pozadí |
| `.btn-secondary-light` | Outline černé na světlém |

## ACF Field Groups

### 1. Hlavní stránka

**Location:** Stránka → is equal to → Hlavní stránka

| # | Label | Field Name | Typ |
|---|-------|------------|-----|
| 1 | Hero nadpis | `hero_title` | Text |
| 2 | Hero podnadpis | `hero_subtitle` | Textarea |
| 3 | Hero obrázek | `hero_image` | Image |
| 4 | Nadpis benefitů | `benefits_heading` | Text |
| 5 | Benefit 1 číslo | `benefit_1_number` | Text |
| 6 | Benefit 1 jednotka | `benefit_1_unit` | Text |
| 7 | Benefit 1 nadpis | `benefit_1_title` | Text |
| 8 | Benefit 1 text | `benefit_1_text` | Textarea |
| 9 | Benefit 2 číslo | `benefit_2_number` | Text |
| 10 | Benefit 2 jednotka | `benefit_2_unit` | Text |
| 11 | Benefit 2 nadpis | `benefit_2_title` | Text |
| 12 | Benefit 2 text | `benefit_2_text` | Textarea |
| 13 | Benefit 3 číslo | `benefit_3_number` | Text |
| 14 | Benefit 3 jednotka | `benefit_3_unit` | Text |
| 15 | Benefit 3 nadpis | `benefit_3_title` | Text |
| 16 | Benefit 3 text | `benefit_3_text` | Textarea |
| 17 | Formulář nadpis | `form_title` | Text |
| 18 | Formulář text | `form_text` | Textarea |

### 2. Produkt – detail

**Location:** Post Type → is equal to → Produkty B&O

| # | Label | Field Name | Typ |
|---|-------|------------|-----|
| 1 | Označení modelu | `model_name` | Text |
| 2 | Logo modelu | `model_logo` | Image |
| 3 | Podtitulek | `subtitle` | Text |
| 4 | Typy vody | `water_types` | Checkbox |
| 5 | Hero obrázek | `hero_image` | Image |
| 6 | Gallery nadpis | `gallery_title` | Text |
| 7 | Gallery obrázek 1 | `gallery_1` | Image |
| 8 | Gallery obrázek 2 | `gallery_2` | Image |
| 9 | Gallery obrázek 3 | `gallery_3` | Image |
| 10 | Gallery obrázek 4 | `gallery_4` | Image |
| 11 | Specs obrázek | `specs_image` | Image |
| 12 | Výkon chlazení | `spec_cooling` | Text |
| 13 | Rozměry | `spec_dimensions` | Text |
| 14 | Hmotnost | `spec_weight` | Text |
| 15 | Příkon | `spec_power` | Text |
| 16 | Chladivo | `spec_refrigerant` | Text |
| 17 | Připojení vody | `spec_connection` | Text |
| 18 | Technický list | `datasheet` | File |
| 19 | Barva 1 | `color_1` | Text |
| 20 | Barva 2 | `color_2` | Text |
| 21 | Barva 3 | `color_3` | Text |
| 22 | Tech obrázek | `tech_image` | Image |
| 23 | Tech nadpis | `tech_heading` | Text |
| 24 | Tech ikona 1 | `tech_icon_1` | Image |
| 25 | Tech název 1 | `tech_name_1` | Text |
| 26 | Tech popis 1 | `tech_1_desc` | Textarea |
| 27 | Tech ikona 2 | `technologie_ikona_2` | Image |
| 28 | Tech název 2 | `tech_name_2` | Text |
| 29 | Tech popis 2 | `tech_2_desc` | Textarea |
| 30 | Tech ikona 3 | `tech_3_icon` | Image |
| 31 | Tech název 3 | `tech_3_title` | Text |
| 32 | Tech popis 3 | `tech_3_desc` | Textarea |

**Checkbox "Typy vody" – hodnoty:**

```
chilled : Chlazená
ambient : Pokojová
sparkling : Perlivá
hot : Horká
```

**Barvy – formát:** hex kód včetně # (např. `#000000`, `#C0C0C0`)

## Správa obsahu

| Co | Kde v administraci |
|----|--------------------|
| Logo + favicon | Vzhled → Přizpůsobit → Identita webu |
| Telefon, e-mail, adresa, IČO | Vzhled → Přizpůsobit → Kontaktní údaje |
| Texty hlavní stránky | Stránky → Hlavní stránka → ACF pole |
| Produkty | Produkty B&O → Přidat / Upravit |
| Kontaktní formulář | Contact → Contact Forms |
| Pořadí produktů | Produkty B&O → Upravit → Page Attributes → Order |
| Poptávkový formulář | Contact → Contact Forms (kód v cf7-form-template.html) |

## Kalkulačka úspor

Konstanty výpočtu (v `main.js`):

- 250 pracovních dní/rok
- 0,025 kg plastového odpadu/lahev
- 0,082 kg CO₂ emisí/lahev
- 11,75 Kč průměrná cena/lahev

## Licence

Šablona vytvořena jako součást bakalářské práce na VŠE FIS. Vizuální identita převzata z Brand Standards Manual značky Borg & Overström.
