# Seaward Properties

A custom WordPress block theme and plugin for **Seaward Properties**, a fictional Cape Town estate agency:
property search with live filters, a bond calculator with SARS transfer duty, a neighbourhood map,
viewing bookings and a valuation form. No page builder, no jQuery.

> Seaward Properties is not a real business. Names and phone numbers are made up, and every photo is
> free-licence stock from Unsplash (see [content/CREDITS.md](content/CREDITS.md)).

**[Try the live demo in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/LyleEsau/seaward-properties/main/blueprint.json)**:
it installs the theme and plugin, creates the demo listings and logs you in. Nothing to set up.

## Screenshots

<!--
To capture (1440px wide, and 390px for the phone shots), into docs/screenshots/:
home-day.png, home-dusk.png, listings-filters.png, calculator-afford.png,
map.png, property.png, compare.png, phone-home.png, phone-property.png
-->

_Screenshots coming with the v1.0 release._

## What I built

**Block theme** (`theme/seaward`)
- `theme.json` v3: colour palette, fluid type and spacing, radius and shadow presets, a frosted-glass card style.
- Day and Dusk style variations. Dusk switches on after 18:00 Cape Town time; a manual choice is remembered.
- Templates for the home page, property archive, single property, area pages, pages and 404, built from patterns.

**Plugin** (`plugin/seaward-core`), one class per responsibility
- Post types: properties, agents, neighbourhoods, plus private viewings and valuations.
- Taxonomies: type, area, essentials (solar, backup water, fibre…), status.
- Typed, sanitised property meta, exposed to the REST API; block bindings fill core blocks with listing data.

**Seven interactive blocks**, all on the Interactivity API and **one shared store**, so they talk to each other:

| Block | What it does |
|---|---|
| Type switcher | Hero toggle (house / apartment / commercial) with isometric SVG models that build and fall apart. Sets the type the listings filter by. |
| Listings | Server-rendered cards, then instant filtering: type, several areas, essentials. Shareable filter URLs work without JavaScript. |
| Bond calculator | Monthly repayments, or "What can I afford?" from income. Transfer duty from the SARS table. "Show homes in my budget" adds budget badges to the listings. |
| Neighbourhood map | Leaflet and OpenStreetMap (no API key). Pins and buttons pick an area; "View homes in…" filters the listings. |
| Property gallery | Crossfading photos, thumbnails, keyboard and swipe. |
| Viewing booking | Real open slots per property, name and mobile, confirmation. |
| Compare | This home beside two similar ones, best value per row marked. |

Derived state is written twice, as PHP closures and JS getters, so the server's first paint already matches what
the JavaScript would show.

**REST API** (`seaward/v1`)
- `POST /viewings` and `POST /valuations`: public forms behind four gates: a `wp_rest` nonce, a typed argument
  schema that validates and sanitises every field, a honeypot, and a per-IP rate limit. Saved as private posts and
  emailed to the listing's agent with `wp_mail`.
- `GET /listings-feed`: public JSON feed of active listings for portal syndication, with the same filters as the site.

**Tooling**
- Docker Compose: WordPress, MySQL 8, phpMyAdmin, Mailpit (catches all email locally), WP-CLI.
- One idempotent seed script builds the demo content for both Docker and Playground.
- GitHub Actions: PHPCS (WordPress-Extra), JS and CSS lint and a build on every push; a Playground build branch; release zips on tags.

## Data model

```mermaid
erDiagram
    sw_property }o--|| sw_agent : "agent_id"
    sw_property }o--o{ sw_area : "in"
    sw_property }o--|| sw_type : "is a"
    sw_property }o--o{ sw_essential : "has"
    sw_property }o--o{ sw_status : "tagged"
    sw_neighbourhood ||--|| sw_area : "same slug"
    sw_viewing }o--|| sw_property : "property_id"
    sw_valuation }o--|| sw_area : "area"

    sw_property {
        int price "rands, 0 when to let"
        int lease_rate "R per m2 per month"
        int beds
        int baths
        int floor_size
        int erf_size
        int rates_taxes
        int levies
        object specs "GLA, eave height, kVA"
        array photos
    }
    sw_agent {
        string phone
        string whatsapp
        string email "private"
    }
    sw_neighbourhood {
        float lat
        float lng
        string drive_time
        array highlights
        array moments "A day in... x4"
    }
    sw_viewing {
        string slot "private"
        string name
        string mobile
    }
```

## Run it locally

Requires Docker.

```sh
cp .env.example .env
docker compose up -d
docker compose run --rm cli sh /scripts/setup.sh
```

| Service | URL |
|---|---|
| Site | http://localhost:8080 (admin: `admin` / `password`, local only) |
| phpMyAdmin | http://localhost:8081 |
| Mailpit (local email) | http://localhost:8025 |

To work on the blocks:

```sh
cd plugin/seaward-core
npm ci
npm start        # rebuilds on save
npm run lint:js && npm run lint:css
```

Coding standards:

```sh
docker run --rm -v "$PWD:/app" -w /app composer:2 sh -c "composer install && vendor/bin/phpcs"
```

## Performance

- Leaflet is bundled into the map block's own script module, so it only loads on pages with the map.
- No render-blocking third-party scripts; block scripts are ES modules loaded by WordPress only where the block is used.
- Responsive images with `srcset` and `sizes`, and lazy loading below the fold.

| Lighthouse (mobile) | Performance | Accessibility | Best practices | SEO |
|---|---|---|---|---|
| Home | _to run_ | _to run_ | _to run_ | _to run_ |
| Property | _to run_ | _to run_ | _to run_ | _to run_ |

## Accessibility

- Real buttons and links throughout; toggles use `aria-pressed`; every field has a label.
- Everything works by keyboard, including the map pins, the gallery and the filter menus, with visible focus.
- Text contrast checked at 4.5:1 or better in both Day and Dusk.
- Headings in order on every template; a skip link on every page.
- After a form is sent, focus moves to the confirmation so screen readers read it out.
- `prefers-reduced-motion` turns off the animations: the model transitions, map panning, the pin pulse and smooth scrolling.

## Project layout

```
theme/seaward/              block theme: theme.json, templates, parts, patterns, styles
plugin/seaward-core/
  includes/                 PHP classes, one responsibility each
  src/blocks/               one folder per block: block.json, render.php, view.js, style.scss
  src/shared/               the forms' shared sending code and styles
content/                    photo list (hotlinked from Unsplash) and agent images
bin/                        setup.sh (WP-CLI) and seed.php (demo content)
docker/mu-plugins/          local-only helpers (Mailpit)
blueprint.json              WordPress Playground demo
```

## Next steps

Out of scope for this version:

- WebGL 3D models and 3D virtual tours
- An AI assistant for buyers
- User accounts (saved searches, favourites)
- Payments
- Real portal syndication, building on `GET /listings-feed`
- Google Maps (OpenStreetMap is used instead)

## Licence

GPL-2.0-or-later, like WordPress. Photos are under the Unsplash licence; see [content/CREDITS.md](content/CREDITS.md).
