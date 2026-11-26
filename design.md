# Stemanika Olshop — Design Direction

**Design thesis:** A fashion catalog printed like a poster. Hard black rules, oversized condensed headlines, cobalt blue as the single action color, mono labels and numbered products. The store should read like a curated rack, not a generic SaaS template.

## Users and tasks

- Shoppers: browse the catalog, compare size and price, add to cart, check out, track orders.
- Store admin: manage products, variants, categories, orders, customers and reviews quickly.

## Visual principles

1. **Catalog, not marketing site.** Product numbers, index lists and hard rules make the content feel indexed and real.
2. **One action color.** Cobalt marks links, prices, selection and primary actions. Lime is a label accent only.
3. **Type does the work.** Anton for display, Outfit for reading, IBM Plex Mono for data and labels. No decorative gradients or shadows.
4. **Square edges.** Images, inputs, buttons, badges and tables use 0–2px radii. Borders are 1–2px black.
5. **Product first.** Images sit in a plain square frame with a small index tab. No floating cards, glass or blobs.

## Tokens

- Paper `#F4F2ED`, surface `#FFFFFF`, ink `#0F0F0F`
- Muted `#6E6A61`, line `#D8D3C8`
- Cobalt `#1E3AFF` (hover `#142BC4`), lime `#DFFF4F`
- Danger `#CE2C1E`, success `#1D6B47`
- Display: Anton / Body: Outfit / Data: IBM Plex Mono
- Borders 1–2px, radius 0, offset shadow only for the checkout dialog

## Layout

- Storefront max width 1280px, 20px gutters.
- Header: black ticker, then logo / mono navigation / cart.
- Home: poster hero, category index, numbered product grids, black story band.
- Catalog: large page title, search, category chips, numbered 4-column grid, pagination.
- Product: square gallery, large title, mono price, size grid, detail/review split.
- Cart: items + summary panel, checkout dialog.
- Admin: black rail, cobalt active item, dense tables and stat blocks.

## Avoid

- Warm beige + serif + gold luxury styling.
- Rounded cards everywhere, glassmorphism, decorative blobs.
- Fake testimonials, metrics or brand claims.
- All-caps paragraphs; display type is reserved for short headings.
