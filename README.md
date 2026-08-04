# M7 Elementor Cache Purge

A lightweight WordPress plugin that automatically purges the SiteGround Speed Optimizer cache for a page whenever it's saved in the Elementor editor.

## Why this exists

SiteGround's Speed Optimizer aggressively caches page output, but it doesn't reliably clear that cache when a page is edited in Elementor. The result: you save your changes, hit refresh on the front-end, and see the old version. This plugin fixes that by hooking into Elementor's save event and telling SG Optimizer to purge just the page you saved.

Single page purge, not a full site flush.

## Requirements

- WordPress
- [Elementor](https://wordpress.org/plugins/elementor/) (free or Pro)
- [SiteGround Optimizer](https://wordpress.org/plugins/sg-cachepress/) (SiteGround hosting)

## Installation

1. Download the latest release zip from the [Releases page](https://github.com/m7adam/elementor-sg-cache/releases).
2. In WordPress admin, go to **Plugins → Add New → Upload Plugin**.
3. Upload the zip and activate.

No configuration, no settings page. It just works once activated.

## Updates

Updates are delivered directly from GitHub releases via the bundled [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker) library. When a new release is tagged on this repo, WordPress will show the update on the **Plugins** screen just like any other plugin — one-click update, no manual re-uploading.

WordPress checks for updates roughly every 12 hours by default, or you can force a check via **Dashboard → Updates → Check Again**.

## License

GPL v2 or later.

## Author

Built by [M7 Web Studios](https://m7webstudios.com).
