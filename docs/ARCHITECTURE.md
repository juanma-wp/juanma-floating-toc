# Architecture

Living map of Juanma Floating TOC. Update this file when modules, entry points, hooks, data flow, or sensitive areas change.

## Purpose

Juanma Floating TOC builds a table of contents from headings in a singular post (or another enabled public post type) and inserts it at render time. After the in-content card scrolls away, a floating copy stays visible: a side column on wide screens, or a corner button on smaller ones. Nothing is written back into the saved post.

## Modules

| Path | Role |
| --- | --- |
| `juanma-floating-toc.php` | Plugin header, constants, class includes, `aftoc()` bootstrap |
| `includes/class-aftoc-plugin.php` | Wires settings, TOC rendering, and assets |
| `includes/class-aftoc-settings.php` | Settings API page, defaults, sanitizing |
| `includes/class-aftoc-toc.php` | Heading ids, TOC markup, hide hand-written TOCs |
| `includes/class-aftoc-assets.php` | Enqueues `assets/css/toc.css` and `assets/js/toc.js` |
| `assets/js/toc.js` | Floating layout, scroll highlight, keyboard panel |
| `assets/css/toc.css` | In-content card and floating copy styles |
| `uninstall.php` | Deletes `aftoc_settings` |
| `languages/juanma-floating-toc.pot` | Translation template |

## Entry points

- Main file: `juanma-floating-toc.php`
- Uninstall: `uninstall.php`
- Admin page: `options-general.php?page=aftoc`
- Front end: `render_block` on `core/post-content` for enabled singular views

## Hooks

| Kind | Name | Handler |
| --- | --- | --- |
| Action | `admin_menu` | `AFTOC_Settings::register_menu` |
| Action | `admin_init` | `AFTOC_Settings::register_setting` |
| Filter | `plugin_action_links_*` | `AFTOC_Settings::action_links` |
| Filter | `render_block` | `AFTOC_Toc::mark_manual` |
| Filter | `render_block` | `AFTOC_Toc::render` |
| Action | `wp_enqueue_scripts` | `AFTOC_Assets::enqueue` |

Public filters: `aftoc_enabled`, `aftoc_label`, `aftoc_min_sections`, `aftoc_max_level`, `aftoc_entries`, `aftoc_disable_css`, `aftoc_removed_blocks`, `aftoc_float_layout`.

## Data flow

```mermaid
flowchart TD
  mainFile["juanma-floating-toc.php"] --> pluginBoot["aftoc()"]
  pluginBoot --> settings["AFTOC_Settings"]
  pluginBoot --> toc["AFTOC_Toc"]
  pluginBoot --> assets["AFTOC_Assets"]
  settings --> option["option aftoc_settings"]
  toc --> option
  assets --> option
  toc --> content["Rendered post content"]
  assets --> frontEnd["toc.css / toc.js"]
  uninstall["uninstall.php"] --> option
```

1. WordPress loads `juanma-floating-toc.php`.
2. `aftoc()` constructs the plugin and registers settings, TOC filters, and assets.
3. An administrator saves settings through the Settings API. `AFTOC_Settings::sanitize()` stores a clamped array in `aftoc_settings`.
4. On a matching singular view, `AFTOC_Toc` adds missing heading ids and inserts the TOC before the first section.
5. `AFTOC_Assets` enqueues the hand-written CSS and JS when a TOC may appear.
6. `assets/js/toc.js` shows the floating copy and highlights the current section.
7. Uninstall deletes `aftoc_settings`.

## Request paths

```mermaid
sequenceDiagram
  participant Admin
  participant Settings as AFTOC_Settings
  participant Store as aftoc_settings
  participant Reader
  participant Toc as AFTOC_Toc
  Admin->>Settings: Save settings form
  Settings->>Settings: manage_options + Settings API nonce
  Settings->>Store: sanitize()
  Reader->>Toc: View singular content
  Toc->>Store: Read settings
  Toc-->>Reader: TOC markup in rendered HTML
```

## Sensitive areas

Review these carefully:

- `AFTOC_Settings::render_page()` capability check and escaped output
- Settings API sanitizing through `AFTOC_Settings::sanitize()`
- Heading and TOC HTML built in `AFTOC_Toc`
- `uninstall.php` option cleanup
- Any future `$wpdb` query, REST route, upload, remote request, or redirect

## Generated assets

Front-end CSS and JS are hand-written and committed under `assets/`. There is no compile step.
