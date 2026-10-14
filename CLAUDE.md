# First Person — standing decisions

Read before changing behaviour. Keep this to decisions and constraints.

- **Standalone and public.** First Person must work on any WordPress site, any block theme, with no other plugin. No theme-specific code here; themes adapt through the filters.
- **Byline Feed is optional.** Never require it. Call into it only through `first_person_byline_has_byline_feed()` (a `function_exists` check plus the `first_person_byline_use_byline_feed` filter).
- **One answer, stored once.** With Byline Feed active, Byline Feed's `byline_feed_get_author_mode()` is the single answer for a post, and the visible byline follows it. First Person feeds it through the `byline_feed_author_mode` filter and must return `$mode` unchanged when `$stored` (the editor's Attribution set by hand) is not empty. Never write Byline Feed's `_byline_author_mode` meta.
- **No recursion.** The suggester uses `first_person_byline_own_decision()`, which never consults Byline Feed. Only `first_person_byline_should_show()` does.
- **Detect on save.** The count is stored in `first_person_byline_count` on `wp_after_insert_post`; rendering reads it. Don't add per-request text analysis.
- **Scope.** Only the post types from `first_person_byline_post_types()` (default: posts). Other types always show their byline and are left alone in Byline Feed.
- **No build step.** The editor panel is plain JavaScript on the `wp.*` globals.
- Tests: `vendor/bin/phpunit`, and again with `BYLINE_FEED_PLUGIN` set (see README). Both must pass; so must `vendor/bin/phpcs`.
