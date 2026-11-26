# Stemanika Olshop — Design Direction

**Design thesis:** A friendly modern boutique. White surfaces, deep-green actions, soft rounded product cards and a search-first header make the store feel familiar to shop, while the "S" brand mark and warm neutral background keep it from looking like a generic template.

## Users and tasks

- Shoppers: find a product quickly, check size and stock, add to cart, pay, track the order.
- Store admin: manage products, variants, categories, orders, customers and reviews without friction.

## Visual principles

1. **Shopping comes first.** Search is always visible, prices and stock are obvious, and every product card leads to a clear detail page.
2. **One brand color.** Deep green marks primary actions, active navigation and links. Amber is reserved for ratings.
3. **Soft but not decorative.** 9–24px radii, 1px warm borders and one soft shadow. No gradients, glass or blobs.
4. **Quiet typography.** Plus Jakarta Sans only: bold headings, readable body, no display-serif gimmicks.
5. **Useful states.** Focus rings, disabled buttons, empty states, flash messages and responsive tables are part of the design.

## Tokens

- Background `#F7F6F3`, surface `#FFFFFF`, soft surface `#E8F3F0`
- Ink `#1B1B1B`, muted `#6C6C6C`, border `#E6E3DD`
- Primary `#0F6B5C` (hover `#0B5347`), rating `#E5A100`
- Danger `#B42318`
- Font: Plus Jakarta Sans 400–800
- Radius 14px (cards), 9px (controls), 999px (chips/badges)
- Shadow `0 10px 30px rgba(25,25,21,0.06)`

## Layout

- Storefront max width 1240px, 20px gutters.
- Header: promo bar, logo, search, account/cart, category row.
- Home: hero, category rail, favourite products, new arrivals, brand note.
- Catalog: page title, search, category chips, 4-column grid, pagination.
- Product: gallery, title/price/rating, size grid, quantity, add to cart, details and reviews.
- Cart: item cards + summary panel with checkout dialog.
- Admin: white rail with green active state, soft stat cards and clean data tables.

## Avoid

- Brutalist poster styling, oversized condensed type and hard black grids.
- Warm beige + serif + gold "luxury" templates.
- Fake discounts, testimonials or customer counts.
