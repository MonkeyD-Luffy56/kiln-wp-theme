# Kiln: a WordPress theme for freelancers

A custom WordPress theme written from scratch in **PHP, HTML, CSS and a little JavaScript**. No page builder and no starter theme. It turns a fresh WordPress install into a portfolio-and-services site for a freelancer or small studio.

![Kiln theme preview](screenshot.png)

**Try it live, no install needed:** [Open in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/MonkeyD-Luffy56/kiln-wp-theme/main/blueprint.json)
(Spins up real WordPress in your browser with the theme and sample projects. Dashboard login: `admin` / `password`.)

## Features

- **Projects post type** (`/work/`) with a **Disciplines** taxonomy, a filter bar and paginated archives
- **Project details meta box** (client, year, role, live URL) with nonce checks, capability checks and sanitisation; fields are also exposed through the **REST API**
- **Enquiry form** that needs no plugin. It posts to `admin-post.php` and is protected by:
  - a nonce, a honeypot and a one-per-minute rate limit (transients)
  - server-side validation of every field

  Each enquiry is **saved in the dashboard** under *Enquiries*, with email, service and budget columns, and emailed to the owner with `wp_mail` (Reply-To set to the visitor). It also works as the `[kiln_contact]` shortcode.
- **Customizer options:** accent colour, hero heading, badge text, services list, enquiry email, WhatsApp number
- Full template hierarchy: `front-page`, `archive-kiln_project`, `taxonomy-kiln_discipline`, `single-kiln_project`, `single`, `page`, `index`, `search`, `404`, `comments`
- Responsive and accessible: skip link, `aria-expanded` mobile menu, focus styles, reduced-motion support
- Sample projects are created on first activation, so a new site never looks empty
- Every output escaped (`esc_html`, `esc_url`, `esc_attr`, `wp_kses`), every input sanitised

## Structure

```
kiln/
├── style.css               Theme header + all styles (CSS variables)
├── functions.php           Loads the files in /inc
├── inc/
│   ├── setup.php           Theme supports, menus, widgets, assets
│   ├── post-types.php      Projects, Disciplines, Enquiries + admin columns
│   ├── meta-boxes.php      Project details box + register_post_meta
│   ├── customizer.php      Customizer settings and sanitisers
│   ├── contact-form.php    Enquiry form + handler
│   ├── template-tags.php   Small template helpers
│   └── demo-content.php    Sample projects on activation
├── template-parts/         Project card, post summary
├── assets/js/nav.js        Mobile menu
├── *.php                   Page templates
└── blueprint.json          WordPress Playground demo setup
```

## Run it locally

1. Install [LocalWP](https://localwp.com/) (free) and create a site.
2. Copy this folder into `wp-content/themes/kiln`.
3. In the dashboard, go to **Appearance → Themes → Kiln → Activate**.
4. Open **Appearance → Customize → Kiln options** to set your colours and text.

## Ideas to extend

- Project gallery block pattern
- Testimonials post type
- AJAX enquiry submit with a REST endpoint

---
Built by [Tanmay Shivsharan](https://tanmay-shivsharan.vercel.app). I used Claude as a pair programmer, and reviewed and tested all of the code myself.
