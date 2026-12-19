# Easy Banner

**Author URI**: https://paulschreiber.com/ \
**Plugin URI**: https://github.com/paulschreiber/easy-banner \
**Contributors:** paulschreiber \
**Tags:** banner \
**Requires PHP:** 7.4 \
**Requires at least:** 6.3 \
**Tested up to:** 7.2 \
**Stable tag:** 1.1 \
**License:** GPLv2 or later \
**License URI:** http://www.gnu.org/licenses/gpl-2.0.html

Plugin for creating and displaying a simple banner.

## Description

This plugin adds the ability to show a banner at the top of your page. You must style the banner yourself.

Your theme must call `wp_body_open()` right after the opening `<body>` tag (most current themes do). If it doesn't, the banner won't appear.

It generates markup like this:

    <section class="easy-banner">
      <div class="easy-banner-wrapper">
        <p>
          <b class="easy-banner-title">Some title</b>
          <span class="easy-banner-description">Some description</span>
          <a class="easy-banner-link" href="http://www.example.com/">Some link text</a>
        </p>
      </div>
    </section>

## Installation

1. Upload the plugin to the `/wp-content/plugins/` directory and unzip it.
1. Activate the plugin through the 'Plugins' menu in WordPress.
1. Go to Options > Easy Banner in the sidebar to enable and configure your banner.
1. Style the banner with CSS.

## Changelog

### 1.1

- Fix: editors can now save the banner settings.
- Fix: the banner is shown every time the theme calls `wp_body_open()`, not just the first.
- Fix: the banner title is sanitized when saved.
- Fix: the settings page uses standard WordPress markup, and the "Enabled" field has a proper label.
- Fix: the banner markup no longer includes an empty description element.
- Fix: the plugin files exit when requested directly.
- Add: the admin screen is translatable.
- Add: `Requires PHP` and `Requires at least` in the plugin header.
- Docs: the readme notes that the theme must call `wp_body_open()`.
- Refactor: hooks are registered on `plugins_loaded`, unused settings field types are removed, and `Banner::is_enabled()` returns a boolean.

### 1.0

- Initial release.
