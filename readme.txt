=== First Person ===
Contributors: dpknauss
Tags: byline, author, first person, structured data, attribution
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.2.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Shows a post's byline only when the post speaks in the first person.

== Description ==

A byline says *someone* wrote this. When a post is in the first person ("I went to…", "my reading of…"), readers need to know who that someone is. When a post speaks in an institutional or collective voice, a personal byline is misleading. First Person makes the byline follow the writing.

When a post is saved, First Person counts first-person singular words (I, I'm, I've, I'd, I'll, me, my, myself) in the post's own prose. Quotation, pull quote, verse, preformatted and code blocks, footnotes, bibliography blocks, anything in double quotation marks, and Roman numerals such as "chapter I" are left out.

Each post has a Byline panel in the editor sidebar: Automatic (the default), Always show, or Never show.

A byline is any Post Author, Post Author Name, or Post Author Biography block, or any block named "Byline" in the List View, so a theme can hide "By" and the author's name together. It works in Query Loops too.

= Works with Byline Feed =

With [Byline Feed](https://github.com/dknauss/author-identity) active, a post without a personal byline is also attributed to the site in structured data, feeds, and link previews, and an Attribution set by hand in Byline Feed decides the visible byline as well. Each plugin works on its own.

== Changelog ==

= 0.2.0 =
* Own repository, tests, and CI.
* Works with Byline Feed's attribution.

= 0.1.0 =
* First release.
