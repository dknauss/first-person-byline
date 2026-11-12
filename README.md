# First Person

A WordPress plugin that shows a post's byline only when the post speaks in the first person.

A byline says *someone* wrote this. When a post is in the first person ("I went to…", "my reading of…"), readers need to know who that someone is. When a post speaks in an institutional or collective voice, a personal byline is misleading. First Person makes the byline follow the writing.

## How it decides

When a post is saved, First Person counts first-person singular words in the post's own prose: *I, I'm, I've, I'd, I'll, me, my, myself*. One is enough to show the byline. It doesn't count:

- quotation, pull quote, verse, preformatted, and code blocks, footnotes, and Borges bibliography blocks;
- anything inside double quotation marks;
- a capital *I* that is a Roman numeral after words like *chapter*, *part*, *volume*, or *war*.

*mine* is not counted, because as a noun it is too common.

Each post has a **Byline** panel in the editor sidebar: *Automatic* (the default), *Always show*, or *Never show*. In Automatic, the panel says what the check found at the last save.

## Works with Byline Feed

[Byline Feed](https://github.com/dknauss/author-identity) puts a post's authors into structured data (JSON-LD), feeds, and link-preview tags, and decides who a post is *attributed to*: its authors, or the site itself. Each plugin works on its own. Installed together, they agree:

| | First Person alone | Byline Feed alone | Both |
|---|---|---|---|
| Who decides | The Byline panel: Automatic (the word count), Always show, or Never show | Byline Feed's Attribution panel; with no choice, the authors | Attribution set by hand, if any; otherwise First Person's answer |
| Visible byline | Follows First Person's answer | Up to the theme | Follows the final attribution |
| Structured data and previews | — | Follow the attribution | Follow the same attribution as the visible byline |

How it works: First Person answers Byline Feed's `byline_feed_author_mode` filter for the post types it handles. A post that should carry a byline is attributed to its authors (`person`); one that shouldn't is attributed to the site (`organization`), so no personal author, `fediverse:creator`, or `og:author` is published for it. First Person steps aside whenever an editor has set Attribution by hand. The visible byline then follows Byline Feed's final answer, so what readers see and what machines read are never different.

Neither plugin requires the other: First Person checks for Byline Feed's function before calling it, and Byline Feed only offers a filter. To keep First Person's own answer for the visible byline even with Byline Feed active, return `false` from `first_person_byline_use_byline_feed`.

## What counts as a byline

The Post Author, Post Author Name, and Post Author Biography blocks, and any block named **Byline** in the List View. Wrap "By" and the author's name in a Group named Byline and the whole line goes together. The plugin reads the post from the block's context, so it also works in Query Loops.

## Filters

| Filter | Default |
|---|---|
| `first_person_byline_post_types` | `[ 'post' ]` |
| `first_person_byline_blocks` | the three Post Author blocks |
| `first_person_byline_block_labels` | `[ 'Byline' ]` |
| `first_person_byline_skipped_blocks` | quote, pullquote, verse, preformatted, code, footnotes, Borges bibliography |
| `first_person_byline_numeral_words` | chapter, part, book, volume, section, act, war, and others |
| `first_person_byline_count` | the count for some content |
| `first_person_byline_should_show` | the final decision for a post |
| `first_person_byline_use_byline_feed` | `true` when Byline Feed is active |

## Limits

It is a word count, not a reader. A first-person sentence quoted without quotation marks will count; a post whose only first person is in a footnote won't. The per-post setting is there for those cases.

No build step: the editor panel is plain JavaScript against the `wp.*` globals.

## Development

```sh
composer install
bash bin/install-wp-tests.sh wordpress_test root root 127.0.0.1 latest
vendor/bin/phpunit                    # First Person alone
BYLINE_FEED_PLUGIN=/path/to/author-identity/byline-feed/byline-feed.php vendor/bin/phpunit   # with Byline Feed
vendor/bin/phpcs
```

CI runs both, plus PHP 7.4 against WordPress 6.6.

## Roadmap

Next is a release in the WordPress.org plugin directory. See [ROADMAP.md](ROADMAP.md) and [docs/wordpress-org-release.md](docs/wordpress-org-release.md).

## History

First Person began inside the Counterfoil site (counterfoil.org), where research notes in a collective voice carry no byline. Version 0.2.0 moved it to this repository, added the Byline Feed integration, and added tests.

## Licence

GPL-2.0-or-later.
