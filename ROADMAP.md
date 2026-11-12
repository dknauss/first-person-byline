# Roadmap

What comes next for First Person, in order. The details for the WordPress.org release are in [docs/wordpress-org-release.md](docs/wordpress-org-release.md).

## 0.3.0: ready for WordPress.org

- [x] The editor can no longer fail to save with a 403 on `first_person_byline_count`. The count is a read-only REST field, not editable meta.
- [ ] A `first_person_byline_words` filter for the words that count as first person, so sites can add words or replace the English list.
- [ ] Word lists for languages other than English, chosen by the site's locale, starting with French, Spanish, German, and Dutch.
- [ ] `uninstall.php` that deletes the `first_person_byline` and `first_person_byline_count` meta.
- [ ] Say clearly in both readmes that First Person changes bylines in block themes only. In a classic theme the byline is printed by PHP templates, and First Person can't hide it there (the `first_person_byline_should_show()` function is there for theme authors who want to).
- [ ] Decide the PHP floor (see the release plan) and make `Requires PHP`, `composer.json`, and CI agree.
- [ ] A screenshot of the Byline panel, an icon, and a banner for the directory listing.

## 0.4.0 and later

- Show the count updating in the Byline panel before saving, without per-request analysis on the server (counted in the browser, for display only).
- A WP-CLI command to count every existing post at once instead of one by one as they are read.
- A short guide for classic themes.
