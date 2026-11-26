# Stemanika Olshop — Design Direction

**Design thesis:** A quiet-luxury fashion catalog. Warm paper surfaces, ink-brown type, antique-gold accents, editorial serif headlines and photography-led product layouts make the store feel curated rather than templated.

## Users and tasks

- Shoppers: browse the collection, compare sizes/prices, add to cart, check out, track orders.
- Store admin: manage products, categories, variants, orders, customers and reviews quickly.

## Visual principles

1. **Editorial over dashboard.** Serif display type, generous whitespace and asymmetric hero compositions on the storefront.
2. **Photography first.** Product images sit on warm neutral fields with no busy card chrome.
3. **One accent.** Antique gold marks actions, prices and selection; everything else is ink and stone.
4. **Quiet chrome.** The header and admin rail recede so content leads.
5. **States are visible.** Focus rings, hover, disabled, empty and flash states are designed, not left to the browser.

## Tokens

- Background `#FAF8F4`, surface `#FFFFFF`, soft surface `#F1ECE3`
- Ink `#1C1917`, muted `#6B6259`, border `#E4DDD2`
- Gold `#9A6B1F` (text/accents), gold-soft `#F3E7D2`
- Success `#2F6B4F`, danger `#A8322A`
- Display: Cormorant Garamond 500/600
- UI/body: Montserrat 400/500/600
- Radius: 2px for controls, 12px for media/surfaces
- Motion: 180–240ms ease-out, reduced-motion respected

## Layout

- Storefront max width 1240px, 24px gutters (16px mobile).
- Sticky header, announcement bar, three-column footer.
- Home: hero, category rail, featured products, new arrivals, story band.
- Catalog: search + category chips + 4-column product grid + pagination.
- Product: 2-column gallery/info, detail and review sections, related products.
- Cart: items + sticky summary with checkout dialog.
- Admin: fixed ink sidebar, warm content area, compact data tables and stat cards.

## Avoid

- Gradients, glassmorphism, decorative blobs, emoji icons.
- Identical rounded cards for every section.
- Fake testimonials, metrics or logos.
- Placeholder brand copy from component libraries.
