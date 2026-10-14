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

## Limits

It is a word count, not a reader. A first-person sentence quoted without quotation marks will count; a post whose only first person is in a footnote won't. The per-post setting is there for those cases.

No build step: the editor panel is plain JavaScript against the `wp.*` globals.

## Licence

GPL-2.0-or-later.
