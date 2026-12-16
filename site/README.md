# ckxpress.com site design

This folder keeps the design of [ckxpress.com](https://ckxpress.com) (WordPress) under
version control. The rest of this repo is the 2020 GitBook archive of the blog and is
unrelated.

Exported from the live site on 2026-12-12, after the switch from Twenty Twenty-Five to
the **Ipsum** block theme. The goal of that switch was to keep the old look, so these
files recreate Twenty Twenty-Five's layout and styles on top of Ipsum.

Only design lives here. Posts, pages, media, users and settings stay in WordPress and its
backups. Never commit `wp-config.php`, `.env`, database dumps, backups or uploads: the
repo is public, and the root `.gitignore` blocks them.

## What's here

| Path | What it is | Where it lives in WordPress |
| --- | --- | --- |
| `theme/ipsum/global-styles.json` | Site-wide styles: palette, font sizes, spacing, layout widths, per-block styles and Additional CSS | Appearance → Editor → Styles (the user global styles post for Ipsum) |
| `theme/ipsum/custom.css` | Readable copy of the Additional CSS inside `global-styles.json` | Styles → Additional CSS |
| `theme/ipsum/templates/*.html` | Customized templates: `home`, `single`, `archive`, `page`, `page-no-title`, `index`, `search`, `404` | Editor → Templates |
| `theme/ipsum/parts/header.html`, `footer.html` | Customized template parts | Editor → Patterns → Template parts |
| `navigation/<id>-<name>.html` | Block navigation menus, by post ID | Editor → Navigation |
| `snippets/disable-self-pingbacks.php` | WPCode Lite snippet that stops self pingbacks | Code Snippets |
| `images/ckxpress-og-2026.jpg` | Default social share image (1200×630, the four book covers), used as the site's `og:image` | Media library, media 16616 (`/wp-content/uploads/2026/12/ckxpress-og-2026.jpg`) |

Ipsum's other templates (`*-sidebar`) and parts (`footer-wide`, `header-collapsed`,
`header-sticky`, `sidebar`, `search-bar`, `navigation-overlay`) are unedited theme
defaults and aren't stored here.

### How the pieces connect

- Header: site title, the 64 px avatar (media 12681) linking to `/kin/`, the **main**
  menu (navigation 9993) and the Polylang language switcher as a dropdown.
- Footer: site title and tagline, then navigation 14943 (Blog, Books) and 14946
  (About, Learn), both vertical.
- The front page is a static page (page 11917) using the `page-no-title` template.
- Menus 13324 and 13346 ("writing projects") and 9992 (page list) exist on the site
  but aren't used by the current header or footer.
- Template parts point at menus by ID (`"ref":9993`). If a menu is recreated with a
  new ID, update the `ref` in `parts/header.html` or `parts/footer.html` to match.

### Notes

- Ipsum's `style.css` wins over plain selectors in Additional CSS. Use more specific
  selectors (for example `html body …`) for overrides.
- The 404 template's image (the totara tree from Twenty Twenty-Five) is in the media
  library as media 16942, so it no longer depends on any theme.
- Plugins the design depends on: Polylang (language switcher block) and WPCode Lite
  (snippet).

## Restoring

The site editor has no import button for these files, so restoring means pasting them
back. In each case open the item in Appearance → Editor, switch to the **Code editor**
(⋮ menu → Code editor, or Ctrl+Shift+Alt+M), replace everything with the file's
contents, and save.

1. **Templates and parts**: open the template or part with the same name and paste
   the file. Ipsum must be the active theme. To undo all customization of one template,
   use "Reset" in its ⋮ menu instead.
2. **Navigation**: open the menu with that ID and paste the file, or create a new
   menu, paste it, and update the `ref` in the header or footer part.
3. **Global styles**: the easiest way is Styles → Additional CSS for the CSS alone.
   For the full set, an admin can send `global-styles.json` (its `settings` and
   `styles`) to the REST endpoint `POST /wp-json/wp/v2/global-styles/<id>`, or ask
   Claude to apply it with the WordPress connector (`wpcom-global-styles-update`).
4. **Snippet**: see the comments at the top of `snippets/disable-self-pingbacks.php`.

Going back to Twenty Twenty-Five: activate it in Appearance → Themes. Its old
customizations were stored separately in the database and weren't touched by the
switch, but if the theme was deleted and reinstalled they may be gone.

## Updating this export

After a design change on the live site, export again and commit, so this folder keeps
matching what's live. Claude can do it with the WordPress connector: read the global
styles, the templates and parts whose source is `custom`, and the navigation menus,
then overwrite the files here.
