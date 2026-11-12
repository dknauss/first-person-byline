# Releasing First Person on WordPress.org

The plan for publishing First Person in the WordPress.org plugin directory. The work items are tracked in [ROADMAP.md](../ROADMAP.md) under 0.3.0.

## Why publish it

Sites that publish in more than one voice need it: newsrooms, research groups, co-operatives, magazines, and anyone whose site carries both signed essays and collective notes. Nothing else in the directory makes the byline follow the writing. It is small, does one thing, needs no other plugin, makes no outside requests, and has no build step, so reviewers can read exactly what ships.

## What has to change first

1. **Languages.** Detection counts English words only (I, I'm, I've, I'd, I'll, me, my, myself), and the list can't be changed. Add a `first_person_byline_words` filter, then lists for other languages chosen by locale. Until then, the readme must say plainly that Automatic works for English and that other sites should use Always show or Never show. Languages that drop the subject pronoun (Spanish, Italian) will catch fewer cases; say so.
2. **Block themes only.** The plugin hides byline blocks as they render. A classic theme prints the author in PHP and is not affected. Put this near the top of `readme.txt`, and point theme authors to `first_person_byline_should_show()`.
3. **Clean uninstall.** Add `uninstall.php` to delete the two meta keys. The directory doesn't require it, but users expect it.
4. **PHP floor.** The plugin header says `Requires PHP: 7.4`. The house rule for new work is PHP 8.3 unless there is a good reason. The case for keeping 7.4 here is reach: directory users run older hosts, and the code needs nothing newer. Pick one and make the header, `composer.json`, and the CI matrix agree.
5. **Directory assets.** `assets/` in the SVN repository (not in the plugin zip): `icon-256x256.png`, `banner-1544x500.png` and `banner-772x250.png`, and `screenshot-1.png` showing the Byline panel. All PNG.

## Checks before submitting

- `readme.txt` passes the [readme validator](https://wordpress.org/plugins/developers/readme-validator/); `Tested up to` matches the WordPress version the tests ran against; `Stable tag` matches the plugin header's `Version`.
- `Contributors:` is the author's WordPress.org username (currently `dpknauss`).
- Run [Plugin Check](https://wordpress.org/plugins/plugin-check/) on the built zip and fix anything it reports.
- The zip is built from `.distignore`: no tests, `vendor/`, Composer files, `docs/`, or `ROADMAP.md`.
- All strings use the `first-person-byline` text domain, and the slug is `first-person-byline`.
- Both test runs pass (alone and with Byline Feed), and PHPCS is clean.

## Naming and Byline Feed

- The display name stays "First Person" and the slug `first-person-byline`. Nothing in the name uses a trademark.
- Byline Feed is not in the directory. The readme may describe and link to it, since First Person never requires it and only calls it through `first_person_byline_has_byline_feed()`. If Byline Feed is submitted later, the two readmes should point to each other.

## Submitting and after

1. Tag the release on GitHub (0.3.0), build the zip, and submit it at [wordpress.org/plugins/developers/add](https://wordpress.org/plugins/developers/add/).
2. Review usually takes a few weeks. Answer reviewers by email and resubmit the same slug.
3. Once approved, commit to SVN `trunk`, tag `tags/0.3.0`, and add `assets/`.
4. Watch the support forum. Expect questions about languages and classic themes first.
