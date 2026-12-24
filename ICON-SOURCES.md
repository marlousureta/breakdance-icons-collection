# Icon Sources & Data Reference

The Breakdance Icon Library (`index.html`) uses open-source icons from [Iconify](https://iconify.design/), which puts many icon sets into one JSON format: **296 sets and about 627,000 icons** (checked 23 December 2026).

The app tries two free sources, in this order:

1. **Iconify API** (main source)
2. **jsDelivr** (automatic backup with the same sets)

Icons you have viewed or synced are saved in your browser (IndexedDB) for offline use.

## 1. Main source: Iconify API

Base address: `https://api.iconify.design`

| Used for | Address |
|---|---|
| List of all sets | <https://api.iconify.design/collections> |
| Icons and categories in one set | <https://api.iconify.design/collection?prefix=lucide> |
| Icon drawings (SVG paths) | <https://api.iconify.design/lucide.json?icons=sparkles,arrow-right,check> |
| Search across all sets | <https://api.iconify.design/search?query=rocket&limit=128> |

Documentation: <https://iconify.design/docs/api/>

A search returns at most 128 icons. The API limits how many requests each connection can make. If one kind of request fails (for example, loading a set), the app uses jsDelivr for that kind for the next minute, then tries Iconify again. The other kinds, such as search, keep using Iconify.

## 2. Backup source: jsDelivr

[jsDelivr](https://www.jsdelivr.com/) is a free public CDN. The app loads Iconify's npm packages from it.

| Used for | Address |
|---|---|
| List of all sets | <https://cdn.jsdelivr.net/npm/@iconify/collections@1/collections.json> |
| All icons in one set | <https://cdn.jsdelivr.net/npm/@iconify-json/lucide@1/icons.json> |
| Categories in one set (not every set has them) | <https://cdn.jsdelivr.net/npm/@iconify-json/mdi@1/metadata.json> |

jsDelivr has no icon search. If Iconify's search is unavailable, searching all sets covers 17 of the 20 curated sets below (not Material Symbols, Fluent or MingCute), and the first search downloads about 10 MB.

The backup can only download whole sets. If Iconify is limiting icon drawings, search results from sets with more than 5,000 icons stay as grey previews until you click one.

## 3. Raw files for self-hosting

The app does not use these directly. Use them if you want to host the icon files yourself.

- All raw JSON files: <https://github.com/iconify/icon-sets/tree/master/json>
- Browse the icons: <https://icon-sets.iconify.design/>
- All sets from npm: `npm install @iconify/json`
- Single sets from npm: `npm install @iconify-json/lucide @iconify-json/tabler @iconify-json/heroicons`

## 4. The 20 curated sets

All 20 can be used in commercial projects under the licenses below. **Solar and both Font Awesome sets (CC BY 4.0) require credit to the author.**

| Prefix | Set | Style | License | Credit required | Official source |
|---|---|---|---|---|---|
| `lucide` | Lucide | Stroke | ISC | No | [Website](https://lucide.dev) · [GitHub](https://github.com/lucide-icons/lucide) |
| `heroicons` | Heroicons | Mixed | MIT | No | [Website](https://heroicons.com) · [GitHub](https://github.com/tailwindlabs/heroicons) |
| `tabler` | Tabler Icons | Stroke | MIT | No | [Website](https://tabler.io/icons) · [GitHub](https://github.com/tabler/tabler-icons) |
| `hugeicons` | Huge Icons | Stroke | MIT | No | [Iconify](https://icon-sets.iconify.design/hugeicons/) |
| `material-symbols` | Material Symbols (Google) | Fill | Apache 2.0 | No | [GitHub](https://github.com/google/material-design-icons) |
| `fluent` | Microsoft Fluent | Fill | MIT | No | [GitHub](https://github.com/microsoft/fluentui-system-icons) |
| `simple-icons` | Simple Icons (Brands) | Fill | CC0 1.0 (see note) | No | [GitHub](https://github.com/simple-icons/simple-icons) |
| `mingcute` | MingCute | Fill | Apache 2.0 | No | [GitHub](https://github.com/Richard9394/MingCute) |
| `carbon` | IBM Carbon | Fill | Apache 2.0 | No | [GitHub](https://github.com/carbon-design-system/carbon) |
| `ion` | Ionicons | Mixed | MIT | No | [GitHub](https://github.com/ionic-team/ionicons) |
| `octicon` | GitHub Octicons | Fill | MIT | No | [GitHub](https://github.com/primer/octicons) |
| `ph` | Phosphor | Fill | MIT | No | [Website](https://phosphoricons.com) · [GitHub](https://github.com/phosphor-icons/core) |
| `bi` | Bootstrap Icons | Fill | MIT | No | [Website](https://icons.getbootstrap.com) · [GitHub](https://github.com/twbs/icons) |
| `ri` | Remix Icon | Fill | Apache 2.0 (see note) | No | [Website](https://remixicon.com) · [GitHub copy used by Iconify](https://github.com/cyberalien/RemixIcon) |
| `solar` | Solar | Mixed | CC BY 4.0 | **Yes** | [Figma (480 Design)](https://www.figma.com/community/file/1166831539721848736) · [Iconify](https://icon-sets.iconify.design/solar/) |
| `feather` | Feather Icons | Stroke | MIT | No | [Website](https://feathericons.com) · [GitHub](https://github.com/feathericons/feather) |
| `mdi` | Material Design Icons | Fill | Apache 2.0 | No | [Website](https://pictogrammers.com) · [GitHub](https://github.com/Templarian/MaterialDesign) |
| `fa6-solid` | Font Awesome 6 Solid | Fill | CC BY 4.0 | **Yes** | [Website](https://fontawesome.com) · [GitHub](https://github.com/FortAwesome/Font-Awesome) |
| `fa6-regular` | Font Awesome 6 Regular | Fill | CC BY 4.0 | **Yes** | [Website](https://fontawesome.com) · [GitHub](https://github.com/FortAwesome/Font-Awesome) |
| `iconoir` | Iconoir | Stroke | MIT | No | [Website](https://iconoir.com) · [GitHub](https://github.com/iconoir-icons/iconoir) |

- **"No" means no visible credit on the website.** MIT, ISC and Apache 2.0 still ask you to keep the license text if you redistribute the icon files themselves.
- **Simple Icons:** these are company logos. The drawings are free, but the logos are still trademarks, so follow each brand's rules.
- **Remix Icon:** the Apache 2.0 license applies to the copy Iconify uses (`cyberalien/RemixIcon`). If you download from remixicon.com instead, check the license there.

Example credit for a CC BY 4.0 set:

> Icons: [Solar](https://www.figma.com/community/file/1166831539721848736) by 480 Design, licensed under [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/)

## 5. Other sets

The rest of the 296 sets have their own licenses. The app shows the license above the icons, so check it before using a set in client work. For example, the `ps` set is licensed for non-commercial use only.
