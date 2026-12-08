# CloudPros website

Marketing site and client area for **CloudPros** — AWS cloud, networking and data
center engineering, Riyadh. English at `/`, Arabic (right-to-left) at `/ar/`.

- **Front end:** static HTML generated from `build/`, one stylesheet
  (`assets/css/site.css`), a small script (`assets/js/site.js`). No CDN, no
  framework, self-hosted fonts. Design rules live in [`DESIGN.md`](DESIGN.md).
- **Back end:** plain PHP 8.1+ with PDO/MySQL for the contact form, newsletter,
  client sign-up/sign-in and the admin panel.
