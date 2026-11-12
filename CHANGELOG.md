# Changelog

## Unreleased

- Fixed: saving in the block editor could fail with “Sorry, you are not allowed to edit the first_person_byline_count custom field” (a 403) when the post had been changed elsewhere after the editor opened it. The count is no longer editable post meta in the REST API; it is a read-only `first_person_byline_count` field on posts, which the Byline panel reads.

## 0.2.0 — 2026-10-14

- Moved out of the Counterfoil site into its own repository, with PHPUnit tests, PHPCS, and CI.
- Works with Byline Feed: answers its `byline_feed_author_mode` filter, so a post without a personal byline is attributed to the site in structured data, feeds, and link previews. An Attribution set by hand in Byline Feed always wins, and with Byline Feed active the visible byline follows its final answer.
- New filter `first_person_byline_use_byline_feed` to keep First Person's own answer for the visible byline.
- The Byline panel says when Byline Feed's Attribution setting decides instead.

## 0.1.0 — 2026-10-05

- First release. Bylines show only on posts that speak in the first person, checked on save, with a per-post Automatic / Always show / Never show setting in the editor sidebar. Hides the Post Author blocks and any block named “Byline”.
