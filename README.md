# C3 Bootstrap — Bootstrap coursework (Domein C Level 3)

Bootstrap exercises around a small news/photo site. `new\` is the current
iteration (navbar site + validated subscribe form with modal);
`old\` and `old\old\` are the preserved earlier iterations
(news categories, photography, form experiments).

## What the assignment was

Module C3 Bootstrap (Domein C Level 3, 3 weeks; prerequisites HTML/CSS
and JavaScript; reader in `old\domein c level 3 - bootstrap.pdf`).
Learn to build a responsive site quickly with Bootstrap's grid and
components. The graded final assignment requires, on a self-chosen
topic: a responsive menu (hamburger dropdown on small screens, fixed
top bar), a name/address form with alert validation, hover info
notes and a confirmation modal on submit, a news site with
categories + counts and prev/next switching, a comments page using
media objects, a home-page carousel, a filter list, and jumbotron/wells
styling — submitted as a zip via Magister. `new\` is the current
iteration; `old\`/`old\old\` are its predecessors.

## Stack after modernization

- PHP 8.2 pages (mostly static), Bootstrap **5.3.3** via CDN in `new\`
  (`data-bs-*` attributes, `btn-close`, `mb-3`, FontAwesome 5.8.2 icons)
- `old\` iterations pinned to their original Bootstrap 4.3.1 + jQuery
  3.3.1 via CDN; the three duplicated local `bootstrap-4.3.1-dist`
  vendor folders (and the local jQuery copy) were deleted — the CDN
  links replace them with identical rendering

## Run

```powershell
php -S 127.0.0.1:8004 -t .
```

Then open <http://127.0.0.1:8004/new/index.php> (Bootstrap 5 site) or
<http://127.0.0.1:8004/old/index.php> (original 4.3.1 site). Unlike C1/C2
these entry points are PHP (the includes assemble head/nav), so they do
need the server — only the standalone article pages under `old\news\`
open directly as static files.

## Verify

All three entry pages return HTTP 200 with the expected Bootstrap
version; the navbar dropdown/collapse and the form modal use the
Bootstrap 5 `data-bs-*` attributes in `new\`.
