# Changelog

## 1.1.0 (2026-11-05)

The first release since 1.0.0, collecting everything built since then. The list is long;
**Upgrade notes** covers the only three items that change how an existing site behaves.

### Upgrade notes
- **A sticky header now keeps its own space on the page** instead of floating over the content. In 1.0.0 it was fixed to the top and covered the first section; that was a bug, but if you compensated for it with extra top padding you can now remove it.
- **Columns are a positioning context.** An element set to "absolute" inside a grid column now anchors to that column instead of the page container, which is what the editor always previewed. On a site that relied on the old behaviour, such an element will move.
- **Elements that already share a sort order keep their current order** until that part of the page is saved again or the next element is inserted there, which spreads the container back out. If a 1.0.0 page shows its elements in the wrong order, re-saving the order in the editor fixes it.
- **Draggo is no longer administrators-only.** In 1.0.0 every editor route required a permission Contao does not have, so only admins could use it in practice. Access is now grantable: User groups → Draggo → "Change site-wide Draggo settings" covers Globals, header/footer layouts and shared components, while editing page content follows the normal page and article rights. Uploading into `files/` follows Contao's own "Files" module right.

### Added
- **Header and footer units can be limited to site roots**, so a second website or page root gets its own, plus ready-made header layouts to start from.
- **Reader fields "Subheadline" and "Post content"** (which renders the news/event content elements), so a complete blog post page can be built with Draggo. The title field also sets the page title and meta description, and the date follows the site's date format.
- **Loop (news)**: the subheadline renders as a category label above the title; label, title, teaser and more-link each get their own typography; cards are equal height with the more-link pinned to the bottom; 3- and 4-column loops fall back to two columns on tablets; the more-link text is set per loop.
- **Row slider**: the columns of a row become slides holding any elements, with visible slides per device, arrows, dots, swipe and optional auto-play. With one slide visible the slider takes the height of the current slide.
- **Design tokens for container widths** in Globals, so a container or a header/footer unit can be set to a named site width.
- **Heading accent words**: wrap words in `*stars*` in a headline or text title to give them an accent colour (Style → Typography).
- **Media picker**: drag and drop to move files between folders, a lock icon on folders that are not web-readable, and an explicit warning in place of a broken image when a file cannot be reached.
- **Position offsets accept `auto`** — for example to switch an element from left- to right-anchored in the mobile tab.
- **Image**: shape (arch with a round top, or circle), frame width and colour, shadow, and "Fade out" (a soft fade at the bottom, top or both).
- **Licence lock for the standard backend**: while the licence is inactive, Draggo elements become read-only in Contao's own content editor. The frontend is untouched and deleting stays possible, so an operator can always clean up.
- Text shadow "Light glow": a soft halo that keeps dark text readable over busy, light images.
- Text logo can show the logo image as an emblem beside the name.
- Price table: image on top, subtitle, description, list heading, check-mark colour, image height, text colour, and title/price typography.
- Process steps: "First number", to continue a list that is split by other content.
- Style: "Box position" (left/centre/right) for boxes with a width or max width, independent of the text alignment.
- Icon/image box: "Media above the text" switch (for example only in the mobile tab), and an image instead of an icon.
- Icon box: icon hover colour and background — hovering the box recolours the icon and grows it slightly while the box itself stays still.
- Navigation: drawer text colour and active/hover colour for the mobile menu.
- Accordion: per-item shadow, padding and icon options.
- Form: a time field.
- Quote cards alone in a grid column fill its height, so a row of them lines up, with the author name at the bottom.

### Changed
- Fluid typography: large font sizes scale down smoothly on small screens, and can be switched off per element.
- Text links get a finger-sized tap area on touch screens and narrow widths.
- AI blocks alone in a grid column fill its height, so cards in a row are equal height.
- Icon boxes with the icon on top follow the element alignment; icon circles stay round and equal in size.
- Editor dialogs replace the browser's own: Enter activates the focused button, so tabbing to "Cancel" and pressing Enter cancels rather than confirms.
- Errors from the editor API no longer show database internals; the detail goes to the system log.

### Fixed
- Elements sitting directly in a container (not inside a column) can be reordered by dragging. The drop was accepted and then did nothing.
- An element dropped below a nested row lands after the row instead of above it.
- Cancelling a container drag with Escape, or dropping outside the canvas, no longer saves the new order.
- Uploading into the "Files" root produced an image that returned 404, because that folder cannot be made web-readable. Uploads there now go to `files/draggo/`.
- On hosting where `files/` is a symlink, uploading or creating a folder stored a corrupt path and silently failed to update the file database. The path is now taken from the folder you picked, and a failed database sync is reported instead of being swallowed.
- Two design tokens can no longer end up with the same name: "Card!" and "Card?" both became `card`, and the second silently replaced the first. Names with umlauts are transliterated, so "Ünï" becomes `uni` rather than `n`.
- A long headline failed with a raw SQL error and lost the edit; the editor now stops at the field's own limit.
- Header and footer units honour their container-width setting instead of always rendering at 1140px, and their mobile and tablet layout is applied — it used to be dropped, while page containers applied it.
- Spacing: empty sides in padding/margin boxes are no longer written as 0, in the frontend and in the editor preview.
- Per-device position offsets work without repeating "Position" in that device tab.
- A row nested inside a column no longer picks up a second container padding, so its content lines up with the column.
- Containers: a tablet or mobile gradient now replaces a desktop background image, which used to win.
- Images no longer overflow their column when an image max width is set, and full-width buttons and price-table cards no longer overflow their container.
- Duplicating and pasting containers across pages.
- Draggo styles of content elements inside news entries are included on the news reader page.
- Form: the label colour also applies to checkbox and radio option labels, which kept the default dark text.
- The first container's handle is no longer hidden behind the editor toolbar, and the structure tree now follows the canvas while it is open.
- Clicking an element in the tree keeps the tree open instead of briefly showing the element palette, where a double-click could land on a tile and add an element.
- The global link colour no longer repaints button text in the editor preview, so the canvas and the published page agree.
- Browsers no longer serve a stale editor or frontend bundle after an update: every shipped asset is versioned from one place.
- English interface: alignment reads "Left" rather than "Links", the image shape and fade options are translated, and dialogs no longer mix German quotation marks into English text.
- Adding or pasting elements repeatedly at the same position could give several of them the same sort order, after which their order was left to the database — about ten inserts in a row into one column were enough, and the editor still showed a plausible order. A container that runs out of room between two elements is now spread back out in full steps, keeping the order it had. The same applies to containers on a page.
- `contao:draggo:consolidate-props` keeps gallery and carousel image lists intact; they were collapsed into a single meaningless ID, and `--drop` then removed the original column.

### Security
- Uploading an image no longer makes its folder public. A folder deliberately kept out of the web root stays that way, and only folders created from the picker are published. Previously a single upload exposed every file in that folder.
- Site-wide settings are no longer reachable by any authenticated backend user: Globals, header/footer layouts, the shared component library and write access to `files/` are each behind a permission (see **Upgrade notes**).
- Reader fields only show published news and events within their start and stop dates. Unknown, unpublished or expired items return 404, so drafts stay private — except in the backend preview.

## 1.0.0

Initial release.
