# Poultry Farmer - Website Design Standards

Version: 1.0 | 25 December 2026

Apply this file to every visual change. AGENTS.md governs implementation, testing, permissions and scope. This document governs appearance and usability. It does not authorize production changes or publication.

## Identity and priorities

PoultryFarmer.co.ke is a Kenyan poultry publication, practical resource platform and digital toolkit store. Its design should communicate useful farming knowledge, credible editorial work and practical business planning.

- Commercial priority: encourage suitable customers to view and buy farming toolkits.
- Editorial priority: help readers find clear, useful poultry farming information.
- Mobile usability is a primary requirement, not a desktop adaptation.
- Use an editorial layout with integrated commerce, not a generic startup landing page or agricultural supplier catalogue.
- Every element must help the visitor understand, read, browse or buy.

## Brand and visual system

| Token | Value | Use |
|---|---|---|
| Forest Green | #123B37 | Headings, links, brand surfaces, text on gold |
| Harvest Gold | #E9B85B | Primary purchase actions and restrained accents |
| Warm White | #F6F4EC | Selected editorial and product surfaces |
| Charcoal | #283A3B | Body text |
| White | #FFFFFF | Main reading and shopping canvas |

Retain the approved logo artwork, optimized WebP lockups and existing font families. Do not substitute fonts simply because a design trend recommends them. The existing theme.json and CSS are the source of truth for tokens; reuse them and avoid parallel systems.

- Use left-aligned text for ordinary reading; centre only where justified.
- Give each page one clear H1 and logical H2/H3 headings.
- Target body text of 16-18px, article line height around 1.6-1.75 and reading width around 65-75 characters.
- Target hero H1 of 48-56px desktop and 30-36px mobile, adjusted for natural wrapping.
- Use a maximum main content width around 1280px; keep article text narrower.
- Typical page gutters: 32px desktop and 16-20px mobile. Typical section spacing: 48-64px desktop and 28-40px mobile. Group related elements more closely.
- Use flat surfaces, restrained hairline dividers, rectangular photographs and small corner radii (normally 0-6px). Cards are useful for comparable items, not every section.
- Keep the principal action visually strongest. Use gold with forest text for purchase and shop CTAs; use quieter text links for secondary actions. Preserve visible hover and keyboard focus.

These are layout targets, not a reason to rewrite existing styles that already work.

## Avoid generic AI design

Do not introduce these by default:

- Decorative gradients, glows, glass effects, floating shapes or meaningless textures.
- Pills, badges, tiny uppercase labels or decorative numbering above headings.
- Random italic words, mixed headline fonts or coloured headline fragments.
- Identical icon-topped feature grids, nested cards, unnecessary borders or deep shadows.
- Repeated heading-description-button sections with identical spacing.
- Full-screen introductory sections, excessive whitespace or hidden content behind animation.
- Stock startup illustrations, fake dashboards, decorative charts or emoji used as interface icons.
- Generic promotional slogans, repeated messages, invented reviews, unsourced statistics, fabricated credentials or false urgency.
- Features, forms, prices or offers presented as functional when unavailable.

These are warning signs, not absolute bans on useful components. A numbered checklist, comparable product grid, FAQ disclosure, status label, source note or meaningful chart is appropriate when its content requires it. Do not change an effective component solely to satisfy a visual pattern score.

## Photography and assets

Use licensed, owner-approved photographs or approved illustrative generated imagery that reflects realistic Kenyan poultry farming. Do not present generated scenes as documentary evidence of actual farms or customers.

Show believable housing, breeds, equipment and production conditions. Avoid stock office scenes, overly polished farm imagery, embedded text and decorative abstract illustrations. Keep natural crops and meaningful subject placement. Use actual product covers and previews, never fabricated screenshots of the paid workbook.

Use native WordPress responsive images and descriptive alt text where images convey information. Decorative images use empty alt text. Preserve aspect ratio, avoid layout shifts and optimize images for mobile. Aim for a hero image below 200 KB and category images below 70 KB where quality permits; do not sacrifice legibility of product previews.

## Page standards

### Homepage

Use this approved direction: split hero, editorial and practical tools, Shop as the primary CTA.

1. Retain the existing global header and approved logo.
2. Keep the approved SEO H1, "Poultry Farming in Kenya, Made Practical." Pair it with a concise Kenya-specific introduction, primary "Shop Farming Toolkits" button, secondary "Explore Guides" link and relevant farm photograph. On mobile, show text and actions before the photograph.
3. Display farming types as a flat photographic index: Kienyeji, Layers, Broilers and Hatching. Use clear labels and short useful descriptions; four columns on wide screens, two on mobile when readable.
4. Feature an approved, available toolkit above the guide listing, using real WooCommerce data, product artwork and a clear product link. Do not hardcode a product price or ID.
5. Present recent guides using a native Query Loop; prefer a lead story with supporting links rather than repeated promotional cards. Provide a truthful empty state when necessary.
6. Include only working calculators and other useful resources. Keep the About statement short and factual; retain the global footer.

Do not add a generic benefits strip, decorative metrics, unfinished newsletter form or simulated tools. Preserve existing SEO intent and meaningful editable content; let the detailed approved mockup determine final spacing and composition.

### Editorial pages, hubs and archives

Use a consistent reading column, prominent article titles, useful excerpts, accurate authorship and dates, real sources and relevant imagery. Keep breadcrumbs and related content helpful. Tables need clear headers, units and mobile scrolling where necessary. Use category-based native listings, not hand-maintained indexes. Distinguish an empty result from an error. Do not fill gaps with synthetic content.

### Shop and products

Use actual product images, titles, readable prices and plain-language benefits. Give buyers clear information about contents, format, requirements and delivery. Use product comparisons or FAQs only where relevant. Keep Buy Now prominent and Add to Cart available as a secondary action. Preserve the approved WooCommerce behaviour, cart contents and accessible controls. Never imply guaranteed profits or invent reviews.

### Cart, checkout and account

Make the order summary, total price, required information and next action obvious. Minimize distractions; do not remove legally or technically necessary fields. Use native order, payment and download states; provide useful errors and recovery steps. Support and policy links must lead to approved content before sales launch. Never use fake security badges or payment logos.

### Calculators

Use clear labelled inputs, units, editable assumptions, meaningful results and transparent calculations. Explain limitations. Charts are optional and must communicate actual calculated information. Do not render inactive tools as available.

## Implementation and review

- Follow AGENTS.md. Prefer native blocks, WordPress editor controls and WooCommerce features. No new libraries, global HTML rewriting or custom systems merely for appearance.
- Preserve owner editability, approved branding, SEO structure and working interactions.
- Use the editor to manage unfinished sections and links; do not publish placeholders or build runtime filtering to solve temporary content gaps.
- For major layouts: inspect the existing rendered page, agree on a visual mockup, then implement. Use external references for principles, not replicas.
- For routine changes: follow the approved design and run targeted checks only.

Acceptance: compare actual rendered output against the approved visual reference at 390px and 1440px; use other widths only when required. Check readability, hierarchy, image loading, contrast (WCAG AA: 4.5:1 normal text, 3:1 large text), keyboard focus, touch targets (aim for 44px or larger), overflow and relevant interactions. Respect reduced-motion preferences. Keep links and resources honest; unresolved draft destinations remain a prelaunch content task.

Do not claim a numerical AI-design score as proof of quality. Human review decides whether the result is useful, distinctive and consistent. Reuse existing Playwright checks; do not create a separate scoring framework unless explicitly approved.

## Reference material

- AntiWebSlop, AI slop patterns in web design: the full catalog.
- Maya Brennan, How to de-slopify your designs, UX Collective.
- Developers Digest, AI Design Slop: 16 Patterns That Mark a Site as Vibe-Coded, discussing Adrian Krebs' Show HN analysis.

These references inform design judgment, not mandatory scoring or a requirement to copy any site.
